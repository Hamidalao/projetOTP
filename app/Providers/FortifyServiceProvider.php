<?php

namespace App\Providers;
  
use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use Illuminate\Support\Facades\Redirect;
use Laravel\Fortify\Events\Registered;
use Laravel\Fortify\Events\LoginResponse;
use Illuminate\Support\Facades\Auth;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * 
     */

    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
   public function boot(): void
{
    Fortify::createUsersUsing(CreateNewUser::class);
    Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
    Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
    Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

    Fortify::loginView(function () {
        return view('auth.login');
    });

    Fortify::registerView(function () {
        return view('auth.register');
    });

    Fortify::requestPasswordResetLinkView(function () {
        return view('auth.forgot-password');
    });

    Fortify::resetPasswordView(function (Request $request) {
        return view('auth.reset-password', ['request' => $request]);
    });

    Fortify::verifyEmailView(function () {
        return view('auth.verify-email');
    });

    Fortify::confirmPasswordView(function () {
        return view('auth.confirm-password');
    });

    RateLimiter::for('login', function (Request $request) {
        $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());
        return Limit::perMinute(5)->by($throttleKey);
    });

    RateLimiter::for('two-factor', function (Request $request) {
        return Limit::perMinute(5)->by($request->session()->get('login.id'));
    });

    //  ICI : Redirection après login et register
    $this->app->singleton(
        \Laravel\Fortify\Contracts\LoginResponse::class,
        function () {
            return new class implements \Laravel\Fortify\Contracts\LoginResponse {
                public function toResponse($request)
                {
                    return redirect()->route('dashboard');
                }
            };
        }
    );

    $this->app->singleton(
        \Laravel\Fortify\Contracts\RegisterResponse::class,
        function () {
            return new class implements \Laravel\Fortify\Contracts\RegisterResponse {
                public function toResponse($request)
                {
                    // return redirect()->route('dashboard');
                     return redirect()->route('otp.request.form') // redirection vers la page OTP
                       ->with('status', 'Inscription réussie ! Veuillez vérifier votre email pour recevoir un code OTP.');
                   /* return redirect()->route('login') // redirige vers la page de connexion
                    ->with('status', 'Inscription réussie ! Veuillez vous connecter avec vos identifiants.');*/


                }
            };
        }
    );

    RateLimiter::for('otp-verify', function (Request $request) {
    $userId = session('otp_user_id') ?? $request->ip(); // fallback sur IP si session vide
    return Limit::perMinute(5)->by('otp-verify|' . $userId);
    });



}


// Fortify::authenticateUsing(function (Request $request) {
//     // Personnalisation possible ici, mais pas nécessaire pour l'instant
// });


}