<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypeChambre;
use Illuminate\Validation\Rule;

class TypeChambreController extends Controller
{
    public function index()
    {
        $types = TypeChambre::all();

        return response()->json($types);
    }

    public function show($id)
    {
        $type = TypeChambre::findOrFail($id);

        return response()->json($type);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:type_chambres,name',
            'description' => 'nullable|string',
            'max_capacity' => 'required|integer|min:1',
            'base_price' => 'required|numeric|min:0',
        ]);

        $type = TypeChambre::create($validated);

        return response()->json([
            'message' => 'Type de chambre ajouté avec succès',
            'type' => $type
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $type = TypeChambre::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255', Rule::unique('type_chambres', 'name')->ignore($id)],
            'description' => 'nullable|string',
            'max_capacity' => 'sometimes|integer|min:1',
            'base_price' => 'sometimes|numeric|min:0',
        ]);

        $type->update($validated);

        return response()->json([
            'message' => 'Type de chambre modifié avec succès',
            'type' => $type
        ]);
    }

    public function destroy($id)
    {
        $type = TypeChambre::findOrFail($id);

        $type->delete();

        return response()->json([
            'message' => 'Type de chambre supprimé avec succès'
        ]);
    }
}
