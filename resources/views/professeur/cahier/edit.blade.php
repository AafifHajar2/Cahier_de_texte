@extends('layouts.professeur')

@section('title', 'Modifier le Cahier de Texte')

@section('content')
    <h2>Modifier le Cahier de Texte</h2>
    <form method="POST" action="{{ route('professeur.cahier.update', $cahier->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Module</label>
            <select name="module_id" class="form-control" required>
                @foreach ($modules as $module)
                    <option value="{{ $module->id }}" {{ $module->id == $cahier->module_id ? 'selected' : '' }}>
                        {{ $module->nom }} ({{ $module->matiere->nom }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Groupe</label>
            <select name="groupe_id" class="form-control" required>
                @foreach ($groupes as $groupe)
                    <option value="{{ $groupe->id }}" {{ $groupe->id == $cahier->groupe_id ? 'selected' : '' }}>
                        {{ $groupe->nom }} ({{ $groupe->filiere->nom }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ $cahier->date->format('Y-m-d') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Type de session</label>
            <select name="type_session" class="form-control" required>
                <option value="cours" {{ $cahier->type_session == 'cours' ? 'selected' : '' }}>Cours</option>
                <option value="TP" {{ $cahier->type_session == 'TP' ? 'selected' : '' }}>TP</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <textarea name="contenu" class="form-control" rows="10" required>{{ $cahier->contenu }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Remarques (optionnel)</label>
            <textarea name="remarques" class="form-control" rows="5">{{ $cahier->remarques }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="{{ route('professeur.dashboard') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

