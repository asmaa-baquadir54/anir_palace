<?php

namespace App\Http\Controllers;

use App\Models\ServiceSupplementaire;
use Illuminate\Http\Request;

class ServiceSupplementaireController extends Controller
{
    // Afficher tous les services
    public function index()
    {
        $services = ServiceSupplementaire::with('sejour')->get();

        return response()->json(['data' => $services]);
    }

    // Ajouter un service
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sejour_id' => 'required|exists:sejours,id',
            'nom_service' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
        ]);

        $service = ServiceSupplementaire::create($validated);

        return response()->json($service, 201);
    }

    // Afficher un service
    public function show(ServiceSupplementaire $serviceSupplementaire)
    {
        $serviceSupplementaire->load('sejour');

        return response()->json($serviceSupplementaire);
    }

    // Modifier un service
    public function update(Request $request, ServiceSupplementaire $serviceSupplementaire)
    {
        $validated = $request->validate([
            'sejour_id' => 'sometimes|required|exists:sejours,id',
            'nom_service' => 'sometimes|required|string|max:255',
            'prix' => 'sometimes|required|numeric|min:0',
        ]);

        $serviceSupplementaire->update($validated);

        return response()->json($serviceSupplementaire);
    }

    // Supprimer un service
    public function destroy(ServiceSupplementaire $serviceSupplementaire)
    {
        $serviceSupplementaire->delete();

        return response()->json([
            'message' => 'Service supplémentaire supprimé avec succès'
        ]);
    }
}
