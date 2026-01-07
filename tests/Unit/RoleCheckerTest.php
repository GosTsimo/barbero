<?php

namespace Tests\Unit;

use App\Models\User;
use App\Utils\RoleChecker;
use Tests\TestCase;

class RoleCheckerTest extends TestCase
{
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Créer un utilisateur test avec rôle client
        $this->user = User::factory()->create([
            'primary_role' => 'client',
            'active_roles' => json_encode(['client']),
        ]);
    }

    /**
     * Test: hasRole vérifie primary_role
     */
    public function test_hasRole_checks_primary_role()
    {
        $this->assertTrue(
            RoleChecker::hasRole($this->user, 'client'),
            'hasRole should find primary_role'
        );

        $this->assertFalse(
            RoleChecker::hasRole($this->user, 'admin'),
            'hasRole should not find non-existent role'
        );
    }

    /**
     * Test: hasRole vérifie active_roles
     */
    public function test_hasRole_checks_active_roles()
    {
        // Ajouter le rôle admin à active_roles
        RoleChecker::addRole($this->user, 'admin');

        $this->assertTrue(
            RoleChecker::hasRole($this->user, 'admin'),
            'hasRole should find role in active_roles'
        );
    }

    /**
     * Test: hasAnyRole avec OR logic
     */
    public function test_hasAnyRole_with_or_logic()
    {
        RoleChecker::addRole($this->user, 'admin');

        $this->assertTrue(
            RoleChecker::hasAnyRole($this->user, ['admin', 'barber']),
            'hasAnyRole should return true if user has ANY role'
        );

        $this->assertFalse(
            RoleChecker::hasAnyRole($this->user, ['barber', 'salon_owner']),
            'hasAnyRole should return false if user has NONE of roles'
        );
    }

    /**
     * Test: hasAllRoles avec AND logic
     */
    public function test_hasAllRoles_with_and_logic()
    {
        RoleChecker::addRole($this->user, 'admin');
        RoleChecker::addRole($this->user, 'barber');

        $this->assertTrue(
            RoleChecker::hasAllRoles($this->user, ['admin', 'barber']),
            'hasAllRoles should return true if user has ALL roles'
        );

        $this->assertFalse(
            RoleChecker::hasAllRoles($this->user, ['admin', 'barber', 'salon_owner']),
            'hasAllRoles should return false if user missing any role'
        );
    }

    /**
     * Test: addRole ajoute un rôle supplémentaire
     */
    public function test_addRole_adds_role()
    {
        RoleChecker::addRole($this->user, 'admin');
        $roles = RoleChecker::getActiveRoles($this->user);

        $this->assertContains('admin', $roles);
        $this->assertContains('client', $roles);
        $this->assertCount(2, $roles);
    }

    /**
     * Test: removeRole retire un rôle (sauf primary_role)
     */
    public function test_removeRole_removes_role()
    {
        RoleChecker::addRole($this->user, 'admin');
        RoleChecker::removeRole($this->user, 'admin');
        $roles = RoleChecker::getActiveRoles($this->user);

        $this->assertNotContains('admin', $roles);
        $this->assertContains('client', $roles);
    }

    /**
     * Test: removeRole ne peut pas retirer primary_role
     */
    public function test_removeRole_cannot_remove_primary_role()
    {
        RoleChecker::removeRole($this->user, 'client');
        $roles = RoleChecker::getActiveRoles($this->user);

        $this->assertContains('client', $roles, 'primary_role should not be removed');
    }

    /**
     * Test: getActiveRoles retourne les rôles sous forme d'array
     */
    public function test_getActiveRoles_returns_array()
    {
        RoleChecker::addRole($this->user, 'admin');
        RoleChecker::addRole($this->user, 'barber');

        $roles = RoleChecker::getActiveRoles($this->user);

        $this->assertIsArray($roles);
        $this->assertContains('client', $roles);
        $this->assertContains('admin', $roles);
        $this->assertContains('barber', $roles);
    }

    /**
     * Test: Gère active_roles comme JSON string
     */
    public function test_handles_active_roles_as_json_string()
    {
        $this->user->update([
            'active_roles' => '["client", "admin"]',
        ]);

        $this->assertTrue(
            RoleChecker::hasRole($this->user, 'admin'),
            'Should handle JSON string format'
        );
    }

    /**
     * Test: Gère active_roles comme array
     */
    public function test_handles_active_roles_as_array()
    {
        $this->user->update([
            'active_roles' => ['client', 'admin'],
        ]);

        $this->assertTrue(
            RoleChecker::hasRole($this->user, 'admin'),
            'Should handle array format'
        );
    }

    /**
     * Test: Cas multi-rôles réaliste
     */
    public function test_realistic_multi_role_scenario()
    {
        // Progression: Client -> Barber -> Salon Owner -> Admin
        $this->assertTrue(RoleChecker::hasRole($this->user, 'client'));

        RoleChecker::addRole($this->user, 'barber');
        $this->assertTrue(RoleChecker::hasRole($this->user, 'barber'));
        $this->assertTrue(RoleChecker::hasRole($this->user, 'client')); // Still client

        RoleChecker::addRole($this->user, 'salon_owner');
        $this->assertTrue(RoleChecker::hasRole($this->user, 'salon_owner'));

        RoleChecker::addRole($this->user, 'admin');
        $this->assertTrue(RoleChecker::hasRole($this->user, 'admin'));

        // Vérifier que tous les rôles sont présents
        $roles = RoleChecker::getActiveRoles($this->user);
        $this->assertEquals(4, count($roles));
        $this->assertTrue(
            RoleChecker::hasAllRoles($this->user, ['client', 'barber', 'salon_owner', 'admin']),
            'User should have all 4 roles'
        );
    }

    /**
     * Test: Peut retirer un rôle supplémentaire sans affecter primary_role
     */
    public function test_remove_secondary_role_keeps_primary()
    {
        RoleChecker::addRole($this->user, 'admin');
        $this->assertEquals('client', $this->user->primary_role);
        $this->assertTrue(RoleChecker::hasRole($this->user, 'admin'));

        RoleChecker::removeRole($this->user, 'admin');
        $this->assertEquals('client', $this->user->primary_role);
        $this->assertFalse(RoleChecker::hasRole($this->user, 'admin'));
        $this->assertTrue(RoleChecker::hasRole($this->user, 'client'));
    }
}
