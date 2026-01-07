<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Utils\RoleChecker;

class ClientMiddleware
{
    /**
     * Vérifier que l'utilisateur est client
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentification requise',
                'error_code' => 'UNAUTHENTICATED',
            ], 401);
        }

        if (!RoleChecker::hasRole($user, 'client')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé. Seuls les clients peuvent accéder à cette ressource',
                'error_code' => 'CLIENT_ONLY',
            ], 403);
        }

        return $next($request);
    }
}
