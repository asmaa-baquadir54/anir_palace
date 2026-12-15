<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class ChambreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chambres = Chambre::with('typeChambres')->get();
        return response()->json(['data' => $chambres]);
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
        'etage' => 'required|integer|min:0',
        'etat' =>['required','string','max:50',
        Rule::in(['disponible','occupe','maintenance','nettoyage'])],
        'typechambre_id' => 'required|integer|exists:type_chambres,id',
        ]);

        $chambre = Chambre::create($validated);
        $chambre->load('typeChambres');

    return response()->json([
        'message' => 'Chambre créée avec succès',
        'data' => $chambre,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Chambre $chambre)
{
    $chambre->load('typeChambres');

    return response()->json($chambre);
}

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chambre $chambre)
    {
        $validated = $request->validate([
            'etage' => 'sometimes|required|integer|min:0',
            'etat' => 'sometimes|required|string|max:50',
            'typechambre_id' => 'sometimes|required|integer|exists:type_chambres,id',
        ]);

        $chambre->update($validated);
        $chambre->load('typeChambres');

        return response()->json([
            'message' => 'Chambre mise à jour avec succès',
            'data' => $chambre,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chambre $chambre)
{
    $chambre->delete();

    return response()->json([
        'message' => 'Chambre supprimée avec succès',
    ], 200);
}
}
