<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = auth()->user();

        // Se já tem cookie de dispositivo confiável, pula 2FA
        if ($request->cookie('trusted_device') && $user->trusted_token === $request->cookie('trusted_device')) {
            session(['2fa_passed' => true]);
            return redirect()->intended(route('dashboard'));
        }

        // Senão, gera código 2FA
        $user->generateTwoFactorCode();

        Mail::raw("Seu código de verificação NetStock Pro: {$user->two_factor_code}", function ($message) use ($user) {
            $message->to($user->email)->subject('Código de Verificação - NetStock Pro');
        });

        return redirect()->route('2fa.show');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
