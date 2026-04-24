@extends('layouts.app')  {{-- ou ton layout principal --}}

@section('content')
<div class="container">
    <h1>Gestion des Compétences</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Formulaire création -->
    <form method="POST" action="{{ route('competence.store') }}">
        @csrf
        <input type="text" name="label_comp" placeholder="Libellé" required>
        <textarea name="description_comp" placeholder="Description"></textarea>
        <button type="submit">Créer Compétence</button>
    </form>

    <!-- Liste paginée -->
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Libellé</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($competences_list as $comp)
            <tr>
                <td>{{ $comp->code_comp }}</td>
                <td>{{ $comp->label_comp }}</td>
                <td>{{ $comp->description_comp }}</td>
                <td>
                    <!-- Formulaire édition / suppression -->
                    <form action="{{ route('competence.update', $comp) }}" method="POST" style="display:inline;">
                        @csrf @method('PUT')
                        <input type="text" name="label_comp" value="{{ $comp->label_comp }}">
                        <button type="submit">Modifier</button>
                    </form>
                    <form action="{{ route('competence.destroy', $comp) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $competences_list->links() }}
</div>
@endsection