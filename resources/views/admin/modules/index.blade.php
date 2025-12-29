@extends('layouts.admin')

@section('title', 'Modules')

@section('content')
    <h2>Liste des Modules</h2>
    <a class="btn btn-primary mb-3" href="{{ route('admin.modules.create') }}" role="button">Ajouter un Module</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Matière</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($modules as $module)
            <tr>
                <td>{{ $module->id }}</td>
                <td>{{ $module->nom }}</td>
                <td>{{ $module->description }}</td>
                <td>{{ $module->matiere->nom }}</td>
                <td>
                    <a class="btn btn-success btn-sm" href="{{ route('admin.modules.show', $module->id) }}">Voir</a>
                    <form action="{{ route('admin.modules.destroy', $module->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $modules->links() }}
@endsection

