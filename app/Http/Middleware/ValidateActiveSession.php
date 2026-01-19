<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserSession;
use Illuminate\Support\Facades\Auth;

class ValidateActiveSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Récupérer l'utilisateur authentifié
        $user = Auth::user();

        // Si l'utilisateur n'est pas authentifié, laisser passer (Auth middleware le gérera)
        if (!$user) {
            return $next($request);
        }

        // Récupérer le token du header Authorization
        $token = $request->bearerToken();

        // Si pas de token, laisser passer (Auth middleware le gérera)
        if (!$token) {
            return $next($request);
        }

        // Hasher le token
        $tokenHash = hash('sha256', $token);

        // Vérifier que la session existe et est active
        $session = UserSession::where('id_user', $user->id_user)
            ->where('token_hash', $tokenHash)
            ->first();

        // Si la session n'existe pas ou n'est pas active
        if (!$session || !$session->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Session invalide ou expirée',
                'error_code' => 'INVALID_SESSION',
            ], 401);
        }

        // Mettre à jour la dernière activité
        $session->update(['last_activity' => now()]);

        return $next($request);
    }
}
