@extends('layouts.admin')

@section('title', 'Modifier un Professeur')

@section('content')
    <h2>Modifier le Professeur</h2>
    <form method="POST" action="{{ route('admin.professeurs.update', $professeur->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="firstName" class="form-control" value="{{ $professeur->firstName }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="lastName" class="form-control" value="{{ $professeur->lastName }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $professeur->email }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="{{ route('admin.professeurs.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

