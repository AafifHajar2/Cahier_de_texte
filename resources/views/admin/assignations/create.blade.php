@extends('layouts.admin')

@section('title', 'Assigner Modules et Groupes')

@section('content')
    <h2>Assigner Modules et Groupes à {{ $professeur->firstName }} {{ $professeur->lastName }}</h2>
    <form method="POST" action="{{ route('admin.assignations.store', $professeur->id) }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Modules</label>
            <select name="modules[]" class="form-control" multiple size="10">
                @foreach ($modules as $module)
                    <option value="{{ $module->id }}" {{ $professeur->modules->contains($module->id) ? 'selected' : '' }}>
                        {{ $module->nom }} ({{ $module->matiere->nom }})
                    </option>
                @endforeach
            </select>
            <small class="form-text text-muted">Maintenez Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs modules</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Groupes</label>
            <select name="groupes[]" class="form-control" multiple size="10">
                @foreach ($groupes as $groupe)
                    <option value="{{ $groupe->id }}" {{ $professeur->groupes->contains($groupe->id) ? 'selected' : '' }}>
                        {{ $groupe->nom }} ({{ $groupe->filiere->nom }})
                    </option>
                @endforeach
            </select>
            <small class="form-text text-muted">Maintenez Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs groupes</small>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('admin.assignations.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection

