<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Sejour;
use App\Models\ServiceSupplementaire;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FactureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $factures = Facture::all();
        return response()->json($factures);
    }

    /**
     * Show the form for creating a new resource.
     */
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sejour_id' => 'required|integer|exists:sejours,id',
        ]);

        $sejour = Sejour::find($validated['sejour_id']);

        if (Facture::where('sejour_id', $sejour->id)->where('statut', '!=', 'ANNULEE')->exists()) {
            return response()->json([
                'message' => 'Ce séjour a déjà une facture active',
            ], 422);
        }

        if (!$sejour->dateDepart) {
            return response()->json([
                'message' => 'Date de départ non renseignée',
            ], 422);
        }

        $arrivee = Carbon::parse($sejour->dateArrivee);
        $depart = Carbon::parse($sejour->dateDepart);

        if ($depart->lt($arrivee) || $depart->isFuture()) {
            return response()->json([
                'message' => 'Date de départ invalide',
            ], 422);
        }

        // Une nuit par tranche de 24h commencée, 1h de tolérance, minimum 1 nuit
        $nuits = max(1, (int) ceil(($arrivee->diffInMinutes($depart) - 60) / 1440));
        $tarif = $sejour->reservation->chambre->typeChambres->tarif_par_nuit;
        $services = ServiceSupplementaire::where('sejour_id', $sejour->id)->sum('prix');
        $montant = round($nuits * $tarif + $services, 2);

        $facture = Facture::create([
            'sejour_id' => $sejour->id,
            'date_emission' => now(),
            'montant_total' => $montant,
            'statut' => 'NON_PAYEE',
        ]);
        $facture->load('sejour');
        return response()->json([
            'message' => 'Facture créée avec succès',
            'data' => $facture,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $facture = Facture::with('sejour')->find($id);

        if (!$facture) {
            return response()->json([
                'message' => 'Facture introuvable',
            ], 404);
        }

        return response()->json([
            'data' => $facture,
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facture $facture)
    {
        if ($facture->statut === 'ANNULEE') {
            return response()->json([
                'message' => 'Une facture annulée ne peut pas être modifiée',
            ], 422);
        }

        $sejour = $facture->sejour;

        if (!$sejour->dateDepart) {
            return response()->json([
                'message' => 'Date de départ non renseignée',
            ], 422);
        }

        $arrivee = Carbon::parse($sejour->dateArrivee);
        $depart = Carbon::parse($sejour->dateDepart);

        if ($depart->lt($arrivee) || $depart->isFuture()) {
            return response()->json([
                'message' => 'Date de départ invalide',
            ], 422);
        }

        // Une nuit par tranche de 24h commencée, 1h de tolérance, minimum 1 nuit
        $nuits = max(1, (int) ceil(($arrivee->diffInMinutes($depart) - 60) / 1440));
        $tarif = $sejour->reservation->chambre->typeChambres->tarif_par_nuit;
        $services = ServiceSupplementaire::where('sejour_id', $sejour->id)->sum('prix');
        $montant = round($nuits * $tarif + $services, 2);

        $facture->update(['montant_total' => $montant]);
        $facture->paiements()->update(['montant' => $montant]);
        $facture->load('sejour');
        return response()->json([
            'message' => 'Facture mise à jour avec succès',
            'data' => $facture,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facture $facture)
    {
        if ($facture->statut === 'ANNULEE') {
            return response()->json([
                'message' => 'Cette facture est déjà annulée',
            ], 422);
        }

        if ($facture->paiements()->exists()) {
            return response()->json([
                'message' => 'Supprimez d\'abord le paiement de cette facture',
            ], 422);
        }

        $facture->update(['statut' => 'ANNULEE']);
        $facture->load('sejour');
        return response()->json([
            'message' => 'Facture annulée avec succès',
            'data' => $facture,
        ], 200);
    }
}