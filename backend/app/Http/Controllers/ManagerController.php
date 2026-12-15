<?php

namespace App\Http\Controllers;

use App\Models\Manager;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function index()
    {
        $managers = Manager::with('user')->get();
        return response()->json(['data' => $managers]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id,role,manager|unique:managers,user_id',
            'matricule' => 'required|string|max:20|unique:managers,matricule',
        ]);

        $manager = Manager::create($validated);

        return response()->json([
            'message' => 'Manager créé avec succès',
            'data' => $manager->load('user'),
        ], 201);
    }

    public function show(Manager $manager)
    {
        $manager = Manager::load('user');

        if (!$manager) {
            return response()->json(['message' => 'Manager introuvable'], 404);
        }

        return response()->json(['data' => $manager]);
    }

    public function update(Request $request, Manager $manager)
    {
        $validated = $request->validate([
            'user_id' => 'sometimes|required|integer|exists:users,id,role,manager|unique:managers,user_id,' . $manager->id,
            'matricule' => 'sometimes|required|string|max:20|unique:managers,matricule,' . $manager->id,
        ]);

        $manager->update($validated);

        return response()->json([
            'message' => 'Manager mis à jour avec succès',
            'data' => $manager->load('user'),
        ]);
    }

    public function destroy(Manager $manager)
    {
        $manager->delete();

        return response()->json(['message' => 'Manager supprimé avec succès']);
    }
}