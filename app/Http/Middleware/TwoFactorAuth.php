<?php

namespace App\Http\Middleware;

use Closure;

class TwoFactorAuth
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return $next($request);
        }

        // Já passou na sessão atual?
        if (session('2fa_passed')) {
            return $next($request);
        }

        // Tem cookie de dispositivo confiável?
        if ($request->cookie('trusted_device') && $user->trusted_token === $request->cookie('trusted_device')) {
            session(['2fa_passed' => true]);
            return $next($request);
        }

        // Tem código pendente?
        if ($user->two_factor_code) {
            return redirect()->route('2fa.show');
        }

        return $next($request);
    }
}