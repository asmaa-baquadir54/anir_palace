<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Sejour;
use App\Models\ServiceSupplementaire;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with('sejour')->get();
        return response()->json(['data' => $factures]); 
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sejour_id' => 'required|integer|exists:sejours,id',
            'date_emission' => 'required|date',
            'montant_total' => 'required|numeric|min:0',
            'statut' => 'sometimes|in:payee,impayee,partielle,annulee',
        ]);

        $sejour = Sejour::findOrFail($validated['sejour_id']);

        $hasActiveFacture = Facture::where('sejour_id', $sejour->id)
            ->where('statut', '!=', 'annulee')
            ->exists();

        if ($hasActiveFacture) {
            return response()->json(['message' => 'Ce séjour a déjà une facture active'], 422);
        }

        $montant = $this->calculerMontant($sejour);
        if ($montant === null) {
            return response()->json(['message' => 'Date de départ manquante ou invalide'], 422);
        }

        $facture = Facture::create([
            'sejour_id' => $sejour->id,
            'date_emission' => now(),
            'montant_total' => $montant,
            'statut' => 'impayee',
        ]);

        return response()->json([
            'message' => 'Facture créée avec succès',
            'data' => $facture->load('sejour'),
        ], 201);
    }

    public function show(Facture $facture)
    {
        $facture = Facture::load('sejour');

        if (!$facture) {
            return response()->json(['message' => 'Facture introuvable'], 404);
        }

        return response()->json(['data' => $facture]);
    }

    public function update(Request $request, Facture $facture)
    {
        if ($facture->statut === 'annulee') {
            return response()->json(['message' => 'Une facture annulée ne peut pas être modifiée'], 422);
        }

        $montant = $this->calculerMontant($facture->sejour);
        if ($montant === null) {
            return response()->json(['message' => 'Date de départ manquante ou invalide'], 422);
        }

        $facture->update(['montant_total' => $montant]);
        $facture->paiements()->update(['montant' => $montant]);

        return response()->json([
            'message' => 'Facture mise à jour avec succès',
            'data' => $facture->load('sejour'),
        ]);
    }

    public function destroy(Facture $facture)
    {
        if ($facture->statut === 'annulee') {
            return response()->json(['message' => 'Cette facture est déjà annulée'], 422);
        }

        if ($facture->paiements()->exists()) {
            return response()->json(['message' => 'Supprimez d\'abord le paiement de cette facture'], 422);
        }

        $facture->update(['statut' => 'annulee']);

        return response()->json([
            'message' => 'Facture annulée avec succès',
            'data' => $facture->load('sejour'),
        ]);
    }

    private function calculerMontant(Sejour $sejour): ?float
    {
        if (!$sejour->dateDepart) {
            return null;
        }

        $arrivee = Carbon::parse($sejour->dateArrivee);
        $depart = Carbon::parse($sejour->dateDepart);

        if ($depart->lt($arrivee) || $depart->isFuture()) {
            return null;
        }

        // Une nuit par tranche de 24h commencée, 1h de tolérance, minimum 1 nuit
        $nuits = max(1, (int) ceil(($arrivee->diffInMinutes($depart) - 60) / 1440));
        $tarif = $sejour->reservation->chambre->typeChambres->tarif_par_nuit;
        $services = ServiceSupplementaire::where('sejour_id', $sejour->id)->sum('prix');

        return round($nuits * $tarif + $services, 2);
    }
}