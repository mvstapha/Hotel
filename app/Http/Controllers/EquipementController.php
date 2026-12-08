<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipement;

class EquipementController extends Controller
{
    public function index()
    {
        $equipements = Equipement::all();

        return response()->json($equipements);
    }

    public function show($id)
    {
        $equipement = Equipement::findOrFail($id);

        return response()->json($equipement);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:equipements,name',
            'description' => 'nullable|string',
        ]);

        $equipement = Equipement::create($validated);

        return response()->json([
            'message' => 'Équipement ajouté avec succès',
            'equipement' => $equipement
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $equipement = Equipement::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255|unique:equipements,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $equipement->update($validated);

        return response()->json([
            'message' => 'Équipement modifié avec succès',
            'equipement' => $equipement
        ]);
    }

    public function destroy($id)
    {
        $equipement = Equipement::findOrFail($id);

        $equipement->delete();

        return response()->json([
            'message' => 'Équipement supprimé avec succès'
        ]);
    }
}
