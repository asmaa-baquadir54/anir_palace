<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PaiementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $paiements = Paiement::with('facture')->get();
        return response()->json(['data' => $paiements]);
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
            'facture_id' => 'required|integer|exists:factures,id',
            'mode_paiement' => ['required', 'string', Rule::in(['especes', 'carte_debit', 'carte_credit'])],
        ]);

        $facture = Facture::find($validated['facture_id']);

        if ($facture->statut !== 'impayee') {
            return response()->json([
                'message' => 'Cette facture est déjà payée ou annulée',
            ], 422);
        }

        $validated['montant'] = $facture->montant_total;
        $validated['date_paiement'] = now();

        $paiement = Paiement::create($validated);
        $facture->update(['statut' => 'payee']);

        // Check-out : termine la réservation et libère la chambre
        $reservation = $facture->sejour->reservation;

        if ($reservation->statut !== 'terminee') {
            $reservation->update(['statut' => 'terminee']);
            $reservation->chambre->update(['etat' => 'nettoyage']);
        }

        $paiement->load('facture');
        return response()->json([
            'message' => 'Paiement créé avec succès',
            'data' => $paiement,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Paiement $paiement)
    {
        $paiement->load('facture');

        if (!$paiement) {
            return response()->json([
                'message' => 'Paiement introuvable',
            ], 404);
        }

        return response()->json([
            'data' => $paiement,
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Paiement $paiement)
    {
        $validated = $request->validate([
            'mode_paiement' => ['sometimes', 'required', 'string', Rule::in(['especes', 'carte_debit', 'carte_credit'])],
            'date_paiement' => 'sometimes|required|date',
        ]);

        $paiement->update($validated);
        $paiement->load('facture');
        return response()->json([
            'message' => 'Paiement mis à jour avec succès',
            'data' => $paiement,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paiement $paiement)
    {
        $paiement->facture->update(['statut' => 'impayee']);
        $paiement->delete();

        return response()->json([
            'message' => 'Paiement supprimé avec succès',
        ], 200);
    }
}