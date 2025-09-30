use Illuminate\Support\Facades\RateLimiter; // Assure-toi que c’est bien en haut du fichier

public function verifyOtp(Request $request)
{
// 🔐 Limitation des tentatives
$userId = session('otp_user_id') ?? $request->ip();

if (RateLimiter::tooManyAttempts('otp-verify|' . $userId, 5)) {
return back()->withErrors(['otp' => 'Trop de tentatives. Réessayez dans quelques instants.']);
}

RateLimiter::hit('otp-verify|' . $userId);

// ✅ Validation du champ
$request->validate([
'otp' => 'required|numeric',
]);

// 🎯 Suite de ton code
$userId = session('otp_user_id');

if (!$userId) {
return redirect()->route('otp.request.form')
->withErrors(['otp' => 'Session expirée. Veuillez demander un nouveau code.']);
}

$user = User::find($userId);

if (!$user) {
return back()->withErrors(['otp' => 'Utilisateur non trouvé.']);
}

$userOtp = User_otps::where('user_id', $user->id)
->latest('created_at')
->first();

if (!$userOtp || $userOtp->expires_at < now()) { return back()->withErrors(['otp' => 'Le code est invalide ou
    expiré.']);
    }

    if (!Hash::check($request->otp, $userOtp->otp_code)) {
    return back()->withErrors(['otp' => 'Le code est invalide.']);
    }

    // ✅ Code correct : nettoyage des tentatives
    RateLimiter::clear('otp-verify|' . $userId);

    $userOtp->delete();

    session()->forget('otp_user_id');
    Auth::login($user);

    return redirect()->route('dashboard');
    }