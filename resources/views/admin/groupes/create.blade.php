@extends('layouts.admin')

@section('title', 'Créer un Groupe')

@section('content')
    <h2>Créer un Groupe</h2>
    <form method="POST" action="{{ route('admin.groupes.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Filière</label>
            <select name="filiere_id" class="form-control" required>
                <option value="">Sélectionner une filière</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('admin.groupes.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

