<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SendOTPNotification;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter; //  Ajout nécessaire


class OtpController extends Controller
{
    public function requestOtpForm()
    {
        return view('auth.otp-request'); // ou ton chemin exact
    }
    
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);


        if (RateLimiter::tooManyAttempts('otp-request|' . $request->ip(), 3)) {
        return back()->withErrors(['email' => 'Trop de tentatives. Réessaie plus tard.']);
        }
        RateLimiter::hit('otp-request|' . $request->ip());


        $user = User::where('email', $request->email)->first();

        // Générer un OTP
        $otp = rand(100000, 999999);
        $user->otp_code = Hash::make($otp);
        // Juste après avoir généré et hashé le code
        session(['otp_user_id' => $user->id]);
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        // Envoyer le mail
        Notification::route('mail', $user->email)->notify(new SendOTPNotification($otp));

        return redirect()->route('otp.verify.form')->with('status', 'Un code a été envoyé à votre adresse email.');
    }

    public function verifyForm()
    {
        return view('auth.otp-verify'); // ou ton chemin exact
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        // Vérifier le code OTP
        $userId = session('otp_user_id');

        if (!$userId) {
            return redirect()->route('otp.request.form')->withErrors(['otp' => 'Session expirée. Veuillez demander un nouveau code.']);
        }

        $user = User::find($userId);

        if (!$user || !$user->otp_code || !$user->otp_expires_at || $user->otp_expires_at < now()) {
            return back()->withErrors(['otp' => 'Le code est invalide ou expiré.']);
        }

        if (!Hash::check($request->otp, $user->otp_code)) {
            return back()->withErrors(['otp' => 'Le code est invalide.']);
        }


        if (!$user) {
            return back()->withErrors(['otp' => 'Le code est invalide ou expiré.']);
        }

        // Réinitialiser le code pour éviter réutilisation
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();
        
        session()->forget('otp_user_id');
        // Connecter l'utilisateur
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}