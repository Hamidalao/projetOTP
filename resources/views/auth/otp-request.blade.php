<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Demande OTP</title>

    <link rel="stylesheet" href="/Jquery compresse/fontawesome-free-6.4.0-web/css/all.min.css">
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.css">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Recevoir un code OTP</h4>
                    </div>

                    <div class="card-body p-4">
                        @if (session('status'))
                        <div class="alert alert-success text-center">
                            {{ session('status') }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('otp.request') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse email</label>
                                <input id="email" type="email" name="email" class="form-control" required autofocus>
                                @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i> Envoyer le code OTP
                                </button>
                            </div>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="{{ route('login') }}" class="text-decoration-none">Retour à la connexion</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="/assetsDashboard/js/jquery-3.6.0.min.js"></script>
    <script src="/assetsDashboard/js/bootstrap.bundle.min.js"></script>
</body>

</html>