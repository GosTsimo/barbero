<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class UserController extends Controller
{
    /**
     * Get current authenticated user profile
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $this->formatUserData($user),
            ],
        ]);
    }

    /**
     * Get specific user profile by ID
     */
    public function show($id): JsonResponse
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé',
                'error_code' => 'USER_NOT_FOUND',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $this->formatUserData($user),
            ],
        ]);
    }

    /**
     * Get all users with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = User::query();

        // Filtres
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%");
        }

        if ($request->has('role')) {
            $role = strtoupper($request->input('role'));
            $query->where('primary_role', $role)
                ->orWhereJsonContains('active_roles', $role);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', (bool) $request->input('is_active'));
        }

        // Tri
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->input('per_page', 15);
        $users = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Utilisateurs récupérés',
            'data' => [
                'users' => $users->items(),
                'pagination' => [
                    'total' => $users->total(),
                    'per_page' => $users->perPage(),
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'from' => $users->firstItem(),
                    'to' => $users->lastItem(),
                ],
            ],
        ]);
    }

    /**
     * Update user profile
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();

        $user->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profil mis à jour avec succès',
            'data' => [
                'user' => $this->formatUserData($user->refresh()),
            ],
        ]);
    }

    /**
     * Get user with roles and salons
     */
    public function getWithRoles(Request $request): JsonResponse
    {
        $user = $request->user();

        $roles = [];
        if (!empty($user->active_roles)) {
            $activeRoles = is_array($user->active_roles) 
                ? $user->active_roles 
                : json_decode($user->active_roles, true);
            
            foreach ((array)$activeRoles as $role) {
                $roles[] = [
                    'id' => $this->getRoleId($role),
                    'name' => strtolower($role),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $this->formatUserData($user, true),
                'roles' => $roles,
            ],
        ]);
    }

    /**
     * Get user salons (if salon owner)
     */
    public function getSalons(Request $request): JsonResponse
    {
        $user = $request->user();

        // Vérifier si l'utilisateur est propriétaire de salon
        if (!$user->salon_owner) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur n\'est pas propriétaire de salon',
                'error_code' => 'NOT_SALON_OWNER',
            ], 403);
        }

        $salons = $user->salon_owner->salons()
            ->select('id_salon as id', 'name', 'status', 'is_active', 'created_at')
            ->get()
            ->map(function ($salon) {
                return [
                    'id' => $salon->id,
                    'name' => $salon->name,
                    'status' => $salon->status,
                    'is_active' => (bool) $salon->is_active,
                    'created_at' => $salon->created_at->toIso8601String(),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Salons récupérés',
            'data' => [
                'salons' => $salons,
                'total' => $salons->count(),
            ],
        ]);
    }

    /**
     * Get user staff/barbers
     */
    public function getStaff(Request $request): JsonResponse
    {
        $user = $request->user();

        // Vérifier si l'utilisateur a des salons
        if (!$user->salon_owner) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur n\'a pas de salons',
                'error_code' => 'NO_SALONS',
            ], 403);
        }

        $staff = $user->salon_owner->salons()
            ->with('barbers:id_barber,id_user,id_salon,status')
            ->get()
            ->flatMap(function ($salon) {
                return $salon->barbers->map(function ($barber) use ($salon) {
                    return [
                        'id' => $barber->id_barber,
                        'user_id' => $barber->id_user,
                        'name' => $barber->user->name ?? 'Unknown',
                        'email' => $barber->user->email ?? 'Unknown',
                        'role' => 'Coiffeur',
                        'avatar' => $barber->user->avatar_url ?? null,
                        'salon_id' => $barber->id_salon,
                        'salon_name' => $salon->name,
                        'status' => $barber->status ?? 'ACTIVE',
                        'is_active' => $barber->status === 'ACTIVE' || $barber->status === 'active',
                        'user' => [
                            'id' => $barber->id_user,
                            'name' => $barber->user->name ?? 'Unknown',
                            'email' => $barber->user->email ?? 'Unknown',
                            'phone' => $barber->user->phone_number ?? null,
                            'avatar' => $barber->user->avatar_url ?? null,
                        ],
                    ];
                });
            });

        return response()->json([
            'success' => true,
            'message' => 'Équipe récupérée',
            'data' => [
                'staff' => $staff,
                'total' => $staff->count(),
            ],
        ]);
    }

    /**
     * Get user loyalty points
     */
    public function getLoyaltyPoints(Request $request): JsonResponse
    {
        $user = $request->user()->load('client.loyalty_points');

        // Vérifier si l'utilisateur est client
        if (!$user->client) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur n\'est pas client',
                'error_code' => 'NOT_CLIENT',
            ], 403);
        }

        // Calculer la somme des points de fidélité actifs
        $loyaltyPoints = (int) ($user->client->loyalty_points
            ->where('status', 'active')
            ->sum('points') ?? 0);

        return response()->json([
            'success' => true,
            'data' => [
                'user_id' => $user->id_user,
                'loyalty_points' => $loyaltyPoints,
                'tier' => $this->calculateTier($loyaltyPoints),
            ],
        ]);
    }

    /**
     * Toggle user active status (admin only)
     */
    public function toggleActive($id): JsonResponse
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé',
                'error_code' => 'USER_NOT_FOUND',
            ], 404);
        }

        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Statut utilisateur modifié',
            'data' => [
                'user_id' => $user->id_user,
                'is_active' => $user->is_active,
            ],
        ]);
    }

    /**
     * Format user data with all relationships
     */
    private function formatUserData(User $user, $withExtended = false): array
    {
        // Charger la relation barber si nécessaire
        if (!$user->relationLoaded('barber')) {
            $user->load('barber:id_barber,id_user,id_salon,status');
        }

        $data = [
            'id' => $user->id_user,
            'first_name' => $this->extractFirstName($user->name),
            'last_name' => $this->extractLastName($user->name),
            'email' => $user->email,
            'phone' => $user->phone_number,
            'avatar' => $user->profile_picture_url,
            'primary_role' => strtolower($user->primary_role),
            'is_active' => (bool) $user->is_active,
            'language' => $user->language,
            'created_at' => $user->created_at->toIso8601String(),
            'updated_at' => $user->updated_at->toIso8601String(),
            'last_login' => $user->last_login?->toIso8601String(),
        ];

        // Ajouter id_barber si l'utilisateur a le rôle barber
        if ($user->barber) {
            $data['id_barber'] = $user->barber->id_barber;
            $data['barber'] = [
                'id' => $user->barber->id_barber,
                'salon_id' => $user->barber->id_salon,
                'status' => $user->barber->status,
            ];
        }

        if ($withExtended) {
            // Ajouter les informations étendues
            $activeRoles = [];
            if (!empty($user->active_roles)) {
                $roles = is_array($user->active_roles) 
                    ? $user->active_roles 
                    : json_decode($user->active_roles, true);
                
                foreach ((array)$roles as $role) {
                    $activeRoles[] = [
                        'id' => $this->getRoleId($role),
                        'name' => strtolower($role),
                    ];
                }
            }

            $data['roles'] = $activeRoles;

            // Ajouter les salons si propriétaire
            if ($user->salon_owner) {
                $data['salons'] = $user->salon_owner->salons()
                    ->select('id_salon as id', 'name', 'status', 'is_active')
                    ->get()
                    ->map(fn($salon) => [
                        'id' => $salon->id,
                        'name' => $salon->name,
                        'status' => $salon->status,
                        'is_active' => (bool) $salon->is_active,
                    ])
                    ->toArray();
            }

            // Ajouter le staff si propriétaire
            if ($user->salon_owner) {
                $staff = [];
                foreach ($user->salon_owner->salons as $salon) {
                    foreach ($salon->barbers as $barber) {
                        $staff[] = [
                            'id' => $barber->id_barber,
                            'user_id' => $barber->id_user,
                            'salon_id' => $barber->id_salon,
                            'is_active' => (bool) $barber->is_active,
                        ];
                    }
                }
                $data['staff'] = $staff;
            }

            // Ajouter les points de loyauté si client
            if ($user->client) {
                $data['loyalty_points'] = $user->client->loyalty_points ?? 0;
            }
        }

        return $data;
    }

    /**
     * Extract first name from full name
     */
    private function extractFirstName($fullName): string
    {
        $parts = explode(' ', trim($fullName));
        return $parts[0] ?? '';
    }

    /**
     * Extract last name from full name
     */
    private function extractLastName($fullName): string
    {
        $parts = explode(' ', trim($fullName));
        return count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';
    }

    /**
     * Get role ID by role name
     */
    private function getRoleId($roleName): int
    {
        $roleMap = [
            'CLIENT' => 1,
            'BARBER' => 2,
            'SALON_OWNER' => 3,
            'ADMIN' => 4,
        ];

        return $roleMap[strtoupper($roleName)] ?? 0;
    }

    /**
     * Calculate loyalty tier based on points
     */
    private function calculateTier($points): string
    {
        if ($points >= 1000) return 'Gold';
        if ($points >= 500) return 'Silver';
        if ($points >= 100) return 'Bronze';
        return 'Standard';
    }

    /**
     * Delete user account (soft delete)
     */
    public function deleteAccount(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $userId = $user->id_user;

            // Soft delete: mark user as deleted
            $user->update(['is_deleted' => true]);

            // Revoke all API tokens
            $user->tokens()->delete();

            // Log the deletion
            \App\Models\ActivityLog::create([
                'log_name' => 'user',
                'action' => 'account_deletion',
                'description' => 'Suppression du compte utilisateur',
                'causer_type' => 'App\Models\User',
                'causer_id' => $userId,
                'subject_type' => 'App\Models\User',
                'subject_id' => $userId,
                'ip_address' => $request->ip(),
                'status' => 'success',
            ]);

            // Log to system logs
            \App\Models\SystemLog::create([
                'id_user' => $userId,
                'action_type' => 'user_deleted',
                'table_name' => 'users',
                'record_id' => $userId,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Compte supprimé avec succès',
                'data' => [
                    'user_id' => $userId,
                    'deleted_at' => now()->toIso8601String(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du compte',
                'error_code' => 'ACCOUNT_DELETION_ERROR',
            ], 500);
        }
    }
}

