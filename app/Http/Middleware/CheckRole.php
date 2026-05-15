<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = auth()->user();
        
        if (!$user) {
            abort(403);
        }

        // Se o array de roles estiver vazio, permite acesso
        if (empty($roles)) {
            return $next($request);
        }

        // Verifica se o usuário tem uma das roles permitidas
        if (!$user->role || !in_array($user->role, $roles)) {
            abort(403);
        }

        return $next($request);
    }
}