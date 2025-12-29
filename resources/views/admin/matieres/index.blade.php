@extends('layouts.admin')

@section('title', 'Matières')

@section('content')
    <h2>Liste des Matières</h2>
    <a class="btn btn-primary mb-3" href="{{ route('admin.matieres.create') }}" role="button">Ajouter une Matière</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($matieres as $matiere)
            <tr>
                <td>{{ $matiere->id }}</td>
                <td>{{ $matiere->nom }}</td>
                <td>{{ $matiere->description }}</td>
                <td>
                    <a class="btn btn-success btn-sm" href="{{ route('admin.matieres.show', $matiere->id) }}">Voir</a>
                    <form action="{{ route('admin.matieres.destroy', $matiere->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $matieres->links() }}
@endsection

