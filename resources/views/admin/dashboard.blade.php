@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <h2>Tableau de bord - Administration</h2>
    
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Créer un Module</h5>
                    <p class="card-text">Créez un nouveau module de cours.</p>
                    <a href="{{ route('admin.modules.create') }}" class="btn btn-success">Créer un Module</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Créer un Groupe</h5>
                    <p class="card-text">Créez un nouveau groupe d'étudiants.</p>
                    <a href="{{ route('admin.groupes.create') }}" class="btn btn-success">Créer un Groupe</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Créer une Matière</h5>
                    <p class="card-text">Créez une nouvelle matière (nécessaire avant de créer des modules).</p>
                    <a href="{{ route('admin.matieres.create') }}" class="btn btn-success">Créer une Matière</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Créer une Filière</h5>
                    <p class="card-text">Créez une nouvelle filière (nécessaire avant de créer des groupes).</p>
                    <a href="{{ route('admin.filieres.create') }}" class="btn btn-success">Créer une Filière</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Créer un Professeur</h5>
                    <p class="card-text">Créez un nouveau compte professeur.</p>
                    <a href="{{ route('admin.professeurs.create') }}" class="btn btn-success">Créer un Professeur</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Assignations</h5>
                    <p class="card-text">Assignez des modules et groupes aux professeurs.</p>
                    <a href="{{ route('admin.assignations.index') }}" class="btn btn-primary">Gérer les Assignations</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="alert alert-info mt-4">
        <h5>Ordre recommandé de création :</h5>
        <ol>
            <li><strong>Filières</strong> → Créez d'abord les filières</li>
            <li><strong>Groupes</strong> → Puis créez les groupes (ils doivent être liés à une filière)</li>
            <li><strong>Matières</strong> → Créez les matières</li>
            <li><strong>Modules</strong> → Puis créez les modules (ils doivent être liés à une matière)</li>
            <li><strong>Professeurs</strong> → Créez les comptes professeurs</li>
            <li><strong>Assignations</strong> → Assignez les modules et groupes aux professeurs</li>
        </ol>
    </div>
@endsection

