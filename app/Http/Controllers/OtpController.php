<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\User_otps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SendOTPNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class OtpController extends Controller
{
    /**
     * Affiche le formulaire de demande d'OTP.
     */
    public function requestOtpForm()
    {
        return view('auth.otp-request');
    }

    /**
     * Envoie un OTP à l'utilisateur après vérification de son email.
     */
    public function sendOtp(Request $request)
    {
        // Valide que l'email est requis, bien formé et existe dans la base
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Limite anti-spam : max 3 OTP demandés par IP
        if (RateLimiter::tooManyAttempts('otp-request|' . $request->ip(), 3)) {
            return back()->withErrors(['email' => 'Trop de tentatives. Réessaie plus tard.']);
        }

        // Incrémente le compteur pour cette IP
        // tooManyAttempts(...) : vérifie si la limite est atteinte.
        // hit(...) : incrémente le compteur pour la clé donnée.
        RateLimiter::hit('otp-request|' . $request->ip());

        // Récupère l'utilisateur à partir de l'email
        $user = User::where('email', $request->email)->first();

        // Vérifie s’il existe déjà un OTP non expiré
        $existingOtp = User_otps::where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->first();

        if ($existingOtp) {
            return back()->with('status', 'Un code vous a déjà été envoyé. Vérifiez votre e-mail.');
        }

        // Génère un code OTP aléatoire à 6 chiffres
        // mais tu pourrais utiliser Str::random(6) si tu veux des lettres + chiffres (alphanumérique).
        $otp = random_int(100000, 999999);

        // Génère un token UUID unique qui servira d'identifiant temporaire
        $token = Str::uuid();

        // Supprime les anciens OTP de ce user
        User_otps::where('user_id', $user->id)->delete();

        // Crée et stocke l'OTP (hashé) + le token + expiration
        $otpEntry = User_otps::create([
            'user_id' => $user->id,
            'otp_code' => Hash::make($otp),
            'token' => $token,
            'expires_at' => now()->addMinutes(5),
        ]);

        // Envoie le code OTP à l'utilisateur par e-mail
        $user->notify(new SendOTPNotification($otp));

        // Redirige vers le formulaire de vérification avec le token dans l'URL
        return redirect()->route('otp.verify.form', ['token' => $token])
            ->with('status', 'Un code a été envoyé à votre adresse email.');
    }

    /**
     * Affiche le formulaire de saisie de l’OTP avec le token fourni.
     */
    public function verifyForm(string $token)
    {
        return view('auth.otp-verify', ['token' => $token]);
    }

    /**
     * Vérifie le code OTP saisi par l'utilisateur, lié au token.
     */
    public function verifyOtp(Request $request, string $token)
    {
        // Utilise le token comme clé pour limiter les tentatives de validation (anti-brute-force)
        $rateLimiterKey = 'otp-verify|' . $token;

        if (RateLimiter::tooManyAttempts($rateLimiterKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimiterKey);
            return back()->withErrors([
                'otp' => "Trop de tentatives. Réessayez dans $seconds seconde(s)."
            ]);
        }

        // Incrémente le compteur de tentatives pour ce token
        RateLimiter::hit($rateLimiterKey);

        // Valide que le champ OTP est requis et numérique
        $request->validate([
            'otp' => 'required|digits:6', // chiffre seulement, exactement 6
            // 'otp' => 'required|numeric',
            // 'otp' => 'required|alpha_num|size:6',
        ]);

        // Récupère l'entrée OTP correspondant au token
        $userOtp = User_otps::where('token', $token)->first();

        // Vérifie que le token est valide et que l'OTP n'est pas expiré
        if (!$userOtp || $userOtp->expires_at < now()) {
            return back()->withErrors(['otp' => 'Le code est invalide ou expiré.']);
        }

        // Vérifie que le code saisi correspond au code stocké (hashé)
        if (!Hash::check($request->otp, $userOtp->otp_code)) {
            return back()->withErrors(['otp' => 'Le code est invalide.']);
        }

        // Récupère l'utilisateur lié à l'OTP
        $user = $userOtp->user;

        // Supprime l'OTP de la base (utilisable une seule fois)
        $userOtp->delete();

        // Réinitialise les tentatives pour ce token
        RateLimiter::clear($rateLimiterKey);

        // Connecte l'utilisateur à Laravel (Auth)
        Auth::login($user);

        // Redirige vers le dashboard ou page protégée
        return redirect()->route('dashboard');
    }
}