<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    // public function index()
    // {
    //     $utilisateurs_list = Utilisateur::all(); // Remplacez par la logique pour récupérer les utilisateurs
    //     return view('utilisateur', compact('utilisateurs_list'));
    // }


    public function index(Request $request)
    {
        $search = $request->input('search');

        $utilisateurs_list = Utilisateur::when($search, function ($query, $search) {
                $query->where('nom_user', 'like', "%{$search}%")
                    ->orWhere('prenom_user', 'like', "%{$search}%")
                    ->orWhere('login_user', 'like', "%{$search}%")
                    ->orWhere('tel_user', 'like', "%{$search}%")
                    ->orWhere('role_user', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('utilisateur', compact('utilisateurs_list', 'search'));
    }


    public function store(Request $request)
    {
        $request->validate([
                'nom_user' => 'required|string',
                'prenom_user' => 'required|string',
                'login_user' => 'required|string|unique:utilisateurs,login_user',
                'password_user' => 'nullable|string|min:6',
                'tel_user' => 'nullable|string',
                'sexe_user' => 'nullable|in:M,F',
                'role_user' => 'required|in:client,technicien,administrateur',
                'etat_user' => 'nullable|in:actif,inactif,bloquer'
        ]);

        try {
            $utilisateur = Utilisateur::create([
                'code_user' => substr(uniqid('user_'), 0, 15),// Génère un code utilisateur unique en utilisant uniqid() et en le préfixant avec 'user_'. La fonction substr() est utilisée pour limiter la longueur du code à 15 caractères.
                'nom_user' => $request->nom_user,
                'prenom_user' => $request->prenom_user,
                'login_user' => $request->login_user,
                'password_user' => bcrypt($request->password_user),
                'tel_user' => $request->tel_user,
                'sexe_user' => $request->sexe_user,
                'role_user' => $request->role_user,
                'etat_user' => $request->etat_user,
            ]);
            return redirect('/web/utilisateurs')->with('success', 'Utilisateur créé avec succès !');
        } catch (\Exception $e) {
            return redirect('/web/utilisateurs')->with('error', 'Erreur lors de la création de l\'utilisateur.');
        }
    }

        public function edit($code_user)
        {
            try {
                $utilisateur = Utilisateur::findOrFail($code_user);
                return view('utilisateur_edit', compact('utilisateur'));
            } catch (\Exception $e) {
                return redirect('/web/utilisateurs')->with('error', 'Utilisateur non trouvé.');
            }
        }

        public function show($code_user)
        {
            try {
                $utilisateur = Utilisateur::findOrFail($code_user);
                return view('utilisateur_show', compact('utilisateur'));
            } catch (\Exception $e) {
                return view('utilisateur', ['error' => 'Utilisateur non trouvé.']);
            }
        }

        public function update(Request $request, $code_user)
        {
            $request->validate([
                'nom_user' => 'required|string',
                'prenom_user' => 'required|string',
                'login_user' => 'required|string|unique:utilisateurs,login_user,' . $code_user . ',code_user',
                'password_user' => 'nullable|string|min:6',
                'tel_user' => 'nullable|string',
                'sexe_user' => 'nullable|in:M,F',
                'role_user' => 'required|in:client,technicien,administrateur',
                'etat_user' => 'nullable|in:actif,inactif,bloquer'
            ]);

            try {
                $utilisateur = Utilisateur::findOrFail($code_user);
                $utilisateur->update([
                    'nom_user' => $request->nom_user,
                    'prenom_user' => $request->prenom_user,
                    'login_user' => $request->login_user,
                    'password_user' => bcrypt($request->password_user),
                    'tel_user' => $request->tel_user,
                    'sexe_user' => $request->sexe_user,
                    'role_user' => $request->role_user,
                    'etat_user' => $request->etat_user,
                ]);
                return redirect('/web/utilisateurs')->with('success', 'Utilisateur mis à jour avec succès !');
            } catch (\Exception $e) {
                return redirect('/web/utilisateurs')->with('error', 'Erreur lors de la mise à jour de l\'utilisateur.');
            }
        }

        public function destroy($code_user)
        {
            try {
                $utilisateur = Utilisateur::findOrFail($code_user);
                $utilisateur->delete();
                return redirect('/web/utilisateurs')->with('success', 'Utilisateur supprimé avec succès !');
            } catch (\Exception $e) {
                return redirect('/web/utilisateurs')->with('error', 'Erreur lors de la suppression de l\'utilisateur.');
            }
        }

 }



