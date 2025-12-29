@extends('layouts.admin')

@section('title', 'Créer un Module')

@section('content')
    <h2>Créer un Module</h2>
    <form method="POST" action="{{ route('admin.modules.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Matière</label>
            <select name="matiere_id" class="form-control" required>
                <option value="">Sélectionner une matière</option>
                @foreach ($matieres as $matiere)
                    <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('admin.modules.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

