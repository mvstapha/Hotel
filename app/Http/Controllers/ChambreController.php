<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chambre;
use App\Models\TypeChambre;
use Illuminate\Validation\Rule;

class ChambreController extends Controller
{
    public function index()
    {
        $chambres = Chambre::with(['typeChambre', 'equipements'])->get();

        return response()->json($chambres);
    }
    public function show($id)
    {
        $chambre = Chambre::with(['typeChambre', 'equipements'])->findOrFail($id);

        return response()->json($chambre);
    }

    public function disponibles(Request $request)
    {
        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'number_of_guests' => 'required|integer|min:1',
        ]);

        $chambres = Chambre::with(['typeChambre', 'equipements'])
            ->whereHas('typeChambre', function ($query) use ($validated) {
                $query->where('max_capacity', '>=', $validated['number_of_guests']);
            })
            ->whereDoesntHave('reservations', function ($query) use ($validated) {
                $query->where('check_in', '<', $validated['check_out'])
                    ->where('check_out', '>', $validated['check_in']);
            })
            ->get();

        return response()->json($chambres);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:type_chambres,id',
            'room_number' => 'required|string|unique:chambres,room_number',
            'floor' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);

        $chambre = Chambre::create($validated);

        return response()->json([
            'message' => 'Chambre ajoutée avec succès',
            'chambre' => $chambre
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $chambre = Chambre::findOrFail($id);

        $validated = $request->validate([
            'room_type_id' => 'sometimes|exists:type_chambres,id',
            'room_number' => ['sometimes', 'string', Rule::unique('chambres', 'room_number')->ignore($id)],
            'floor' => 'sometimes|integer|min:0',
            'description' => 'nullable|string',
            'price_per_night' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|string',
        ]);

        $chambre->update($validated);

        return response()->json([
            'message' => 'Chambre modifiée avec succès',
            'chambre' => $chambre
        ]);
    }

    public function destroy($id)
    {
        $chambre = Chambre::findOrFail($id);

        $chambre->delete();

        return response()->json([
            'message' => 'Chambre supprimée avec succès'
        ]);
    }
}
