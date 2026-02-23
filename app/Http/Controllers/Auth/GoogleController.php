<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
{
    $googleUser = Socialite::driver('google')->stateless()->user();

    if (!$googleUser) {
        return redirect('/login')->with('error', 'Google login gagal.');
    }

    $user = User::where('id_google', $googleUser->id)
        ->orWhere('email', $googleUser->email)
        ->first();

    if (!$user) {
        $user = User::create([
            'name' => $googleUser->name ?? 'User Google',
            'email' => $googleUser->email,
            'id_google' => $googleUser->id,
            'password' => bcrypt(\Illuminate\Support\Str::random(16)),
        ]);
    } else {
        $user->update([
            'id_google' => $googleUser->id
        ]);
    }

    // Generate OTP
    $otp = rand(100000, 999999);

    $user->update([
        'otp' => $otp
    ]);

    // Kirim OTP ke email
    \Mail::raw("Kode OTP login kamu: $otp", function ($message) use ($user) {
        $message->to($user->email)
                ->subject('Kode OTP Login');
    });

    session(['otp_user_id' => $user->id]);

    return redirect('/verifikasi-otp');
}
}