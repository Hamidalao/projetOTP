<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;



Route::get('/', function () {
    return view('welcome'); 
});


// Dashboard après login/register
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::view('/profile', 'profile')->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// routes/web.php

Route::get('/otp/request', [OtpController::class, 'requestOtpForm'])->name('otp.request.form');
Route::post('/otp/request', [OtpController::class, 'sendOtp'])->name('otp.request');

Route::get('/otp/verify', [OtpController::class, 'verifyForm'])->name('otp.verify.form');
Route::post('/otp/verify', [OtpController::class, 'verifyOtp'])->name('otp.verify');


// Schema::create('user_otps', function (Blueprint $table) {
//     $table->id();
//     $table->foreignId('user_id')->constrained()->onDelete('cascade');
//     $table->string('otp_code');
//     $table->timestamp('expires_at');
//     $table->timestamps();
// });