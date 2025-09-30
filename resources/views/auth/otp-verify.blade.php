<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vérification OTP</title>

    <link rel="stylesheet" href="/Jquery compresse/fontawesome-free-6.4.0-web/css/all.min.css">
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.css">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Vérification du code OTP</h4>
                    </div>

                    <div class="card-body p-4">
                        @if (session('status'))
                        <div class="alert alert-success text-center">
                            {{ session('status') }}
                        </div>
                        @endif
                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('otp.verify', ['token' => $token]) }}">
                            @csrf

                            <div class="mb-3">
                                <label for="otp" class="form-label">Code reçu par email</label>
                                <input id="otp" type="text" name="otp" class="form-control" required autofocus>
                                @error('otp')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check-circle me-2"></i> Valider le code
                                </button>
                            </div>
                        </form>
                        <div class="mt-3 text-center">
                            <a href="{{ route('otp.request.form') }}" class="text-decoration-none">
                                Renvoyer un nouveau code
                            </a>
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