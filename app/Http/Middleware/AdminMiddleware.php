<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Utils\RoleChecker;

class AdminMiddleware
{
    /**
     * Vérifier que l'utilisateur est administrateur
     * Vérifie primary_role ET active_roles
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Vérifier que l'utilisateur est authentifié
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentification requise',
                'error_code' => 'UNAUTHENTICATED',
            ], 401);
        }

        // Utiliser RoleChecker pour vérifier si utilisateur a le rôle admin
        // (vérifie primary_role et active_roles)
        if (!RoleChecker::hasRole($user, 'admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé. Seuls les administrateurs peuvent accéder à cette ressource',
                'error_code' => 'ADMIN_ONLY',
            ], 403);
        }

        return $next($request);
    }
}
