<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SalonOwner;
use App\Models\Salon;
use App\Models\Barber;
use App\Models\Client;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Reservation;
use App\Models\ReservationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class ComprehensiveTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create service categories
        $categoryCoiffure = ServiceCategory::firstOrCreate(
            ['name' => 'Coiffure'],
            ['description' => 'Services de coiffure', 'display_order' => 1, 'is_active' => true]
        );

        $categoryBarbe = ServiceCategory::firstOrCreate(
            ['name' => 'Barbe'],
            ['description' => 'Services de soin de barbe', 'display_order' => 2, 'is_active' => true]
        );

        // =====================================================================
        // SALON 1 - Barbero Premium Paris (Owner: Ali)
        // =====================================================================

        // Create owner user
        $aliUser = User::firstOrCreate(
            ['email' => 'ali.owner@barbero.com'],
            [
                'name' => 'Ali Mohamed',
                'phone_number' => '+33612345001',
                'password_hash' => Hash::make('password123'),
                'primary_role' => 'salon_owner',
                'active_roles' => json_encode(['salon_owner']),
                'language' => 'FR',
                'is_active' => true,
            ]
        );

        // Create salon owner profile
        $salonOwner1 = SalonOwner::firstOrCreate(
            ['id_user' => $aliUser->id_user],
            [
                'id_user' => $aliUser->id_user,
                'business_name' => 'Barbero Premium SARL',
                'verified' => true,
                'verification_date' => Carbon::now(),
                'tax_id' => 'FR12345678901',
                'bank_account_info' => json_encode(['iban' => 'FR1234567890123456789012345']),
            ]
        );

        // Create salon
        $salon1 = Salon::firstOrCreate(
            ['email' => 'contact.salon1@barbero.com'],
            [
                'id_owner' => $salonOwner1->id_owner,
                'name' => 'Barbero Premium Paris',
                'description' => 'Salon haut de gamme au cœur de Paris avec 3 coiffeurs professionnels',
                'address' => '123 Avenue des Champs-Élysées',
                'city' => 'Paris',
                'postal_code' => '75008',
                'latitude' => 48.8699,
                'longitude' => 2.3077,
                'phone' => '+33123456001',
                'website' => 'https://barbero-paris.com',
                'currency' => 'EUR',
                'cancellation_window_hours' => 24,
                'is_active' => true,
                'status' => 'APPROVED',
                'rating' => 4.8,
                'total_reviews' => 25,
                'price_range' => 'premium',
                'capacity' => 8,
            ]
        );

        // Create salon availabilities (Monday-Saturday 09:00-19:00)
        foreach ([1, 2, 3, 4, 5, 6] as $dayOfWeek) {
            \App\Models\SalonAvailability::firstOrCreate(
                ['id_salon' => $salon1->id_salon, 'day_of_week' => $dayOfWeek],
                [
                    'id_salon' => $salon1->id_salon,
                    'day_of_week' => $dayOfWeek,
                    'opening_time' => '09:00:00',
                    'closing_time' => '19:00:00',
                    'is_closed' => false,
                ]
            );
        }

        // Sunday closed
        \App\Models\SalonAvailability::firstOrCreate(
            ['id_salon' => $salon1->id_salon, 'day_of_week' => 0],
            [
                'id_salon' => $salon1->id_salon,
                'day_of_week' => 0,
                'opening_time' => '00:00:00',
                'closing_time' => '00:00:00',
                'is_closed' => true,
            ]
        );

        // Create barber 1 - Mohammed
        $barber1User = User::firstOrCreate(
            ['email' => 'mohammed.barber@barbero.com'],
            [
                'name' => 'Mohammed Hassan',
                'phone_number' => '+33612345101',
                'password_hash' => Hash::make('password123'),
                'primary_role' => 'barber',
                'active_roles' => json_encode(['barber']),
                'language' => 'FR',
                'is_active' => true,
            ]
        );

        $barber1 = Barber::firstOrCreate(
            ['id_user' => $barber1User->id_user],
            [
                'id_user' => $barber1User->id_user,
                'id_salon' => $salon1->id_salon,
                'years_of_experience' => 12,
                'biography' => 'Expert en coupe classique et barbe traditionnelle. 12 ans d\'expérience.',
                'specialization' => 'Coupe Classique, Barbe Traditionnelle',
                'average_rating' => 4.9,
                'number_of_reviews' => 45,
                'status' => 'active',
                'is_owner' => false,
                'commission_rate' => 70.00,
                'max_daily_appointments' => 12,
            ]
        );

        // Create barber 2 - Hassan
        $barber2User = User::firstOrCreate(
            ['email' => 'hassan.barber@barbero.com'],
            [
                'name' => 'Hassan Al-Rashid',
                'phone_number' => '+33612345102',
                'password_hash' => Hash::make('password123'),
                'primary_role' => 'barber',
                'active_roles' => json_encode(['barber']),
                'language' => 'FR',
                'is_active' => true,
            ]
        );

        $barber2 = Barber::firstOrCreate(
            ['id_user' => $barber2User->id_user],
            [
                'id_user' => $barber2User->id_user,
                'id_salon' => $salon1->id_salon,
                'years_of_experience' => 8,
                'biography' => 'Spécialiste en coupe moderne et design. 8 ans d\'expérience.',
                'specialization' => 'Coupe Moderne, Design Créatif',
                'average_rating' => 4.7,
                'number_of_reviews' => 38,
                'status' => 'active',
                'is_owner' => false,
                'commission_rate' => 70.00,
                'max_daily_appointments' => 10,
            ]
        );

        // Create services for salon 1
        $service1 = Service::firstOrCreate(
            ['id_salon' => $salon1->id_salon, 'name' => 'Coupe Premium'],
            [
                'id_salon' => $salon1->id_salon,
                'description' => 'Coupe de cheveux premium avec consultation personnalisée',
                'duration' => 45,
                'price' => 45.00,
                'id_category' => $categoryCoiffure->id_category,
                'gender_target' => 'male',
                'skill_level_required' => 'regular',
                'is_active' => true,
                'popularity_score' => 95,
            ]
        );

        $service2 = Service::firstOrCreate(
            ['id_salon' => $salon1->id_salon, 'name' => 'Taille de Barbe'],
            [
                'id_salon' => $salon1->id_salon,
                'description' => 'Taille et entretien professionnel de la barbe',
                'duration' => 30,
                'price' => 25.00,
                'id_category' => $categoryBarbe->id_category,
                'gender_target' => 'male',
                'skill_level_required' => 'regular',
                'is_active' => true,
                'popularity_score' => 88,
            ]
        );

        $service3 = Service::firstOrCreate(
            ['id_salon' => $salon1->id_salon, 'name' => 'Coupe + Barbe'],
            [
                'id_salon' => $salon1->id_salon,
                'description' => 'Forfait complet coupe et barbe',
                'duration' => 70,
                'price' => 65.00,
                'id_category' => $categoryCoiffure->id_category,
                'gender_target' => 'male',
                'skill_level_required' => 'regular',
                'is_active' => true,
                'popularity_score' => 92,
            ]
        );

        // =====================================================================
        // CLIENT 1 - Kylian (with appointments at salon 1)
        // =====================================================================

        $client1User = User::firstOrCreate(
            ['email' => 'kylian.mbappe@client.com'],
            [
                'name' => 'Kylian Mbappé',
                'phone_number' => '+33612345201',
                'password_hash' => Hash::make('password123'),
                'primary_role' => 'client',
                'active_roles' => json_encode(['client']),
                'language' => 'FR',
                'is_active' => true,
            ]
        );

        $client1 = Client::firstOrCreate(
            ['id_user' => $client1User->id_user],
            [
                'id_user' => $client1User->id_user,
                'hair_type' => 'straight',
                'beard_type' => 'short',
                'preferences' => json_encode(['language' => 'FR', 'notification' => 'sms']),
                'date_of_birth' => '1998-12-20',
                'address' => '456 Rue de Rivoli',
                'city' => 'Paris',
                'country' => 'France',
                'latitude' => 48.8566,
                'longitude' => 2.3522,
                'total_spent' => 320.00,
                'is_vip' => true,
                'number_of_visits' => 8,
                'last_visit_date' => Carbon::now()->subDays(7)->toDateString(),
                'referral_code' => 'KYLIAN001',
                'referrals_count' => 3,
            ]
        );

        // CLIENT 1 RESERVATIONS - TODAY and UPCOMING
        // Reservation 1 - Today at 10:00 (CONFIRMED)
        $res1 = Reservation::firstOrCreate(
            ['id_client' => $client1->id_clients, 'reservation_date' => Carbon::today()->toDateString(), 'start_time' => '10:00:00'],
            [
                'id_client' => $client1->id_clients,
                'id_salon' => $salon1->id_salon,
                'reservation_date' => Carbon::today()->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '10:45:00',
                'total_price' => 45.00,
                'status' => 'CONFIRMED',
                'is_walk_in' => false,
                'source' => 'mobile_app',
            ]
        );

        ReservationService::firstOrCreate(
            ['id_reservation' => $res1->id_reservation, 'id_service' => $service1->id_service, 'id_barber' => $barber1->id_barber],
            [
                'id_reservation' => $res1->id_reservation,
                'id_service' => $service1->id_service,
                'id_barber' => $barber1->id_barber,
                'price_at_booking' => 45.00,
                'duration_at_booking' => 45,
                'order_index' => 0,
                'status' => 'pending',
                'start_time' => '10:00:00',
            ]
        );

        // Reservation 2 - Tomorrow at 14:30 (PENDING)
        $res2 = Reservation::firstOrCreate(
            ['id_client' => $client1->id_clients, 'reservation_date' => Carbon::tomorrow()->toDateString(), 'start_time' => '14:30:00'],
            [
                'id_client' => $client1->id_clients,
                'id_salon' => $salon1->id_salon,
                'reservation_date' => Carbon::tomorrow()->toDateString(),
                'start_time' => '14:30:00',
                'end_time' => '15:15:00',
                'total_price' => 25.00,
                'status' => 'PENDING',
                'is_walk_in' => false,
                'source' => 'mobile_app',
            ]
        );

        ReservationService::firstOrCreate(
            ['id_reservation' => $res2->id_reservation, 'id_service' => $service2->id_service, 'id_barber' => $barber2->id_barber],
            [
                'id_reservation' => $res2->id_reservation,
                'id_service' => $service2->id_service,
                'id_barber' => $barber2->id_barber,
                'price_at_booking' => 25.00,
                'duration_at_booking' => 30,
                'order_index' => 0,
                'status' => 'pending',
                'start_time' => '14:30:00',
            ]
        );

        // Reservation 3 - Past (COMPLETED)
        $res3 = Reservation::firstOrCreate(
            ['id_client' => $client1->id_clients, 'reservation_date' => Carbon::now()->subDays(3)->toDateString(), 'start_time' => '11:00:00'],
            [
                'id_client' => $client1->id_clients,
                'id_salon' => $salon1->id_salon,
                'reservation_date' => Carbon::now()->subDays(3)->toDateString(),
                'start_time' => '11:00:00',
                'end_time' => '12:10:00',
                'total_price' => 65.00,
                'status' => 'COMPLETED',
                'is_walk_in' => false,
                'source' => 'mobile_app',
            ]
        );

        ReservationService::firstOrCreate(
            ['id_reservation' => $res3->id_reservation, 'id_service' => $service3->id_service, 'id_barber' => $barber1->id_barber],
            [
                'id_reservation' => $res3->id_reservation,
                'id_service' => $service3->id_service,
                'id_barber' => $barber1->id_barber,
                'price_at_booking' => 65.00,
                'duration_at_booking' => 70,
                'order_index' => 0,
                'status' => 'completed',
                'start_time' => '11:00:00',
            ]
        );

        // =====================================================================
        // CLIENT 2 - Omar Sy
        // =====================================================================

        $client2User = User::firstOrCreate(
            ['email' => 'omar.sy@client.com'],
            [
                'name' => 'Omar Sy',
                'phone_number' => '+33612345202',
                'password_hash' => Hash::make('password123'),
                'primary_role' => 'client',
                'active_roles' => json_encode(['client']),
                'language' => 'FR',
                'is_active' => true,
            ]
        );

        $client2 = Client::firstOrCreate(
            ['id_user' => $client2User->id_user],
            [
                'id_user' => $client2User->id_user,
                'hair_type' => 'coily',
                'beard_type' => 'medium',
                'preferences' => json_encode(['language' => 'FR', 'notification' => 'email']),
                'date_of_birth' => '1978-01-15',
                'address' => '789 Boulevard Saint-Germain',
                'city' => 'Paris',
                'country' => 'France',
                'latitude' => 48.8550,
                'longitude' => 2.3350,
                'total_spent' => 425.00,
                'is_vip' => true,
                'number_of_visits' => 12,
                'last_visit_date' => Carbon::now()->subDays(5)->toDateString(),
                'referral_code' => 'OMAR001',
                'referrals_count' => 5,
            ]
        );

        // CLIENT 2 RESERVATION - Today at 15:00 (CONFIRMED)
        $res4 = Reservation::firstOrCreate(
            ['id_client' => $client2->id_clients, 'reservation_date' => Carbon::today()->toDateString(), 'start_time' => '15:00:00'],
            [
                'id_client' => $client2->id_clients,
                'id_salon' => $salon1->id_salon,
                'reservation_date' => Carbon::today()->toDateString(),
                'start_time' => '15:00:00',
                'end_time' => '16:10:00',
                'total_price' => 65.00,
                'status' => 'CONFIRMED',
                'is_walk_in' => false,
                'source' => 'mobile_app',
            ]
        );

        ReservationService::firstOrCreate(
            ['id_reservation' => $res4->id_reservation, 'id_service' => $service3->id_service, 'id_barber' => $barber2->id_barber],
            [
                'id_reservation' => $res4->id_reservation,
                'id_service' => $service3->id_service,
                'id_barber' => $barber2->id_barber,
                'price_at_booking' => 65.00,
                'duration_at_booking' => 70,
                'order_index' => 0,
                'status' => 'pending',
                'start_time' => '15:00:00',
            ]
        );

        // CLIENT 2 PAST RESERVATION - COMPLETED
        $res5 = Reservation::firstOrCreate(
            ['id_client' => $client2->id_clients, 'reservation_date' => Carbon::now()->subDays(5)->toDateString(), 'start_time' => '10:30:00'],
            [
                'id_client' => $client2->id_clients,
                'id_salon' => $salon1->id_salon,
                'reservation_date' => Carbon::now()->subDays(5)->toDateString(),
                'start_time' => '10:30:00',
                'end_time' => '11:15:00',
                'total_price' => 45.00,
                'status' => 'COMPLETED',
                'is_walk_in' => false,
                'source' => 'web',
            ]
        );

        ReservationService::firstOrCreate(
            ['id_reservation' => $res5->id_reservation, 'id_service' => $service1->id_service, 'id_barber' => $barber1->id_barber],
            [
                'id_reservation' => $res5->id_reservation,
                'id_service' => $service1->id_service,
                'id_barber' => $barber1->id_barber,
                'price_at_booking' => 45.00,
                'duration_at_booking' => 45,
                'order_index' => 0,
                'status' => 'completed',
                'start_time' => '10:30:00',
            ]
        );

        // =====================================================================
        // CLIENT 3 - Zinedine Zidane
        // =====================================================================

        $client3User = User::firstOrCreate(
            ['email' => 'zinedine.zidane@client.com'],
            [
                'name' => 'Zinedine Zidane',
                'phone_number' => '+33612345203',
                'password_hash' => Hash::make('password123'),
                'primary_role' => 'client',
                'active_roles' => json_encode(['client']),
                'language' => 'FR',
                'is_active' => true,
            ]
        );

        $client3 = Client::firstOrCreate(
            ['id_user' => $client3User->id_user],
            [
                'id_user' => $client3User->id_user,
                'hair_type' => 'straight',
                'beard_type' => 'none',
                'preferences' => json_encode(['language' => 'FR', 'notification' => 'both']),
                'date_of_birth' => '1972-06-23',
                'address' => '321 Rue Mazarine',
                'city' => 'Paris',
                'country' => 'France',
                'latitude' => 48.8570,
                'longitude' => 2.3400,
                'total_spent' => 560.00,
                'is_vip' => true,
                'number_of_visits' => 15,
                'last_visit_date' => Carbon::now()->subDays(2)->toDateString(),
                'referral_code' => 'ZIDANE001',
                'referrals_count' => 8,
            ]
        );

        // CLIENT 3 RESERVATION - Today at 11:30 (CONFIRMED)
        $res6 = Reservation::firstOrCreate(
            ['id_client' => $client3->id_clients, 'reservation_date' => Carbon::today()->toDateString(), 'start_time' => '11:30:00'],
            [
                'id_client' => $client3->id_clients,
                'id_salon' => $salon1->id_salon,
                'reservation_date' => Carbon::today()->toDateString(),
                'start_time' => '11:30:00',
                'end_time' => '12:15:00',
                'total_price' => 45.00,
                'status' => 'CONFIRMED',
                'is_walk_in' => false,
                'source' => 'mobile_app',
            ]
        );

        ReservationService::firstOrCreate(
            ['id_reservation' => $res6->id_reservation, 'id_service' => $service1->id_service, 'id_barber' => $barber2->id_barber],
            [
                'id_reservation' => $res6->id_reservation,
                'id_service' => $service1->id_service,
                'id_barber' => $barber2->id_barber,
                'price_at_booking' => 45.00,
                'duration_at_booking' => 45,
                'order_index' => 0,
                'status' => 'pending',
                'start_time' => '11:30:00',
            ]
        );

        // CLIENT 3 PAST RESERVATIONS - for revenue tracking
        $res7 = Reservation::firstOrCreate(
            ['id_client' => $client3->id_clients, 'reservation_date' => Carbon::now()->subDays(2)->toDateString(), 'start_time' => '14:00:00'],
            [
                'id_client' => $client3->id_clients,
                'id_salon' => $salon1->id_salon,
                'reservation_date' => Carbon::now()->subDays(2)->toDateString(),
                'start_time' => '14:00:00',
                'end_time' => '15:10:00',
                'total_price' => 65.00,
                'status' => 'COMPLETED',
                'is_walk_in' => false,
                'source' => 'mobile_app',
            ]
        );

        ReservationService::firstOrCreate(
            ['id_reservation' => $res7->id_reservation, 'id_service' => $service3->id_service, 'id_barber' => $barber1->id_barber],
            [
                'id_reservation' => $res7->id_reservation,
                'id_service' => $service3->id_service,
                'id_barber' => $barber1->id_barber,
                'price_at_booking' => 65.00,
                'duration_at_booking' => 70,
                'order_index' => 0,
                'status' => 'completed',
                'start_time' => '14:00:00',
            ]
        );

        $res8 = Reservation::firstOrCreate(
            ['id_client' => $client3->id_clients, 'reservation_date' => Carbon::now()->subDays(7)->toDateString(), 'start_time' => '09:00:00'],
            [
                'id_client' => $client3->id_clients,
                'id_salon' => $salon1->id_salon,
                'reservation_date' => Carbon::now()->subDays(7)->toDateString(),
                'start_time' => '09:00:00',
                'end_time' => '09:45:00',
                'total_price' => 45.00,
                'status' => 'COMPLETED',
                'is_walk_in' => false,
                'source' => 'web',
            ]
        );

        ReservationService::firstOrCreate(
            ['id_reservation' => $res8->id_reservation, 'id_service' => $service1->id_service, 'id_barber' => $barber1->id_barber],
            [
                'id_reservation' => $res8->id_reservation,
                'id_service' => $service1->id_service,
                'id_barber' => $barber1->id_barber,
                'price_at_booking' => 45.00,
                'duration_at_booking' => 45,
                'order_index' => 0,
                'status' => 'completed',
                'start_time' => '09:00:00',
            ]
        );

        $this->command->info('✅ Données de test complètes créées avec succès!');
        $this->command->info('');
        $this->command->info('📊 Résumé:');
        $this->command->info('  - 1 Salon: Barbero Premium Paris');
        $this->command->info('  - 2 Coiffeurs: Mohammed Hassan, Hassan Al-Rashid');
        $this->command->info('  - 3 Clients: Kylian Mbappé, Omar Sy, Zinedine Zidane');
        $this->command->info('  - 3 Services: Coupe Premium, Taille de Barbe, Coupe+Barbe');
        $this->command->info('  - 8 Réservations: 3 today, 1 tomorrow, 4 completed');
        $this->command->info('');
        $this->command->info('🔑 Identifiants de test:');
        $this->command->info('  Owner: ali.owner@barbero.com / password123');
        $this->command->info('  Barber 1: mohammed.barber@barbero.com / password123');
        $this->command->info('  Barber 2: hassan.barber@barbero.com / password123');
        $this->command->info('  Client 1: kylian.mbappe@client.com / password123');
        $this->command->info('  Client 2: omar.sy@client.com / password123');
        $this->command->info('  Client 3: zinedine.zidane@client.com / password123');
    }
}
