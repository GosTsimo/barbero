<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiUnauthenticated
{
    /**
     * Handle an incoming request.
     * Vérifie que l'utilisateur est authentifié, retourne 401 JSON si pas.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier manuellement si l'utilisateur est authentifié via Sanctum
        $user = auth('sanctum')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié. Veuillez fournir un token Bearer valide.',
            ], 401);
        }

        return $next($request);
    }
}
