@extends('layouts.admin')

@section('title', 'Groupes')

@section('content')
    <h2>Liste des Groupes</h2>
    <a class="btn btn-primary mb-3" href="{{ route('admin.groupes.create') }}" role="button">Ajouter un Groupe</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Filière</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($groupes as $groupe)
            <tr>
                <td>{{ $groupe->id }}</td>
                <td>{{ $groupe->nom }}</td>
                <td>{{ $groupe->filiere->nom }}</td>
                <td>
                    <a class="btn btn-success btn-sm" href="{{ route('admin.groupes.show', $groupe->id) }}">Voir</a>
                    <form action="{{ route('admin.groupes.destroy', $groupe->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $groupes->links() }}
@endsection

