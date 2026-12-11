<?php

namespace App\Http\Controllers;

use App\Models\Reciptionniste;
use Illuminate\Http\Request;

class ReciptionnisteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reciptionnistes=Reciptionniste::all();
        return response()->json($reciptionnistes);
    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'matricule' => 'required|string|max:20|unique:reciptionnistes,matricule',
            'nom' => 'required|string|max:60',
            'prenom' => 'required|string|max:60'
        ]);

        $reciptionniste = Reciptionniste::create($validated);
        return response()->json([
            'message' => 'Réceptionniste créé avec succès',
            'data' => $reciptionniste,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reciptionneste =Reciptionniste::find($id);

        if (!$reciptionneste) {
            return response()->json([
                'message' => 'Réceptionniste introuvable',
            ], 404);
        }
        else {
            return response()->json([
                'data' => $reciptionneste,
            ], 200);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reciptionniste $reciptionniste)
    {
        $validated =$request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'matricule' => 'required|string|max:20|unique:reciptionnistes,matricule,'.$reciptionniste->id,
            'nom' => 'required|string|max:60',
            'prenom' => 'required|string|max:60'
        ]);

        $reciptionniste->update($validated);
        return response()->json([
            'message' => 'Réceptionniste mis à jour avec succès',
            'data' => $reciptionniste,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reciptionniste $reciptionniste)
    {
        $reciptionniste->delete();
        return response()->json([
            'message' => 'Réceptionniste supprimé avec succès',
        ], 200);    
    }
}
