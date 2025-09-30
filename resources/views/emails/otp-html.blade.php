<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Votre code OTP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS dans l'e-mail (version inline, simplifiée pour compatibilité e-mail) -->
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        padding: 20px;
    }

    .card {
        max-width: 600px;
        margin: auto;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: .5rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, .1);
        padding: 30px;
    }

    .btn {
        display: inline-block;
        padding: .75rem 1.25rem;
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
        background-color: #0d6efd;
        border-radius: .25rem;
        text-decoration: none;
        margin-top: 20px;
    }

    .code {
        font-size: 24px;
        font-weight: bold;
        color: #0d6efd;
        letter-spacing: 2px;
        margin: 20px 0;
    }

    .footer {
        margin-top: 30px;
        font-size: 13px;
        color: #6c757d;
        text-align: center;
    }
    </style>
</head>

<body>

    <div class="card">
        <h2 style="text-align:center;">Vérification par OTP</h2>

        <p>Bonjour {{ $user->name ?? $user->email ?? 'utilisateur' }},</p>


        <p>Voici votre code de vérification :</p>

        <div class="code">{{ $otp }}</div>

        <p>Ce code est valable pendant <strong>5 minutes</strong>.</p>

        <p>Si vous n’êtes pas à l’origine de cette demande, ignorez simplement cet e-mail.</p>

        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.
        </div>
    </div>

</body>

</html>