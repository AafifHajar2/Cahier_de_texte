@extends('layouts.admin')

@section('title', 'Modifier un Groupe')

@section('content')
    <h2>Modifier le Groupe</h2>
    <form method="POST" action="{{ route('admin.groupes.update', $groupe->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $groupe->nom }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Filière</label>
            <select name="filiere_id" class="form-control" required>
                @foreach (\App\Models\Filiere::all() as $filiere)
                    <option value="{{ $filiere->id }}" {{ $filiere->id == $groupe->filiere_id ? 'selected' : '' }}>{{ $filiere->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="{{ route('admin.groupes.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

