@extends('layouts.professeur')

@section('title', 'Nouveau Cahier de Texte')

@section('content')
    <h2>Nouveau Cahier de Texte</h2>
    <form method="POST" action="{{ route('professeur.cahier.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Module</label>
            <select name="module_id" class="form-control" required>
                <option value="">Sélectionner un module</option>
                @foreach ($modules as $module)
                    <option value="{{ $module->id }}">{{ $module->nom }} ({{ $module->matiere->nom }})</option>
                @endforeach
            </select>
            @error('module_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Groupe</label>
            <select name="groupe_id" class="form-control" required>
                <option value="">Sélectionner un groupe</option>
                @foreach ($groupes as $groupe)
                    <option value="{{ $groupe->id }}">{{ $groupe->nom }} ({{ $groupe->filiere->nom }})</option>
                @endforeach
            </select>
            @error('groupe_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Type de session</label>
            <select name="type_session" class="form-control" required>
                <option value="cours">Cours</option>
                <option value="TP">TP</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <textarea name="contenu" class="form-control" rows="10" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Remarques (optionnel)</label>
            <textarea name="remarques" class="form-control" rows="5"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('professeur.dashboard') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

