@extends('layouts.admin')

@section('title', 'Créer un Professeur')

@section('content')
    <h2>Créer un Professeur</h2>
    <form method="POST" action="{{ route('admin.professeurs.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="firstName" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="lastName" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('admin.professeurs.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

