<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Modifications pour supporter les clients invités (walk-in guests):
     * - Rendre id_user nullable (pour les profils invités temporaires)
     * - Supprimer la contrainte UNIQUE sur id_user
     * - Ajouter champ is_guest pour identifier les profils invités
     * - Ajouter guest_phone pour les numéros de clients invités
     * - Ajouter guest_created_at pour tracer la création du profil invité
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // 1. Rendre id_user nullable
            $table->unsignedBigInteger('id_user')->nullable()->change();

            // 2. Supprimer la contrainte UNIQUE sur id_user
            // La contrainte s'appelle 'id_user_UNIQUE' (générée par Laravel)
            $table->dropUnique(['id_user']);

            // 3. Ajouter les nouveaux champs pour les guests
            $table->boolean('is_guest')->default(false)->after('id_user');
            $table->string('guest_phone', 20)->nullable()->after('is_guest');
            $table->timestamp('guest_created_at')->nullable()->after('guest_phone');

            // 4. Ajouter les index pour les recherches
            $table->index('is_guest');
            $table->index('guest_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // 1. Supprimer les index
            $table->dropIndex(['is_guest']);
            $table->dropIndex(['guest_phone']);

            // 2. Supprimer les nouveaux champs
            $table->dropColumn(['is_guest', 'guest_phone', 'guest_created_at']);

            // 3. Rendre id_user NOT NULL
            $table->unsignedBigInteger('id_user')->nullable(false)->change();

            // 4. Restaurer la contrainte UNIQUE
            $table->unique('id_user');
        });
    }
};
