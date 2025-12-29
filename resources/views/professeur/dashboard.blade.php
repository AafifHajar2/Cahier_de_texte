@extends('layouts.professeur')

@section('title', 'Tableau de bord')

@section('content')
    <h2>Bienvenue, {{ $professeur->firstName }} {{ $professeur->lastName }}</h2>
    <a class="btn btn-primary mb-3" href="{{ route('professeur.cahier.create') }}" role="button">Nouveau Cahier de Texte</a>

    <h3>Mes Cahiers de Texte</h3>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Module</th>
                <th>Groupe</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cahiers as $cahier)
            <tr>
                <td>{{ $cahier->id }}</td>
                <td>{{ $cahier->date->format('d/m/Y') }}</td>
                <td>{{ $cahier->module->nom }}</td>
                <td>{{ $cahier->groupe->nom }}</td>
                <td>{{ $cahier->type_session }}</td>
                <td>
                    <a class="btn btn-success btn-sm" href="{{ route('professeur.cahier.show', $cahier->id) }}">Voir</a>
                    <a class="btn btn-warning btn-sm" href="{{ route('professeur.cahier.edit', $cahier->id) }}">Modifier</a>
                    <form action="{{ route('professeur.cahier.destroy', $cahier->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $cahiers->links() }}
@endsection

