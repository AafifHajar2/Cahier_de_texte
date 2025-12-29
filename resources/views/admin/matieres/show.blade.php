@extends('layouts.admin')

@section('title', 'Modifier une Matière')

@section('content')
    <h2>Modifier la Matière</h2>
    <form method="POST" action="{{ route('admin.matieres.update', $matiere->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $matiere->nom }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $matiere->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="{{ route('admin.matieres.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

