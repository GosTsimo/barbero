<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class RateLimiterServiceProvider extends ServiceProvider
{
    /**
     * Register rate limiters
     */
    public function boot(): void
    {
        // Rate limiter pour les endpoints de login (5 tentatives par 15 minutes)
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinutes(15, 5)
                ->by($request->email ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop de tentatives de connexion. Veuillez réessayer après 15 minutes.',
                        'error_code' => 'RATE_LIMIT_EXCEEDED',
                        'retry_after' => $headers['Retry-After'] ?? 900,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour l'enregistrement (3 comptes par 30 minutes par IP)
        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinutes(30, 10)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop d\'enregistrements depuis cette adresse IP. Veuillez réessayer plus tard.',
                        'error_code' => 'REGISTRATION_RATE_LIMITED',
                        'retry_after' => $headers['Retry-After'] ?? 1800,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour les demandes de réinitialisation de mot de passe
        // (3 demandes par 30 minutes par email)
        RateLimiter::for('password-reset-request', function (Request $request) {
            return Limit::perMinutes(30, 3)
                ->by($request->email ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop de demandes de réinitialisation. Veuillez réessayer après 30 minutes.',
                        'error_code' => 'PASSWORD_RESET_RATE_LIMITED',
                        'retry_after' => $headers['Retry-After'] ?? 1800,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour la vérification du code OTP
        // (5 tentatives par 15 minutes par email)
        RateLimiter::for('password-reset-verify', function (Request $request) {
            return Limit::perMinutes(15, 5)
                ->by($request->email ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop de tentatives de vérification. Veuillez réessayer après 15 minutes.',
                        'error_code' => 'PASSWORD_RESET_VERIFY_RATE_LIMITED',
                        'retry_after' => $headers['Retry-After'] ?? 900,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour l'ajout de rôles (5 tentatives par 60 minutes par utilisateur)
        RateLimiter::for('add-role', function (Request $request) {
            return Limit::perMinutes(60, 5)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Limite de requêtes dépassée. Veuillez réessayer plus tard.',
                        'error_code' => 'ROLE_ADDITION_RATE_LIMITED',
                        'retry_after' => $headers['Retry-After'] ?? 3600,
                    ], 429, $headers);
                });
        });

        // Rate limiter global pour les endpoints protégés (100 requêtes par minute)
        RateLimiter::for('protected', function (Request $request) {
            return Limit::perMinute(100)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop de requêtes. Veuillez ralentir.',
                        'error_code' => 'GLOBAL_RATE_LIMIT_EXCEEDED',
                        'retry_after' => $headers['Retry-After'] ?? 60,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour les API ressources (100 requêtes par minute)
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(100)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Limite de requêtes dépassée.',
                        'error_code' => 'API_RATE_LIMIT_EXCEEDED',
                        'retry_after' => $headers['Retry-After'] ?? 60,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour les endpoints publics (60 requêtes par minute par IP)
        RateLimiter::for('public', function (Request $request) {
            return Limit::perMinute(60)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop de requêtes. Veuillez réessayer plus tard.',
                        'error_code' => 'PUBLIC_RATE_LIMIT_EXCEEDED',
                        'retry_after' => $headers['Retry-After'] ?? 60,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour les inscriptions newsletter (5 par heure par IP)
        RateLimiter::for('subscription', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinutes(60, 5)
                ->by($request->ip())
                ->response(function (\Illuminate\Http\Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop de tentatives d\'inscription. Veuillez réessayer plus tard.',
                        'error_code' => 'SUBSCRIPTION_RATE_LIMITED',
                        'retry_after' => $headers['Retry-After'] ?? 3600,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour la création de réservations walk-in (60 par minute par utilisateur/IP)
        RateLimiter::for('walk-in-creation', function (Request $request) {
            return Limit::perMinute(60)
                ->by($request->user()?->id_user ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop de réservations walk-in créées. Veuillez réessayer plus tard.',
                        'error_code' => 'WALK_IN_CREATION_RATE_LIMITED',
                        'retry_after' => $headers['Retry-After'] ?? 60,
                    ], 429, $headers);
                });
        });

        // Rate limiter pour la fusion de compte invité (60 par minute par utilisateur/IP)
        RateLimiter::for('merge-guest', function (Request $request) {
            return Limit::perMinute(60)
                ->by($request->user()?->id_user ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Trop de tentatives de fusion de compte. Veuillez réessayer plus tard.',
                        'error_code' => 'MERGE_GUEST_RATE_LIMITED',
                        'retry_after' => $headers['Retry-After'] ?? 60,
                    ], 429, $headers);
                });
        });
    }
}
