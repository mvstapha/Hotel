<?php

namespace App\Http\Controllers;
use App\Models\Avis;

use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:chambres,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $avis = Avis::create([
            'user_id' => $request->user()->id,
            'room_id' => $validated['room_id'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return response()->json([
            'message' => 'Avis ajouté avec succès',
            'avis' => $avis
        ], 201);
    }

    public function index()
    {
        $avis = Avis::with(['utilisateur', 'chambre'])->get();

        return response()->json($avis);
    }

    public function destroy($id)
    {
        $avis = Avis::findOrFail($id);

        $avis->delete();

        return response()->json([
            'message' => 'Avis supprimé avec succès'
        ]);
    }
}
