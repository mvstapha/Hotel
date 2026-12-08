<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
   
    public function index()
    {
        $clients = Utilisateur::whereHas('role', function ($query) {
            $query->where('name', 'client');
        })->get();

        return response()->json($clients);
    }

    public function show($id)
    {
        $client = Utilisateur::whereHas('role', function ($query) {
            $query->where('name', 'client');
        })->findOrFail($id);

        return response()->json($client);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
        ]);

        $clientRole = Role::where('name', 'client')->firstOrFail();

        $client = Utilisateur::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'phone' => $validated['phone'],
            'role_id' => $clientRole->id,
        ]);

        return response()->json([
            'message' => 'Client ajouté avec succès',
            'client' => $client
        ], 201);
    }

    // Modifier un client
    public function update(Request $request, $id)
    {
        $client = Utilisateur::whereHas('role', function ($query) {
            $query->where('name', 'client');
        })->findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => ['sometimes', 'email', Rule::unique('utilisateurs', 'email')->ignore($id)],
            'password' => 'sometimes|string|min:8',
            'phone' => 'sometimes|string|max:20',
        ]);

        $client->update($validated);

        return response()->json([
            'message' => 'Client modifié avec succès',
            'client' => $client
        ]);
    }

    // Supprimer un client
    public function destroy($id)
    {
        $client = Utilisateur::whereHas('role', function ($query) {
            $query->where('name', 'client');
        })->findOrFail($id);

        $client->delete();

        return response()->json([
            'message' => 'Client supprimé avec succès'
        ]);
    }
}
