@extends('layouts.admin')

@section('title', 'Professeurs')

@section('content')
    <h2>Liste des Professeurs</h2>
    <a class="btn btn-primary mb-3" href="{{ route('admin.professeurs.create') }}" role="button">Ajouter un Professeur</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($professeurs as $professeur)
            <tr>
                <td>{{ $professeur->id }}</td>
                <td>{{ $professeur->firstName }}</td>
                <td>{{ $professeur->lastName }}</td>
                <td>{{ $professeur->email }}</td>
                <td>
                    <a class="btn btn-success btn-sm" href="{{ route('admin.professeurs.show', $professeur->id) }}">Voir</a>
                    <form action="{{ route('admin.professeurs.destroy', $professeur->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $professeurs->links() }}
@endsection

