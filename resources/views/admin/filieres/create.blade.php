@extends('layouts.admin')

@section('title', 'Créer une Filière')

@section('content')
    <h2>Créer une Filière</h2>
    <form method="POST" action="{{ route('admin.filieres.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('admin.filieres.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

