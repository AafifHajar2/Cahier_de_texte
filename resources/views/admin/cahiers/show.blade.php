@extends('layouts.admin')

@section('title', 'Détails du Cahier de Texte')

@section('content')
    <h2>Détails du Cahier de Texte</h2>
    <div class="card">
        <div class="card-body">
            <p><strong>Date:</strong> {{ $cahier->date->format('d/m/Y') }}</p>
            <p><strong>Professeur:</strong> {{ $cahier->professeur->firstName }} {{ $cahier->professeur->lastName }}</p>
            <p><strong>Module:</strong> {{ $cahier->module->nom }}</p>
            <p><strong>Groupe:</strong> {{ $cahier->groupe->nom }}</p>
            <p><strong>Type de session:</strong> {{ $cahier->type_session }}</p>
            <p><strong>Contenu:</strong></p>
            <div class="border p-3 mb-3">{{ $cahier->contenu }}</div>
            @if($cahier->remarques)
                <p><strong>Remarques:</strong></p>
                <div class="border p-3">{{ $cahier->remarques }}</div>
            @endif
        </div>
    </div>
    <a href="{{ route('admin.cahiers.index') }}" class="btn btn-secondary mt-3">Retour</a>
@endsection

