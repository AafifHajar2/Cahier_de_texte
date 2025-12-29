@extends('layouts.admin')

@section('title', 'Cahiers de Texte')

@section('content')
    <h2>Liste des Cahiers de Texte</h2>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Professeur</th>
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
                <td>{{ $cahier->professeur->firstName }} {{ $cahier->professeur->lastName }}</td>
                <td>{{ $cahier->module->nom }}</td>
                <td>{{ $cahier->groupe->nom }}</td>
                <td>{{ $cahier->type_session }}</td>
                <td>
                    <a class="btn btn-success btn-sm" href="{{ route('admin.cahiers.show', $cahier->id) }}">Voir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $cahiers->links() }}
@endsection

