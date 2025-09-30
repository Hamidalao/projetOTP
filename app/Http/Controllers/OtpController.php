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
        // Validation de l'email (doit exister dans la table `users`)
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Limite le nombre de tentatives d'envoi d'OTP (anti-spam)
        if (RateLimiter::tooManyAttempts('otp-request|' . $request->ip(), 3)) {
            return back()->withErrors(['email' => 'Trop de tentatives. Réessaie plus tard.']);
        }
        // Enregistre une tentative d'envoi d'OTP pour cette IP (incrémente le compteur)
        // tooManyAttempts(...) : vérifie si la limite est atteinte.
        // hit(...) : incrémente le compteur pour la clé donnée.
        RateLimiter::hit('otp-request|' . $request->ip());

        // Récupère l'utilisateur correspondant à l'email
        $user = User::where('email', $request->email)->first();

        // Vérifie si un OTP encore valide a déjà été généré
        $existingOtp = User_otps::where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->first();

        if ($existingOtp) {
            // Si un OTP valide existe, on n'en renvoie pas un nouveau
            return back()->with('status', 'Un code vous a déjà été envoyé. Vérifiez votre e-mail.');
        }

        // Génération sécurisée d'un OTP aléatoire à 6 chiffres
        // mais tu pourrais utiliser Str::random(6) si tu veux des lettres + chiffres (alphanumérique).
        $otp = random_int(100000, 999999);

        // Suppression des OTPs précédents pour éviter les conflits
        User_otps::where('user_id', $user->id)->delete();

        // Sauvegarde du nouvel OTP hashé et temporaire (5 minutes)
        User_otps::create([
            'user_id' => $user->id,
            'otp_code' => Hash::make($otp),
            'expires_at' => now()->addMinutes(5),
        ]);

        // Stocke temporairement l'utilisateur en session
        session(['otp_user_id' => $user->id]);

        // Envoie l'OTP par e-mail via une Notification
        $user->notify(new SendOTPNotification($otp));

        return redirect()->route('otp.verify.form')
            ->with('status', 'Un code a été envoyé à votre adresse email.');
    }

    /**
     * Affiche le formulaire de saisie de l’OTP.
     */
    public function verifyForm()
    {
        return view('auth.otp-verify');
    }

    /**
     * Vérifie le code OTP entré par l’utilisateur.
     */
    public function verifyOtp(Request $request)
    {
        // Récupération de l'utilisateur via la session ou fallback IP
        $userId = session('otp_user_id') ?? $request->ip();
        $rateLimiterKey = 'otp-verify|' . $userId;

        // Limite les tentatives de vérification (anti-brute-force)
        if (RateLimiter::tooManyAttempts($rateLimiterKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimiterKey);
            return back()->withErrors([
                'otp' => "Trop de tentatives. Veuillez réessayer dans $seconds seconde(s)."
            ]);
        }

        RateLimiter::hit($rateLimiterKey);

        // Validation du champ OTP
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        // Récupère l'utilisateur depuis la session
        $userId = session('otp_user_id');

        if (!$userId) {
            return redirect()->route('otp.request.form')
                ->withErrors(['otp' => 'Session expirée. Veuillez demander un nouveau code.']);
        }

        $user = User::find($userId);

        if (!$user) {
            return back()->withErrors(['otp' => 'Utilisateur non trouvé.']);
        }

        // Récupère le dernier OTP généré pour ce user
        $userOtp = User_otps::where('user_id', $user->id)
            ->latest('created_at')
            ->first();

        // Vérifie que le code existe et n'est pas expiré
        if (!$userOtp || $userOtp->expires_at < now()) {
            return back()->withErrors(['otp' => 'Le code est invalide ou expiré.']);
        }

        // Vérifie que le code saisi correspond au code hashé
        if (!Hash::check($request->otp, $userOtp->otp_code)) {
            return back()->withErrors(['otp' => 'Le code est invalide.']);
        }

        // Supprime le code OTP après validation (sécurité)
        $userOtp->delete();

        // Réinitialise le compteur d'échecs OTP
        RateLimiter::clear($rateLimiterKey);

        // Connecte l'utilisateur et supprime l'ID de la session
        session()->forget('otp_user_id');
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}