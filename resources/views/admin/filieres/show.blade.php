@extends('layouts.admin')

@section('title', 'Modifier une Filière')

@section('content')
    <h2>Modifier la Filière</h2>
    <form method="POST" action="{{ route('admin.filieres.update', $filiere->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $filiere->nom }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $filiere->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="{{ route('admin.filieres.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

