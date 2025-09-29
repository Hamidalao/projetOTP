<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.css">
</head>

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Bienvenue, {{ Auth::user()->name }} </h2>

            <!-- Formulaire de déconnexion -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger">Déconnexion</button>
            </form>
        </div>


        <div class="card shadow-sm">

            <div class="card-body">
                <p>Vous êtes maintenant connecté à votre tableau de bord.</p>
                <!-- Tu peux ajouter ici des liens, des statistiques, etc. -->
            </div>
        </div>
        <a href="{{ route('profile') }}" class="btn btn-secondary">
            Modifier mon profil
        </a>

    </div>

    <script src="/assetsDashboard/js/bootstrap.bundle.min.js"></script>
</body>

</html>