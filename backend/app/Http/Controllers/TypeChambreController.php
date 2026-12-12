<?php

namespace App\Http\Controllers;

use App\Models\TypeChambre;
use Illuminate\Http\Request;

class TypeChambreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $typesChambres = TypeChambre::all();
        return response()->json($typesChambres);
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
            'libelle' => 'required|string|max:60',
            'capacite_max'=> 'required|integer|min:1',
            'tarif_par_nuit' => 'required|numeric|min:0'
        ]);

        $typeChambre = TypeChambre::create($validated);
        return response()->json([
            'message' => 'Type de chambre créé avec succès',
            'data' => $typeChambre,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $typeChambre= TypeChambre::find($id);
        if (!$typeChambre){
            return response()->json([
                'message'=>'Type de chambre introuvable'
            ], 404);
        }
        return response()->json([
            'data' => $typeChambre
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TypeChambre $typeChambre)
    {
        $validated=$request->validate([
            'libelle' => 'sometimes|required|string|max:60',
            'capacite_max'=> 'sometimes|required|integer|min:1',
            'tarif_par_nuit' => 'sometimes|required|numeric|min:0'
        ]);

        $typeChambre->update($validated);
        return response()->json([
            'message' => 'Type de chambre mis à jour avec succès',
            'data' => $typeChambre,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TypeChambre $typeChambre)
    {
        $typeChambre->delete();
        return response()->json([
            'message' => 'Type de chambre supprimé avec succès',
        ], 200);
    }
}
