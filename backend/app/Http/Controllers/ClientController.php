<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        return response()->json($clients);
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
            'user_id' => 'required|integer|exists:users,id',
            'CIN' => 'required|string|max:15|unique:clients,CIN',
            'nom' => 'required|string|max:60',
            'prenom' => 'required|string|max:60',
            'telephone' => 'required|string|max:20|unique:clients,telephone',
        ]);

        $client = Client::create($validated);
        $client->load('user');
        return response()->json([
            'message' => 'Client créé avec succès',
            'data' => $client,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $client = Client::with('user')->find($id);

    if (!$client) {
        return response()->json([
            'message' => 'Client introuvable',
        ], 404);
    }

    return response()->json([
        'data' => $client,
    ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'user_id' => 'sometimes|required|integer|exists:users,id',
            'CIN' => 'sometimes|required|string|max:15|unique:clients,CIN,' . $client->id,
            'nom' => 'sometimes|required|string|max:60',
            'prenom' => 'sometimes|required|string|max:60',
            'telephone' => 'sometimes|required|string|max:20|unique:clients,telephone,' . $client->id,
        ]);

        $client->update($validated);
        $client->load('user');
        return response()->json([
            'message' => 'Client mis à jour avec succès',
            'data' => $client,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        $client->delete();

        return response()->json([
            'message' => 'Client supprimé avec succès',
        ], 200);
    }
}
