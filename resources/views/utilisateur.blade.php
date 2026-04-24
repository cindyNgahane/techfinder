@extends('layouts.app')

@section('content')
<h1>Gestion des Utilisateurs</h1>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

<!-- Recherche -->
<form method="GET" action="{{ route('utilisateurs.index') }}">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher...">
    <button type="submit">Rechercher</button>
</form>

<!-- Formulaire création -->
<form method="POST" action="{{ route('utilisateurs.store') }}">
    @csrf
    <!-- champs : nom_user, prenom_user, login_user, password_user, tel_user, sexe_user, role_user, etat_user -->
    <input type="text" name="nom_user" required>
    <!-- ... autres champs ... -->
    <button type="submit">Créer Utilisateur</button>
</form>

<table>
    <thead>
        <tr><th>Code</th><th>Nom</th><th>Prénom</th><th>Login</th><th>Rôle</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach ($utilisateurs_list as $user)
        <tr>
            <td>{{ $user->code_user }}</td>
            <td>{{ $user->nom_user }}</td>
            <td>{{ $user->prenom_user }}</td>
            <td>{{ $user->login_user }}</td>
            <td>{{ $user->role_user }}</td>
            <td>
                <a href="{{ route('utilisateurs.edit', $user->code_user) }}">Modifier</a>
                <form action="{{ route('utilisateurs.destroy', $user->code_user) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $utilisateurs_list->links() }}
@endsection