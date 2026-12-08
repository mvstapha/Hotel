<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Utilisateur;
use App\Models\Role;

class UtilisateurController extends Controller
{
    public function index()
    {
        $utilisateurs = Utilisateur::with('role')->get();

        return response()->json($utilisateurs);
    }

    public function show($id)
    {
        $utilisateur = Utilisateur::with('role')->findOrFail($id);

        return response()->json($utilisateur);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
            'role_id' => 'required|exists:roles,id',
        ]);

        $utilisateur = Utilisateur::create($validated);

        return response()->json([
            'message' => 'Utilisateur ajouté avec succès',
            'utilisateur' => $utilisateur->load('role')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => ['sometimes', 'email', Rule::unique('utilisateurs', 'email')->ignore($id)],
            'password' => 'sometimes|string|min:8',
            'phone' => 'sometimes|string|max:20',
            'role_id' => 'sometimes|exists:roles,id',
        ]);

        $utilisateur->update($validated);

        return response()->json([
            'message' => 'Utilisateur modifié avec succès',
            'utilisateur' => $utilisateur->load('role')
        ]);
    }

    public function destroy($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $utilisateur->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé avec succès'
        ]);
    }
}
