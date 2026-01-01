<?php

namespace App\Services;

use App\Models\User;
use App\Models\Client;
use App\Models\Barber;
use App\Models\SalonOwner;
use App\Models\Salon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Créer un nouvel utilisateur avec profil selon le rôle
     */
    public function registerUser($data)
    {
        // Déterminer le rôle principal (par défaut: client)
        $primaryRole = $data['role'] ?? 'client';
        
        // Valider le rôle
        $validRoles = ['client', 'barber', 'salon_owner'];
        if (!in_array($primaryRole, $validRoles)) {
            throw new \Exception('Rôle invalide. Les rôles autorisés sont: client, barber, salon_owner');
        }

        // Créer l'utilisateur
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'] ?? null,
            'password_hash' => Hash::make($data['password']),
            'primary_role' => $primaryRole,
            'active_roles' => json_encode([$primaryRole]),
            'is_active' => true,
            'language' => $data['language'] ?? 'FR',
        ]);

        // Créer le profil associé selon le rôle
        if ($primaryRole === 'client') {
            $this->createClientProfile($user, $data);
        } elseif ($primaryRole === 'barber') {
            if (!isset($data['id_salon'])) {
                $user->delete();
                throw new \Exception('Un salon est requis pour enregistrer un barbier');
            }
            $this->createBarberProfile($user, $data);
        } elseif ($primaryRole === 'salon_owner') {
            $this->createSalonOwnerProfile($user, $data);
        }

        return $user;
    }

    /**
     * Obtenir le profil du client (évite requête supplémentaire)
     */
    public function getClientProfile(User $user)
    {
        if ($user->primary_role === 'client') {
            return Client::where('id_user', $user->id_user)->first();
        }
        return null;
    }

    /**
     * Obtenir le profil du barbier (évite requête supplémentaire)
     */
    public function getBarberProfile(User $user)
    {
        if ($user->primary_role === 'barber') {
            return Barber::where('id_user', $user->id_user)->first();
        }
        return null;
    }

    /**
     * Obtenir le profil du propriétaire (évite requête supplémentaire)
     */
    public function getSalonOwnerProfile(User $user)
    {
        if ($user->primary_role === 'salon_owner') {
            return SalonOwner::where('id_user', $user->id_user)->first();
        }
        return null;
    }

    /**
     * Créer le profil client
     */
    private function createClientProfile($user, $data = [])
    {
        Client::create([
            'id_user' => $user->id_user,
            'referral_code' => $this->generateReferralCode(),
            'hair_type' => $data['hair_type'] ?? null,
            'beard_type' => $data['beard_type'] ?? null,
            'preferences' => isset($data['preferences']) ? json_encode($data['preferences']) : null,
        ]);
    }

    /**
     * Créer le profil barbier
     */
    public function createBarberProfile($user, $data)
    {
        return Barber::create([
            'id_user' => $user->id_user,
            'id_salon' => $data['id_salon'],
            'years_of_experience' => $data['years_of_experience'] ?? 0,
            'specialization' => $data['specialization'] ?? null,
            'status' => 'active',
        ]);
    }

    /**
     * Créer le profil propriétaire de salon
     */
    public function createSalonOwnerProfile($user, $data)
    {
        $owner = SalonOwner::create([
            'id_user' => $user->id_user,
            'business_name' => $data['business_name'] ?? $user->name,
            'verified' => false,
        ]);

        // Créer le salon associé
        if (isset($data['salon_name'])) {
            Salon::create([
                'id_owner' => $owner->id_owner,
                'name' => $data['salon_name'],
                'address' => $data['address'] ?? '',
                'city' => $data['city'] ?? '',
                'phone' => $data['phone'] ?? '',
                'email' => $user->email,
                'currency' => $data['currency'] ?? 'EUR',
                'status' => 'PENDING',
            ]);
        }

        return $owner;
    }

    /**
     * Générer un code de parrainage unique
     */
    private function generateReferralCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (Client::where('referral_code', $code)->exists());
        
        return $code;
    }

    /**
     * Authenticator l'utilisateur par email ou téléphone
     */
    public function authenticateUser($emailOrPhone, $password)
    {
        $user = User::where('email', $emailOrPhone)
                    ->orWhere('phone_number', $emailOrPhone)
                    ->first();

        if ($user && Hash::check($password, $user->password_hash)) {
            return $user;
        }

        return null;
    }
}
