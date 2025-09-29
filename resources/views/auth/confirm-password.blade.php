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
                    <div class="card-header bg-secondary text-white text-center">
                        <h4>Confirmer le mot de passe</h4>
                    </div>

                    <div class="card-body">
                        <p class="text-center mb-4">Veuillez confirmer votre mot de passe avant de continuer.</p>

                        <form method="POST" action="{{ route('password.confirm') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input id="password" type="password" class="form-control" name="password" required
                                    autofocus>
                                @error('password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-secondary">Confirmer</button>
                            </div>
                        </form>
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