<?php

namespace App\Http\Controllers;

use App\Models\Sejour;
use Illuminate\Http\Request;

class SejourController extends Controller
{
    // Afficher tous les séjours
    public function index()
    {
        $sejours = Sejour::with('reservation')->get();

        return response()->json(['data' => $sejours]);
    }

    // Ajouter un séjour
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'dateArrivee' => 'required|date',
            'dateDepart' => 'nullable|date|after:dateArrivee',
        ]);

        $sejour = Sejour::create($validated);

        return response()->json($sejour, 201);
    }

    // Afficher un séjour
    public function show(Sejour $sejour)
    {
        $sejour->load('reservation');

        return response()->json($sejour);
    }

    // Modifier un séjour
    public function update(Request $request, Sejour $sejour)
    {
        $request->merge([
            'dateArrivee' => $request->input(
                'dateArrivee',
                $sejour->dateArrivee
            ),
            'dateDepart' => $request->input(
                'dateDepart',
                $sejour->dateDepart
            ),
        ]);

        $validated = $request->validate([
            'reservation_id' => 'sometimes|required|exists:reservations,id',
            'dateArrivee' => 'required|date',
            'dateDepart' => 'nullable|date|after:dateArrivee',
        ]);

        $sejour->update($validated);

        return response()->json($sejour);
    }

    // Supprimer un séjour
    public function destroy(Sejour $sejour)
    {
        $sejour->delete();

        return response()->json([
            'message' => 'Séjour supprimé avec succès'
        ]);
    }
}
