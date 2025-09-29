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
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5>Vérification de l'e-mail</h5>
                    </div>

                    <div class="card-body text-center">
                        <p>Avant de continuer, veuillez vérifier votre adresse e-mail en cliquant sur le lien que nous
                            vous avons envoyé.</p>
                        <p>Si vous n'avez pas reçu l'e-mail, cliquez ci-dessous pour en recevoir un nouveau.</p>

                        @if (session('status') == 'verification-link-sent')
                        <div class="alert alert-success" role="alert">
                            Un nouveau lien de vérification a été envoyé à votre adresse e-mail.
                        </div>
                        @endif

                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit" class="btn btn-info">Renvoyer l'e-mail de vérification</button>
                        </form>

                        <div class="mt-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link">Se déconnecter</button>
                            </form>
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