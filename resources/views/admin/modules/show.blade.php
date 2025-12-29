@extends('layouts.admin')

@section('title', 'Modifier un Module')

@section('content')
    <h2>Modifier le Module</h2>
    <form method="POST" action="{{ route('admin.modules.update', $module->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $module->nom }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $module->description }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Matière</label>
            <select name="matiere_id" class="form-control" required>
                @foreach (\App\Models\Matiere::all() as $matiere)
                    <option value="{{ $matiere->id }}" {{ $matiere->id == $module->matiere_id ? 'selected' : '' }}>{{ $matiere->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="{{ route('admin.modules.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

