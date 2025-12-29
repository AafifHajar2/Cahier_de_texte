@extends('layouts.admin')

@section('title', 'Filières')

@section('content')
    <h2>Liste des Filières</h2>
    <a class="btn btn-primary mb-3" href="{{ route('admin.filieres.create') }}" role="button">Ajouter une Filière</a>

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
            @foreach ($filieres as $filiere)
            <tr>
                <td>{{ $filiere->id }}</td>
                <td>{{ $filiere->nom }}</td>
                <td>{{ $filiere->description }}</td>
                <td>
                    <a class="btn btn-success btn-sm" href="{{ route('admin.filieres.show', $filiere->id) }}">Voir</a>
                    <form action="{{ route('admin.filieres.destroy', $filiere->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $filieres->links() }}
@endsection

