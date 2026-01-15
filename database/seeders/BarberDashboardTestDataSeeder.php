<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barber;
use App\Models\Salon;
use App\Models\Service;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\ReservationService;
use App\Models\Review;
use App\Models\SalonAvailability;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BarberDashboardTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the existing barber user
        $barberUser = User::where('email', 'simoo@test.com')->first();
        
        if (!$barberUser) {
            $barberUser = User::create([
                'name' => 'simoo',
                'email' => 'simoo@test.com',
                'password_hash' => bcrypt('password'),
                'phone_number' => '+212612345678',
                'primary_role' => 'barber',
                'active_roles' => json_encode(['barber', 'client']),
                'is_active' => true,
            ]);
        }

        // Get or create barber profile
        $barber = Barber::where('id_user', $barberUser->id_user)->first();
        
        if (!$barber) {
            // Create salon first if needed
            $salonOwnerUser = User::create([
                'name' => 'Salon Owner',
                'email' => 'salon@test.com',
                'password_hash' => bcrypt('password'),
                'phone_number' => '+212612345677',
                'primary_role' => 'salon_owner',
                'active_roles' => json_encode(['salon_owner']),
                'is_active' => true,
            ]);

            $salon = Salon::create([
                'id_owner' => $salonOwnerUser->id_user,
                'name' => 'Barbero Premium Paris',
                'description' => 'Salon de coiffure haut de gamme à Paris',
                'address' => '123 Rue de la Paix',
                'city' => 'Paris',
                'postal_code' => '75000',
                'phone' => '+33123456789',
                'email' => 'contact@barbero.com',
                'currency' => 'EUR',
                'cancellation_window_hours' => 24,
                'is_active' => true,
                'status' => 'APPROVED',
            ]);

            // Create barber
            $barber = Barber::create([
                'id_user' => $barberUser->id_user,
                'id_salon' => $salon->id_salon,
                'rating' => 4.8,
                'bio' => 'Expert en coupe classique et barbe',
                'is_active' => true,
            ]);

            // Create salon availabilities (lundi-samedi, 9h-19h)
            $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
            foreach ([1, 2, 3, 4, 5, 6] as $dayOfWeek) {
                SalonAvailability::create([
                    'id_salon' => $salon->id_salon,
                    'day_of_week' => $dayOfWeek,
                    'opening_time' => '09:00:00',
                    'closing_time' => '19:00:00',
                    'is_closed' => false,
                ]);
            }

            // Dimanche fermé
            SalonAvailability::create([
                'id_salon' => $salon->id_salon,
                'day_of_week' => 0,
                'opening_time' => '00:00:00',
                'closing_time' => '00:00:00',
                'is_closed' => true,
            ]);
        } else {
            $salon = $barber->salon;
        }

        // Create services if they don't exist
        $coupe = Service::firstOrCreate(
            ['name' => 'Coupe Premium'],
            [
                'id_salon' => $salon->id_salon,
                'description' => 'Coupe classique avec finitions premium',
                'price' => 45.00,
                'duration' => 30,
                'is_active' => true,
            ]
        );

        $barbe = Service::firstOrCreate(
            ['name' => 'Taille de Barbe'],
            [
                'id_salon' => $salon->id_salon,
                'description' => 'Taille et entretien de la barbe',
                'price' => 25.00,
                'duration' => 20,
                'is_active' => true,
            ]
        );

        $complet = Service::firstOrCreate(
            ['name' => 'Coupe + Barbe'],
            [
                'id_salon' => $salon->id_salon,
                'description' => 'Coupe complète avec barbe',
                'price' => 65.00,
                'duration' => 45,
                'is_active' => true,
            ]
        );

        // Attach services to barber
        $barber->services()->syncWithoutDetaching([$coupe->id_service, $barbe->id_service, $complet->id_service]);

        // Create test clients and reservations
        $clients = [];
        $clientNames = [
            ['Kylian Mbappé', 'kylian@test.com'],
            ['Omar Sy', 'omar@test.com'],
            ['Zinedine Zidane', 'zidane@test.com'],
            ['Antoine Griezmann', 'griezmann@test.com'],
            ['N\'Golo Kanté', 'kante@test.com'],
        ];

        $today = Carbon::today();

        foreach ($clientNames as $index => [$name, $email]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password_hash' => bcrypt('password'),
                    'phone_number' => '+212612345' . str_pad($index, 3, '0', STR_PAD_LEFT),
                    'primary_role' => 'client',
                    'active_roles' => json_encode(['client']),
                    'is_active' => true,
                ]
            );

            $client = Client::firstOrCreate(
                ['id_user' => $user->id_user],
                ['is_active' => true]
            );

            $clients[] = ['user' => $user, 'client' => $client];
        }

        // Create appointments for today
        $appointmentTimes = [
            ['14:30', '45', 'confirmed', true, $complet], // Kylian - Confirmed, paid
            ['15:15', '20', 'pending', false, $barbe],    // Omar - Pending, not paid
            ['16:00', '30', 'confirmed', true, $coupe],   // Zidane - Confirmed, paid
        ];

        foreach ($appointmentTimes as $index => [$time, $duration, $status, $isPaid, $service]) {
            $clientData = $clients[$index];
            
            $reservation = Reservation::create([
                'id_client' => $clientData['client']->id_clients,
                'id_salon' => $salon->id_salon,
                'reservation_date' => $today,
                'start_time' => Carbon::createFromFormat('H:i', $time),
                'end_time' => Carbon::createFromFormat('H:i', $time)->addMinutes($duration),
                'total_price' => $service->price,
                'status' => strtoupper($status),
                'is_walk_in' => false,
            ]);

            ReservationService::create([
                'id_reservation' => $reservation->id_reservation,
                'id_service' => $service->id_service,
                'id_barber' => $barber->id_barber,
                'price_at_booking' => $service->price,
                'duration_at_booking' => (int)$duration,
                'order_index' => 0,
                'status' => $status === 'confirmed' ? 'confirmed' : 'pending',
                'start_time' => Carbon::createFromFormat('H:i', $time),
                'end_time' => Carbon::createFromFormat('H:i', $time)->addMinutes($duration),
            ]);
        }

        // Create pending reservations
        $pendingAppointments = [
            ['2026-01-16', '10:00', '30', $clients[3], $coupe], // Griezmann - tomorrow
            ['2026-01-17', '14:30', '45', $clients[4], $complet], // Kanté - day after
        ];

        foreach ($pendingAppointments as [$date, $time, $duration, $clientData, $service]) {
            $reservation = Reservation::create([
                'id_client' => $clientData['client']->id_clients,
                'id_salon' => $salon->id_salon,
                'reservation_date' => Carbon::createFromFormat('Y-m-d', $date),
                'start_time' => Carbon::createFromFormat('Y-m-d H:i', "$date $time"),
                'end_time' => Carbon::createFromFormat('Y-m-d H:i', "$date $time")->addMinutes($duration),
                'total_price' => $service->price,
                'status' => 'PENDING',
                'is_walk_in' => false,
            ]);

            ReservationService::create([
                'id_reservation' => $reservation->id_reservation,
                'id_service' => $service->id_service,
                'id_barber' => $barber->id_barber,
                'price_at_booking' => $service->price,
                'duration_at_booking' => (int)$duration,
                'order_index' => 0,
                'status' => 'pending',
                'start_time' => Carbon::createFromFormat('Y-m-d H:i', "$date $time"),
                'end_time' => Carbon::createFromFormat('Y-m-d H:i', "$date $time")->addMinutes($duration),
            ]);
        }

        // Create reviews for the barber
        $reviewTexts = [
            'Excellent coiffeur, très professionnel!',
            'Très satisfait de ma coupe, je recommande',
            'Bonne ambiance et service rapide',
            'Coiffeur très attentif et précis',
        ];

        foreach ($reviewTexts as $index => $text) {
            if ($index < count($clients)) {
                Review::firstOrCreate(
                    [
                        'id_barber' => $barber->id_barber,
                        'id_salon' => $salon->id_salon,
                        'id_client' => $clients[$index]['client']->id_clients,
                    ],
                    [
                        'rating' => 5,
                        'comment' => $text,
                        'is_verified' => true,
                    ]
                );
            }
        }

        // Create completed reservations for revenue chart
        $completedDates = [
            ['2026-01-14', 90.00],   // Lun (2 jours avant)
            ['2026-01-13', 110.00],  // Dim (3 jours avant)
            ['2026-01-12', 135.00],  // Sam (4 jours avant)
            ['2026-01-11', 75.00],   // Ven (5 jours avant)
        ];

        foreach ($completedDates as [$date, $amount]) {
            $clientIdx = rand(0, count($clients) - 1);
            $serviceIdx = rand(0, 2);
            $services = [$coupe, $barbe, $complet];
            $service = $services[$serviceIdx];

            $reservation = Reservation::create([
                'id_client' => $clients[$clientIdx]['client']->id_clients,
                'id_salon' => $salon->id_salon,
                'reservation_date' => Carbon::createFromFormat('Y-m-d', $date),
                'start_time' => Carbon::createFromFormat('Y-m-d H:i', "$date 10:00"),
                'end_time' => Carbon::createFromFormat('Y-m-d H:i', "$date 10:30"),
                'total_price' => $amount,
                'status' => 'COMPLETED',
                'is_walk_in' => false,
            ]);

            ReservationService::create([
                'id_reservation' => $reservation->id_reservation,
                'id_service' => $service->id_service,
                'id_barber' => $barber->id_barber,
                'price_at_booking' => $amount,
                'duration_at_booking' => 30,
                'order_index' => 0,
                'status' => 'completed',
                'start_time' => Carbon::createFromFormat('Y-m-d H:i', "$date 10:00"),
                'end_time' => Carbon::createFromFormat('Y-m-d H:i', "$date 10:30"),
            ]);
        }

        $this->command->info('✅ Données de test créées avec succès pour le barbier simoo!');
        $this->command->info('📊 Salon: ' . $salon->name);
        $this->command->info('💼 Barbier: ' . $barberUser->name);
        $this->command->info('📱 Email: ' . $barberUser->email);
    }
}
