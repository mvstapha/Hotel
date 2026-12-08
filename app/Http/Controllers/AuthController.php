<?php

namespace App\Http\Controllers;
use App\Models\Utilisateur;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|min:8',
            'phone' => 'required|string|max:20',
        ]);

        $clientRole = Role::where('name', 'client')->first(); //get the role where the role.name is client so it's obligation for every register to be a client only, admin and recep created from db

        $user = Utilisateur::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'phone' => $validated['phone'],
            'role_id' => $clientRole->id,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inscription réussie',
            'user' => $user,
            'token' => $token
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = Utilisateur::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

        //token created by auth:sanctum to verify looged in or not
        $token = $user->createToken('auth_token')->plainTextToken; //plainText... gives the token value to react js in api

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user->load('role'),  //all infos of its role in object format
            'token' => $token
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }


    public function user(Request $request)
    {
        return response()->json(
            $request->user()->load('role')  //brings actual user and its role
        );
    }

}
