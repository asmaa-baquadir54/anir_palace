<?php

namespace App\Http\Controllers;

use App\Models\Manager;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $managers = Manager::all();
        return response()->json($managers);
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
            'user_id' => 'required|integer|exists:users,id,role,manager|unique:managers,user_id',
            'matricule' => 'required|string|max:20|unique:managers,matricule',
            'nom' => 'required|string|max:60',
            'prenom' => 'required|string|max:60',
            'telephone' => 'required|string|max:20',
        ]);

        $manager = Manager::create($validated);
        $manager->load('user');
        return response()->json([
            'message' => 'Manager créé avec succès',
            'data' => $manager,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $manager = Manager::with('user')->find($id);

        if (!$manager) {
            return response()->json([
                'message' => 'Manager introuvable',
            ], 404);
        }

        return response()->json([
            'data' => $manager,
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Manager $manager)
    {
        $validated = $request->validate([
            'user_id' => 'sometimes|required|integer|exists:users,id,role,manager|unique:managers,user_id,' . $manager->id,
            'matricule' => 'sometimes|required|string|max:20|unique:managers,matricule,' . $manager->id,
            'nom' => 'sometimes|required|string|max:60',
            'prenom' => 'sometimes|required|string|max:60',
            'telephone' => 'sometimes|required|string|max:20',
        ]);

        $manager->update($validated);
        $manager->load('user');
        return response()->json([
            'message' => 'Manager mis à jour avec succès',
            'data' => $manager,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Manager $manager)
    {
        $manager->delete();

        return response()->json([
            'message' => 'Manager supprimé avec succès',
        ], 200);
    }
}