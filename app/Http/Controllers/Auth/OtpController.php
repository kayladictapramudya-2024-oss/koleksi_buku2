<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function index()
    {
        return view('auth.otp');
    }

    public function verify(Request $request)
{
    $userId = session('otp_user_id');

    if (!$userId) {
        return redirect('/login')->with('error', 'Session OTP hilang');
    }

    $user = User::find($userId);

    if (!$user) {
        return redirect('/login')->with('error', 'User tidak ditemukan');
    }

    // DEBUG
    if ($user->otp != $request->otp) {
        return back()->with('error', 'OTP salah. OTP DB: '.$user->otp);
    }

    Auth::login($user);

    $user->update([
        'otp' => null
    ]);

    session()->forget('otp_user_id');

    return redirect()->route('dashboard');
}
}