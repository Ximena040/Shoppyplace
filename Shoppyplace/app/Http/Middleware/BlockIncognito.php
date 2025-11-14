<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BlockIncognito
{
    public function handle(Request $request, Closure $next)
    {
        // Excepciones: permitir la ruta que recibe el POST de detección,
        // también permitir rutas públicas como css/js, rutas de login, etc.
        $except = [
            'incognito-check',
            'login', 'logout', 'css/*', 'js/*', 'api/*'
        ];

        foreach ($except as $pattern) {
            if ($request->is($pattern)) {
                return $next($request);
            }
        }

        if (session('is_incognito', false)) {
            // Puedes devolver una vista con mensaje o un error 403
            return response()->view('errors.incognito_blocked', [], 403);
        }

        return $next($request);
    }
}
