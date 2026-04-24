@extends('template')

@section('main')
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center bg-primary text-white">
                        <h2>Modifier l'utilisateur</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="/web/utilisateurs/{{ $utilisateur->code_user }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nom_user" class="form-label">Nom :</label>
                                        <input type="text" name="nom_user" id="nom_user" value="{{ $utilisateur->nom_user }}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="prenom_user" class="form-label">Prénom :</label>
                                        <input type="text" name="prenom_user" id="prenom_user" value="{{ $utilisateur->prenom_user }}" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="login_user" class="form-label">Login :</label>
                                <input type="text" name="login_user" id="login_user" value="{{ $utilisateur->login_user }}" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="password_user" class="form-label">Mot de passe (laissez vide pour ne pas modifier) :</label>
                                <input type="password" name="password_user" id="password_user" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="tel_user" class="form-label">Téléphone :</label>
                                <input type="tel" name="tel_user" id="tel_user" value="{{ $utilisateur->tel_user }}" class="form-control">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sexe_user" class="form-label">Sexe :</label>
                                        <select name="sexe_user" id="sexe_user" class="form-control">
                                            <option value="">-- Sélectionner --</option>
                                            <option value="M" {{ $utilisateur->sexe_user === 'M' ? 'selected' : '' }}>Masculin</option>
                                            <option value="F" {{ $utilisateur->sexe_user === 'F' ? 'selected' : '' }}>Féminin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="role_user" class="form-label">Rôle :</label>
                                        <select name="role_user" id="role_user" class="form-control" required>
                                            <option value="">-- Sélectionner --</option>
                                            <option value="client" {{ $utilisateur->role_user === 'client' ? 'selected' : '' }}>Client</option>
                                            <option value="technicien" {{ $utilisateur->role_user === 'technicien' ? 'selected' : '' }}>Technicien</option>
                                            <option value="administrateur" {{ $utilisateur->role_user === 'administrateur' ? 'selected' : '' }}>Administrateur</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="etat_user" class="form-label">État :</label>
                                <select name="etat_user" id="etat_user" class="form-control">
                                    <option value="">-- Sélectionner --</option>
                                    <option value="actif" {{ $utilisateur->etat_user === 'actif' ? 'selected' : '' }}>Actif</option>
                                    <option value="inactif" {{ $utilisateur->etat_user === 'inactif' ? 'selected' : '' }}>Inactif</option>
                                    <option value="bloquer" {{ $utilisateur->etat_user === 'bloquer' ? 'selected' : '' }}>Bloquer</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="/web/utilisateurs" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
