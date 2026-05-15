<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TwoFactorController extends Controller
{
    public function show()
    {
        return view('auth.two-factor');
    }

    public function verify(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate(['code' => 'required|string|size:6']);

        $user = auth()->user();

        if ($user->two_factor_code !== $request->code || now()->gt($user->two_factor_expires_at)) {
            return back()->withErrors(['code' => 'Código inválido ou expirado.']);
        }

        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;

        // Lembrar dispositivo por 30 dias
        $token = bin2hex(random_bytes(32));
        $user->trusted_token = $token;
        $user->save();

        session(['2fa_passed' => true]);

        return redirect()->intended(route('dashboard'))->withCookie(cookie('trusted_device', $token, 43200, '/', null, true, true));
    }
}