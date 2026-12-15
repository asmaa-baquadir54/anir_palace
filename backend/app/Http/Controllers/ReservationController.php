<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    // Afficher toutes les réservations
    public function index()
    {
        $reservations = Reservation::with(['client', 'chambre'])->get();

        return response()->json(['data' => $reservations]);
    }

    // Ajouter une réservation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_arrivee' => 'required|date',
            'date_depart' => 'required|date|after:date_arrivee',
            'nbr_personnes' => 'required|integer|min:1',
            'statut' => [
                'required',
                Rule::in([
                    'en_attente',
                    'confirmee',
                    'annulee',
                    'terminee'
                ])
            ],
            'client_id' => 'required|exists:clients,id',
            'chambre_id' => 'required|exists:chambres,id',
        ]);

        $validated['date_creation'] = now();

        $reservation = Reservation::create($validated);

        return response()->json($reservation, 201);
    }

    // Afficher une réservation
    public function show(Reservation $reservation)
    {
        $reservation->load(['client', 'chambre']);

        return response()->json($reservation);
    }

    // Modifier une réservation
    public function update(Request $request, Reservation $reservation)
    {
        $request->merge([
            'date_arrivee' => $request->input(
                'date_arrivee',
                $reservation->date_arrivee
            ),
            'date_depart' => $request->input(
                'date_depart',
                $reservation->date_depart
            ),
        ]);

        $validated = $request->validate([
            'date_arrivee' => 'required|date',
            'date_depart' => 'required|date|after:date_arrivee',
            'nbr_personnes' => 'sometimes|required|integer|min:1',
            'statut' => [
                'sometimes',
                'required',
                Rule::in([
                    'en_attente',
                    'confirmee',
                    'annulee',
                    'terminee'
                ])
            ],
            'client_id' => 'sometimes|required|exists:clients,id',
            'chambre_id' => 'sometimes|required|exists:chambres,id',
        ]);

        $reservation->update($validated);

        return response()->json($reservation);
    }

    // Supprimer une réservation
    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return response()->json([
            'message' => 'Réservation supprimée avec succès'
        ]);
    }
}
