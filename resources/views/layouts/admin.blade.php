<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Administration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Administration - Cahier de Texte</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">Accueil</a>
                <a class="nav-link" href="{{ route('admin.professeurs.index') }}">Professeurs</a>
                <a class="nav-link" href="{{ route('admin.filieres.index') }}">Filières</a>
                <a class="nav-link" href="{{ route('admin.groupes.index') }}">Groupes</a>
                <a class="nav-link" href="{{ route('admin.matieres.index') }}">Matières</a>
                <a class="nav-link" href="{{ route('admin.modules.index') }}">Modules</a>
                <a class="nav-link" href="{{ route('admin.assignations.index') }}">Assignations</a>
                <a class="nav-link" href="{{ route('admin.cahiers.index') }}">Cahiers de Texte</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link" style="border:none; background:none; color:rgba(255,255,255,.55);">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

