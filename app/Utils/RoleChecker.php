<?php

namespace App\Utils;

use App\Models\User;

class RoleChecker
{
    /**
     * Vérifier si un utilisateur a un rôle spécifique
     * Vérifie AUSSI les active_roles (JSON array)
     */
    public static function hasRole(User $user, string $role): bool
    {
        // 1. Vérifier le rôle primaire
        if ($user->primary_role === $role) {
            return true;
        }

        // 2. Vérifier les rôles actifs
        $activeRoles = self::getActiveRoles($user);
        
        return in_array($role, $activeRoles);
    }

    /**
     * Vérifier si l'utilisateur a AU MOINS UN des rôles fournis
     */
    public static function hasAnyRole(User $user, array $roles): bool
    {
        foreach ($roles as $role) {
            if (self::hasRole($user, $role)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifier si l'utilisateur a TOUS les rôles fournis
     */
    public static function hasAllRoles(User $user, array $roles): bool
    {
        foreach ($roles as $role) {
            if (!self::hasRole($user, $role)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Récupérer les rôles actifs de l'utilisateur
     * Gère les cas: array, JSON string, null
     */
    public static function getActiveRoles(User $user): array
    {
        if ($user->active_roles === null) {
            return [$user->primary_role];
        }

        // Si c'est déjà un array (après casting JSON)
        if (is_array($user->active_roles)) {
            return $user->active_roles;
        }

        // Si c'est une string JSON
        if (is_string($user->active_roles)) {
            try {
                $decoded = json_decode($user->active_roles, true);
                return is_array($decoded) ? $decoded : [$user->primary_role];
            } catch (\Exception $e) {
                return [$user->primary_role];
            }
        }

        return [$user->primary_role];
    }

    /**
     * Ajouter un rôle à active_roles
     */
    public static function addRole(User $user, string $role): void
    {
        $activeRoles = self::getActiveRoles($user);

        if (!in_array($role, $activeRoles)) {
            $activeRoles[] = $role;
            $user->update(['active_roles' => json_encode($activeRoles)]);
        }
    }

    /**
     * Retirer un rôle de active_roles
     */
    public static function removeRole(User $user, string $role): void
    {
        // Ne pas retirer le primary_role
        if ($user->primary_role === $role) {
            return;
        }

        $activeRoles = self::getActiveRoles($user);
        $activeRoles = array_filter($activeRoles, fn($r) => $r !== $role);

        $user->update(['active_roles' => json_encode(array_values($activeRoles))]);
    }
}
