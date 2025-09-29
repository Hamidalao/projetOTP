<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0" />
    <title>Register</title>

    <link rel="stylesheet" href="/Jquery compresse/fontawesome-free-6.4.0-web/css/all.min.css">
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.css">
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Mot de passe oublié</h4>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                        <div class="alert alert-success text-center">
                            {{ session('status') }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input type="email" class="form-control" name="email" id="email" required autofocus>
                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Envoyer le lien de
                                    réinitialisation</button>
                            </div>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="{{ route('login') }}">Retour à la connexion</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="/assetsDashboard/js/jquery-3.6.0.min.js"></script>
    <script src="/assetsDashboard/js/bootstrap.bundle.min.js"></script>
    <script src="/assetsDashboard/js/script.js"></script>

</body>

</html>