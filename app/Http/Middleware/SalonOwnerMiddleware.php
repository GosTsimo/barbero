<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Utils\RoleChecker;

class SalonOwnerMiddleware
{
    /**
     * Vérifier que l'utilisateur est propriétaire de salon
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

        if (!RoleChecker::hasRole($user, 'salon_owner')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé. Seuls les propriétaires de salons peuvent accéder à cette ressource',
                'error_code' => 'SALON_OWNER_ONLY',
            ], 403);
        }

        return $next($request);
    }
}
