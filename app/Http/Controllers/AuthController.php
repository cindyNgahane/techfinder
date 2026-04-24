<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $request->validate([
            'nom_user' => 'required|string|max:255',
            'prenom_user' => 'required|string|max:255',
            'login_user' => 'required|string|unique:utilisateurs,login_user',
            'password_user' => 'required|string|min:8|confirmed',
            'tel_user' => 'nullable|string',
            'sexe_user' => 'required|in:M,F',
            'role_user' => 'required|in:client,technicien,admin',
        ]);

        $utilisateur = Utilisateur::create([
            'code_user' => \Illuminate\Support\Str::uuid(),
            'nom_user' => $request->nom_user,
            'prenom_user' => $request->prenom_user,
            'login_user' => $request->login_user,
            'password_user' => Hash::make($request->password_user),
            'tel_user' => $request->tel_user,
            'sexe_user' => $request->sexe_user,
            'role_user' => $request->role_user,
            'etat_user' => 'actif',
        ]);

        $token = $utilisateur->createToken('API Token')->plainTextToken;

        return response()->json([
            'message' => 'Utilisateur enregistré avec succès',
            'user' => $utilisateur,
            'token' => $token
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $request->validate([
            'login_user' => 'required|string',
            'password_user' => 'required|string',
        ]);

        $utilisateur = Utilisateur::where('login_user', $request->login_user)->first();

        if (!$utilisateur || !Hash::check($request->password_user, $utilisateur->password_user)) {
            throw ValidationException::withMessages([
                'login_user' => ['Les informations d\'identification sont incorrectes.'],
            ]);
        }

        // Delete existing tokens
        $utilisateur->tokens()->delete();

        $token = $utilisateur->createToken('API Token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $utilisateur,
            'token' => $token
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}