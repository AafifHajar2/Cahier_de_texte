@extends('layouts.admin')

@section('title', 'Assignations')

@section('content')
    <h2>Assignations Professeurs - Modules et Groupes</h2>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Professeur</th>
                <th>Modules</th>
                <th>Groupes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($professeurs as $professeur)
            <tr>
                <td>{{ $professeur->id }}</td>
                <td>{{ $professeur->firstName }} {{ $professeur->lastName }}</td>
                <td>
                    @foreach ($professeur->modules as $module)
                        <span class="badge bg-primary">{{ $module->nom }}</span>
                    @endforeach
                </td>
                <td>
                    @foreach ($professeur->groupes as $groupe)
                        <span class="badge bg-success">{{ $groupe->nom }}</span>
                    @endforeach
                </td>
                <td>
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.assignations.create', $professeur->id) }}">Modifier Assignations</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $professeurs->links() }}
@endsection

