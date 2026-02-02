<?php

namespace App\Http\Controllers\API\V1\SalonOwner;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\SalonOwner\AnalyticsRequest;
use App\Http\Requests\API\V1\SalonOwner\StaffPerformanceRequest;
use App\Models\Barber;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Salon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Helper method to get the salon for authenticated salon owner
     * Optionally accepts salon_id parameter to get specific salon
     * 
     * @param int|null $salonId Optional salon ID
     * @return Salon|null
     */
    private function getAuthenticatedSalon($salonId = null)
    {
        $user = auth('sanctum')->user();
        
        if (!$user) {
            return null;
        }

        // Get salon owner record via id_user
        $salonOwner = DB::table('salon_owners')
            ->where('id_user', $user->id_user)
            ->first();

        if (!$salonOwner) {
            return null;
        }

        // Get salon via id_owner
        if ($salonId) {
            // Get specific salon and verify ownership
            return Salon::where('id_salon', $salonId)
                ->where('id_owner', $salonOwner->id_owner)
                ->first();
        } else {
            // Get first salon if no salon_id provided
            return Salon::where('id_owner', $salonOwner->id_owner)->first();
        }
    }

    /**
     * Dashboard Overview
     */

    /**
     * Get comprehensive dashboard statistics for salon owner
     * Accepts optional salon_id parameter to get stats for specific salon
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDashboardStats(Request $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get salon owner's salon (with optional salon_id)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get overall statistics
            $totalReservations = Reservation::where('id_salon', $salon->id_salon)->count();
            $completedReservations = Reservation::where('id_salon', $salon->id_salon)
                ->where('status', 'COMPLETED')
                ->count();
            $cancelledReservations = Reservation::where('id_salon', $salon->id_salon)
                ->where('status', 'CANCELLED')
                ->count();
            $noShowReservations = Reservation::where('id_salon', $salon->id_salon)
                ->where('status', 'NO_SHOW')
                ->count();
            $pendingReservations = Reservation::where('id_salon', $salon->id_salon)
                ->where('status', 'PENDING')
                ->count();
            $confirmedReservations = Reservation::where('id_salon', $salon->id_salon)
                ->where('status', 'CONFIRMED')
                ->count();

            // Get total revenue
            $totalRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            // Get unique clients
            $uniqueClients = Reservation::where('id_salon', $salon->id_salon)
                ->distinct('id_client')
                ->count('id_client');

            // Get active barbers
            $activeBarbers = Barber::where('id_salon', $salon->id_salon)
                ->where('status', 'active')
                ->count();

            // Get average rating
            $avgRating = Review::where('id_salon', $salon->id_salon)
                ->avg('rating');

            // Get total reviews
            $totalReviews = Review::where('id_salon', $salon->id_salon)->count();

            // Get today stats
            $today = now()->format('Y-m-d');
            $todayReservations = Reservation::where('id_salon', $salon->id_salon)
                ->where('reservation_date', $today)
                ->count();
            
            $todayCompleted = Reservation::where('id_salon', $salon->id_salon)
                ->where('reservation_date', $today)
                ->where('status', 'COMPLETED')
                ->count();

            $todayRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->where('reservation_date', $today)
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            // Get this month stats
            $monthStart = now()->startOfMonth()->format('Y-m-d');
            $monthEnd = now()->endOfMonth()->format('Y-m-d');
            
            $monthReservations = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$monthStart, $monthEnd])
                ->count();

            $monthRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$monthStart, $monthEnd])
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            Log::info('Dashboard stats retrieved for salon owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'salon_name' => $salon->name
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Statistiques du tableau de bord récupérées avec succès',
                'data' => [
                    'salon' => [
                        'id_salon' => $salon->id_salon,
                        'name' => $salon->name,
                        'city' => $salon->city,
                        'rating' => round($avgRating ?? 0, 2),
                        'status' => $salon->status
                    ],
                    'overall' => [
                        'total_reservations' => $totalReservations,
                        'completed_reservations' => $completedReservations,
                        'cancelled_reservations' => $cancelledReservations,
                        'no_show_reservations' => $noShowReservations,
                        'pending_reservations' => $pendingReservations,
                        'confirmed_reservations' => $confirmedReservations,
                        'total_revenue' => round($totalRevenue ?? 0, 2),
                        'unique_clients' => $uniqueClients,
                        'active_barbers' => $activeBarbers,
                        'average_rating' => round($avgRating ?? 0, 2),
                        'total_reviews' => $totalReviews
                    ],
                    'today' => [
                        'reservations_count' => $todayReservations,
                        'completed_count' => $todayCompleted,
                        'revenue' => round($todayRevenue ?? 0, 2),
                        'date' => $today
                    ],
                    'this_month' => [
                        'reservations_count' => $monthReservations,
                        'revenue' => round($monthRevenue ?? 0, 2),
                        'period' => now()->format('M Y')
                    ],
                    'completion_rate' => $totalReservations > 0 
                        ? round(($completedReservations / $totalReservations) * 100, 2)
                        : 0,
                    'cancellation_rate' => $totalReservations > 0 
                        ? round(($cancelledReservations / $totalReservations) * 100, 2)
                        : 0
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getDashboardStats: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get detailed revenue overview with breakdown
     * Accepts optional salon_id parameter to get revenue for specific salon
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRevenueOverview(Request $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            Log::info('Revenue overview - Step 1: User authenticated', [
                'user_id' => $user->id_user,
                'email' => $user->email
            ]);

            // Get salon owner's salon (with optional salon_id)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                Log::warning('Revenue overview - Step 2: Salon not found', [
                    'user_id' => $user->id_user
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'debug' => config('app.debug') ? [
                        'user_id' => $user->id_user,
                        'issue' => 'User is authenticated but no salon found'
                    ] : null,
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            Log::info('Revenue overview - Step 2: Salon found', [
                'salon_id' => $salon->id_salon,
                'salon_name' => $salon->name
            ]);

            // Get revenue for different periods
            $today = now()->format('Y-m-d');
            $last7Days = now()->subDays(7)->format('Y-m-d');
            $last30Days = now()->subDays(30)->format('Y-m-d');
            $monthStart = now()->startOfMonth()->format('Y-m-d');
            $monthEnd = now()->endOfMonth()->format('Y-m-d');
            $yearStart = now()->startOfYear()->format('Y-m-d');
            $yearEnd = now()->endOfYear()->format('Y-m-d');

            Log::info('Revenue overview - Step 3: Date ranges calculated', [
                'today' => $today,
                'last_7_days' => $last7Days,
                'last_30_days' => $last30Days
            ]);

            // Today revenue
            $todayRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->where('reservation_date', $today)
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            Log::info('Revenue overview - Step 4: Today revenue calculated', [
                'today_revenue' => $todayRevenue
            ]);

            // Last 7 days revenue
            $last7DaysRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$last7Days, $today])
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            // Last 30 days revenue
            $last30DaysRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$last30Days, $today])
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            // This month revenue
            $monthRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$monthStart, $monthEnd])
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            // This year revenue
            $yearRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$yearStart, $yearEnd])
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            // All time revenue
            $allTimeRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            Log::info('Revenue overview - Step 5: All period revenues calculated', [
                'last_7_days_revenue' => $last7DaysRevenue,
                'last_30_days_revenue' => $last30DaysRevenue,
                'all_time_revenue' => $allTimeRevenue
            ]);

            // Revenue by barber (top 5)
            $revenueByBarber = DB::table('barbers as b')
                ->selectRaw('b.id_barber, u.name, COUNT(rsi.id_reservation) as bookings_count, SUM(r.total_price) as total_revenue')
                ->join('reservation_service_items as rsi', 'b.id_barber', '=', 'rsi.id_barber')
                ->join('reservations as r', 'rsi.id_reservation', '=', 'r.id_reservation')
                ->join('users as u', 'b.id_user', '=', 'u.id_user')
                ->where('b.id_salon', $salon->id_salon)
                ->where('r.status', 'COMPLETED')
                ->groupBy('b.id_barber', 'u.name')
                ->orderByDesc('total_revenue')
                ->limit(5)
                ->get();

            Log::info('Revenue overview - Step 6: Revenue by barber retrieved', [
                'barber_count' => $revenueByBarber->count()
            ]);

            $revenueByBarber = $revenueByBarber->map(function ($item) {
                return [
                    'id_barber' => $item->id_barber,
                    'barber_name' => $item->name,
                    'bookings_count' => $item->bookings_count,
                    'total_revenue' => round($item->total_revenue ?? 0, 2),
                    'average_booking' => round(($item->total_revenue ?? 0) / $item->bookings_count, 2)
                ];
            });

            // Revenue by payment status
            $revenueByPaymentStatus = Reservation::where('id_salon', $salon->id_salon)
                ->where('status', 'COMPLETED')
                ->selectRaw('payment_status, COUNT(*) as count, SUM(total_price) as total')
                ->groupBy('payment_status')
                ->get()
                ->map(function ($item) {
                    return [
                        'payment_status' => $item->payment_status,
                        'reservations_count' => $item->count,
                        'total_amount' => round($item->total ?? 0, 2)
                    ];
                });

            Log::info('Revenue overview - Step 7: Payment status breakdown retrieved', [
                'payment_status_count' => $revenueByPaymentStatus->count()
            ]);

            Log::info('Revenue overview retrieved for salon owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'status' => 'success'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Aperçu des revenus récupéré avec succès',
                'data' => [
                    'revenue_by_period' => [
                        'today' => round($todayRevenue ?? 0, 2),
                        'last_7_days' => round($last7DaysRevenue ?? 0, 2),
                        'last_30_days' => round($last30DaysRevenue ?? 0, 2),
                        'this_month' => round($monthRevenue ?? 0, 2),
                        'this_year' => round($yearRevenue ?? 0, 2),
                        'all_time' => round($allTimeRevenue ?? 0, 2)
                    ],
                    'top_barbers' => $revenueByBarber,
                    'payment_status_breakdown' => $revenueByPaymentStatus
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getRevenueOverview: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'code' => $e->getCode()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'aperçu des revenus',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'trace' => $e->getTraceAsString()
                ] : null,
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get booking overview and analytics
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBookingOverview(Request $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            Log::info('Booking overview - Step 1: User authenticated', [
                'user_id' => $user->id_user,
                'email' => $user->email
            ]);

            // Get salon owner's salon (with optional salon_id)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                Log::warning('Booking overview - Step 2: Salon not found', [
                    'user_id' => $user->id_user
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'debug' => config('app.debug') ? [
                        'user_id' => $user->id_user,
                        'issue' => 'User is authenticated but no salon found'
                    ] : null,
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            Log::info('Booking overview - Step 2: Salon found', [
                'salon_id' => $salon->id_salon,
                'salon_name' => $salon->name
            ]);

            // Get bookings by status
            $bookingsByStatus = Reservation::where('id_salon', $salon->id_salon)
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()
                ->map(function ($item) {
                    return [
                        'status' => $item->status,
                        'count' => $item->count
                    ];
                });

            Log::info('Booking overview - Step 3: Bookings by status retrieved', [
                'status_count' => $bookingsByStatus->count()
            ]);

            // Get today's bookings by hour
            $today = now()->format('Y-m-d');
            
            $todayBookingsByHour = DB::table('reservations')
                ->selectRaw('HOUR(start_time) as hour, COUNT(*) as count')
                ->where('id_salon', $salon->id_salon)
                ->where('reservation_date', $today)
                ->whereIn('status', ['PENDING', 'CONFIRMED', 'COMPLETED'])
                ->groupBy('hour')
                ->orderBy('hour')
                ->get()
                ->map(function ($item) {
                    return [
                        'hour' => $item->hour . ':00',
                        'count' => $item->count
                    ];
                });

            Log::info('Booking overview - Step 4: Today bookings by hour retrieved', [
                'hour_count' => $todayBookingsByHour->count()
            ]);

            // Get upcoming bookings (next 7 days)
            $upcomingStart = now()->format('Y-m-d');
            $upcomingEnd = now()->addDays(7)->format('Y-m-d');
            
            $upcomingBookings = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$upcomingStart, $upcomingEnd])
                ->whereIn('status', ['PENDING', 'CONFIRMED'])
                ->selectRaw('reservation_date, COUNT(*) as count')
                ->groupBy('reservation_date')
                ->orderBy('reservation_date')
                ->get()
                ->map(function ($item) {
                    return [
                        'date' => $item->reservation_date,
                        'bookings_count' => $item->count
                    ];
                });

            Log::info('Booking overview - Step 5: Upcoming bookings retrieved', [
                'upcoming_count' => $upcomingBookings->count()
            ]);

            // Get peak hours
            $peakHours = DB::table('reservations')
                ->selectRaw('HOUR(start_time) as hour, COUNT(*) as count')
                ->where('id_salon', $salon->id_salon)
                ->whereIn('status', ['COMPLETED'])
                ->groupBy('hour')
                ->orderByDesc('count')
                ->limit(3)
                ->get()
                ->map(function ($item) {
                    return [
                        'hour' => $item->hour . ':00',
                        'total_bookings' => $item->count
                    ];
                });

            Log::info('Booking overview - Step 6: Peak hours retrieved', [
                'peak_hours_count' => $peakHours->count()
            ]);

            // Get busy days
            $busyDays = DB::table('reservations')
                ->selectRaw('DAYNAME(reservation_date) as day_name, COUNT(*) as count')
                ->where('id_salon', $salon->id_salon)
                ->whereIn('status', ['COMPLETED'])
                ->groupBy(DB::raw('DAYNAME(reservation_date)'))
                ->orderByDesc('count')
                ->get()
                ->map(function ($item) {
                    return [
                        'day' => $item->day_name,
                        'total_bookings' => $item->count
                    ];
                });

            Log::info('Booking overview - Step 7: Busy days retrieved', [
                'busy_days_count' => $busyDays->count()
            ]);

            Log::info('Booking overview retrieved for salon owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'status' => 'success'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Aperçu des réservations récupéré avec succès',
                'data' => [
                    'bookings_by_status' => $bookingsByStatus,
                    'today_bookings_by_hour' => $todayBookingsByHour,
                    'upcoming_bookings' => $upcomingBookings,
                    'peak_hours' => $peakHours,
                    'busy_days' => $busyDays
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getBookingOverview: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'code' => $e->getCode()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'aperçu des réservations',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'trace' => $e->getTraceAsString()
                ] : null,
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get staff (barber) overview and performance metrics
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStaffOverview(Request $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get salon owner's salon (with optional salon_id)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get all barbers in salon
            $barbers = Barber::where('id_salon', $salon->id_salon)
                ->with('user')
                ->get()
                ->map(function ($barber) {
                    // Get barber statistics
                    $totalReservations = Reservation::whereHas('services', function ($q) use ($barber) {
                        $q->where('id_barber', $barber->id_barber);
                    })->count();

                    $completedReservations = Reservation::whereHas('services', function ($q) use ($barber) {
                        $q->where('id_barber', $barber->id_barber);
                    })->where('status', 'COMPLETED')->count();

                    $totalRevenue = DB::table('reservations as r')
                        ->join('reservation_service_items as rsi', 'r.id_reservation', '=', 'rsi.id_reservation')
                        ->where('rsi.id_barber', $barber->id_barber)
                        ->where('r.status', 'COMPLETED')
                        ->sum('r.total_price');

                    $cancelledCount = Reservation::whereHas('services', function ($q) use ($barber) {
                        $q->where('id_barber', $barber->id_barber);
                    })->where('status', 'CANCELLED')->count();

                    $noShowCount = Reservation::whereHas('services', function ($q) use ($barber) {
                        $q->where('id_barber', $barber->id_barber);
                    })->where('status', 'NO_SHOW')->count();

                    return [
                        'id_barber' => $barber->id_barber,
                        'name' => $barber->user->name,
                        'status' => $barber->status,
                        'rating' => round($barber->average_rating, 2),
                        'reviews_count' => $barber->number_of_reviews,
                        'total_reservations' => $totalReservations,
                        'completed_reservations' => $completedReservations,
                        'cancelled_reservations' => $cancelledCount,
                        'no_show_count' => $noShowCount,
                        'total_revenue' => round($totalRevenue ?? 0, 2),
                        'completion_rate' => $totalReservations > 0 
                            ? round(($completedReservations / $totalReservations) * 100, 2)
                            : 0,
                        'years_of_experience' => $barber->years_of_experience,
                        'commission_rate' => $barber->commission_rate
                    ];
                });

            // Get staff statistics summary
            $totalBarbers = $barbers->count();
            $activeBarbers = $barbers->where('status', 'active')->count();
            $onLeaveBarbers = $barbers->where('status', 'on_leave')->count();
            $inactiveBarbers = $barbers->where('status', 'inactive')->count();

            $avgRating = $barbers->avg('rating');
            $totalStaffRevenue = $barbers->sum('total_revenue');
            $totalStaffReservations = $barbers->sum('total_reservations');

            Log::info('Staff overview retrieved for salon owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'total_barbers' => $totalBarbers
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Aperçu du personnel récupéré avec succès',
                'data' => [
                    'staff_summary' => [
                        'total_barbers' => $totalBarbers,
                        'active_barbers' => $activeBarbers,
                        'on_leave_barbers' => $onLeaveBarbers,
                        'inactive_barbers' => $inactiveBarbers,
                        'average_rating' => round($avgRating ?? 0, 2),
                        'total_staff_revenue' => round($totalStaffRevenue, 2),
                        'total_staff_reservations' => $totalStaffReservations
                    ],
                    'barbers' => $barbers->sortByDesc('total_revenue')->values()
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getStaffOverview: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'aperçu du personnel',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Advanced Analytics - Detailed Revenue Analysis
     * 
     * @param AnalyticsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRevenueAnalytics(AnalyticsRequest $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            $salon = $this->getAuthenticatedSalon();
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Determine date range
            $period = $request->input('period', 'month');
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            if ($period === 'custom' && $dateFrom && $dateTo) {
                $startDate = $dateFrom;
                $endDate = $dateTo;
            } elseif ($period === 'today') {
                $startDate = now()->format('Y-m-d');
                $endDate = now()->format('Y-m-d');
            } elseif ($period === 'week') {
                $startDate = now()->startOfWeek()->format('Y-m-d');
                $endDate = now()->endOfWeek()->format('Y-m-d');
            } elseif ($period === 'month') {
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->endOfMonth()->format('Y-m-d');
            } else {
                $startDate = now()->startOfYear()->format('Y-m-d');
                $endDate = now()->endOfYear()->format('Y-m-d');
            }

            // Get breakdown type
            $breakdownBy = $request->input('breakdown_by', 'day');

            // Revenue by breakdown
            $revenueData = [];
            
            if ($breakdownBy === 'service') {
                $revenueData = DB::table('reservations as r')
                    ->join('reservation_service_items as rsi', 'r.id_reservation', '=', 'rsi.id_reservation')
                    ->join('services as s', 'rsi.id_service', '=', 's.id_service')
                    ->selectRaw('s.id_service, s.service_name, COUNT(*) as bookings, SUM(r.total_price) as total_revenue, AVG(r.total_price) as avg_price')
                    ->where('r.id_salon', $salon->id_salon)
                    ->whereBetween('r.reservation_date', [$startDate, $endDate])
                    ->where('r.status', 'COMPLETED')
                    ->groupBy('s.id_service', 's.service_name')
                    ->orderByDesc('total_revenue')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'service_id' => $item->id_service,
                            'service_name' => $item->service_name,
                            'bookings' => $item->bookings,
                            'total_revenue' => round($item->total_revenue ?? 0, 2),
                            'average_price' => round($item->avg_price ?? 0, 2)
                        ];
                    });
            } elseif ($breakdownBy === 'barber') {
                $revenueData = DB::table('reservations as r')
                    ->join('reservation_service_items as rsi', 'r.id_reservation', '=', 'rsi.id_reservation')
                    ->join('barbers as b', 'rsi.id_barber', '=', 'b.id_barber')
                    ->join('users as u', 'b.id_user', '=', 'u.id_user')
                    ->selectRaw('b.id_barber, u.name as barber_name, COUNT(*) as bookings, SUM(r.total_price) as total_revenue')
                    ->where('r.id_salon', $salon->id_salon)
                    ->whereBetween('r.reservation_date', [$startDate, $endDate])
                    ->where('r.status', 'COMPLETED')
                    ->groupBy('b.id_barber', 'u.name')
                    ->orderByDesc('total_revenue')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'barber_id' => $item->id_barber,
                            'barber_name' => $item->barber_name,
                            'bookings' => $item->bookings,
                            'total_revenue' => round($item->total_revenue ?? 0, 2)
                        ];
                    });
            } elseif ($breakdownBy === 'payment_status') {
                $revenueData = Reservation::where('id_salon', $salon->id_salon)
                    ->whereBetween('reservation_date', [$startDate, $endDate])
                    ->where('status', 'COMPLETED')
                    ->selectRaw('payment_status, COUNT(*) as count, SUM(total_price) as total_revenue')
                    ->groupBy('payment_status')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'payment_status' => $item->payment_status,
                            'reservations' => $item->count,
                            'total_revenue' => round($item->total_revenue ?? 0, 2)
                        ];
                    });
            } else {
                // Default: breakdown by day
                $revenueData = Reservation::where('id_salon', $salon->id_salon)
                    ->whereBetween('reservation_date', [$startDate, $endDate])
                    ->where('status', 'COMPLETED')
                    ->selectRaw('reservation_date, COUNT(*) as bookings, SUM(total_price) as daily_revenue')
                    ->groupBy('reservation_date')
                    ->orderBy('reservation_date')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'date' => $item->reservation_date,
                            'bookings' => $item->bookings,
                            'daily_revenue' => round($item->daily_revenue ?? 0, 2)
                        ];
                    });
            }

            // Calculate totals
            $totalRevenue = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->where('status', 'COMPLETED')
                ->sum('total_price');

            $totalBookings = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->where('status', 'COMPLETED')
                ->count();

            Log::info('Revenue analytics retrieved for salon owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'period' => $period
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Analyse des revenus récupérée avec succès',
                'data' => [
                    'period' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'breakdown_by' => $breakdownBy
                    ],
                    'summary' => [
                        'total_revenue' => round($totalRevenue ?? 0, 2),
                        'total_bookings' => $totalBookings,
                        'average_booking_value' => $totalBookings > 0 
                            ? round(($totalRevenue ?? 0) / $totalBookings, 2)
                            : 0
                    ],
                    'breakdown' => $revenueData
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getRevenueAnalytics: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'analyse des revenus',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Advanced Analytics - Detailed Booking Analysis
     * 
     * @param AnalyticsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBookingAnalytics(AnalyticsRequest $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            $salon = $this->getAuthenticatedSalon();
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Determine date range
            $period = $request->input('period', 'month');
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            if ($period === 'custom' && $dateFrom && $dateTo) {
                $startDate = $dateFrom;
                $endDate = $dateTo;
            } elseif ($period === 'today') {
                $startDate = now()->format('Y-m-d');
                $endDate = now()->format('Y-m-d');
            } elseif ($period === 'week') {
                $startDate = now()->startOfWeek()->format('Y-m-d');
                $endDate = now()->endOfWeek()->format('Y-m-d');
            } elseif ($period === 'month') {
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->endOfMonth()->format('Y-m-d');
            } else {
                $startDate = now()->startOfYear()->format('Y-m-d');
                $endDate = now()->endOfYear()->format('Y-m-d');
            }

            // Total bookings by status
            $bookingsByStatus = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()
                ->map(function ($item) {
                    return [
                        'status' => $item->status,
                        'count' => $item->count
                    ];
                });

            $totalBookings = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->count();

            $completedBookings = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->where('status', 'COMPLETED')
                ->count();

            $cancelledBookings = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->where('status', 'CANCELLED')
                ->count();

            $noShowBookings = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->where('status', 'NO_SHOW')
                ->count();

            // Booking trends by day
            $bookingTrends = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->selectRaw('reservation_date, COUNT(*) as total, 
                    SUM(CASE WHEN status = "COMPLETED" THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = "CANCELLED" THEN 1 ELSE 0 END) as cancelled,
                    SUM(CASE WHEN status = "NO_SHOW" THEN 1 ELSE 0 END) as no_show')
                ->groupBy('reservation_date')
                ->orderBy('reservation_date')
                ->get()
                ->map(function ($item) {
                    return [
                        'date' => $item->reservation_date,
                        'total' => $item->total,
                        'completed' => $item->completed,
                        'cancelled' => $item->cancelled,
                        'no_show' => $item->no_show,
                        'completion_rate' => $item->total > 0 ? round(($item->completed / $item->total) * 100, 2) : 0,
                        'cancellation_rate' => $item->total > 0 ? round(($item->cancelled / $item->total) * 100, 2) : 0
                    ];
                });

            // Peak booking hours
            $peakHours = DB::table('reservations')
                ->selectRaw('HOUR(start_time) as hour, COUNT(*) as count')
                ->where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->groupBy('hour')
                ->orderByDesc('count')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'hour' => $item->hour . ':00',
                        'bookings' => $item->count
                    ];
                });

            Log::info('Booking analytics retrieved for salon owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Analyse des réservations récupérée avec succès',
                'data' => [
                    'period' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ],
                    'summary' => [
                        'total_bookings' => $totalBookings,
                        'completed' => $completedBookings,
                        'cancelled' => $cancelledBookings,
                        'no_show' => $noShowBookings,
                        'completion_rate' => $totalBookings > 0 
                            ? round(($completedBookings / $totalBookings) * 100, 2)
                            : 0,
                        'cancellation_rate' => $totalBookings > 0 
                            ? round(($cancelledBookings / $totalBookings) * 100, 2)
                            : 0,
                        'no_show_rate' => $totalBookings > 0 
                            ? round(($noShowBookings / $totalBookings) * 100, 2)
                            : 0
                    ],
                    'bookings_by_status' => $bookingsByStatus,
                    'trends' => $bookingTrends,
                    'peak_hours' => $peakHours
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getBookingAnalytics: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'analyse des réservations',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Advanced Analytics - Detailed Client Analysis
     * 
     * @param AnalyticsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClientAnalytics(AnalyticsRequest $request)
    {
        try {
            // Step 1: User authenticated
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            Log::info('Client analytics - Step 1: User authenticated', [
                'user_id' => $user->id_user,
                'email' => $user->email
            ]);

            // Step 2: Salon found
            $salon = $this->getAuthenticatedSalon();
            
            if (!$salon) {
                Log::warning('Client analytics - Step 2: Salon not found', [
                    'user_id' => $user->id_user
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            Log::info('Client analytics - Step 2: Salon found', [
                'salon_id' => $salon->id_salon,
                'salon_name' => $salon->name
            ]);

            // Step 3: Determine date range
            $period = $request->input('period', 'month');
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            if ($period === 'custom' && $dateFrom && $dateTo) {
                $startDate = $dateFrom;
                $endDate = $dateTo;
            } elseif ($period === 'today') {
                $startDate = now()->format('Y-m-d');
                $endDate = now()->format('Y-m-d');
            } elseif ($period === 'week') {
                $startDate = now()->startOfWeek()->format('Y-m-d');
                $endDate = now()->endOfWeek()->format('Y-m-d');
            } elseif ($period === 'month') {
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->endOfMonth()->format('Y-m-d');
            } else {
                $startDate = now()->startOfYear()->format('Y-m-d');
                $endDate = now()->endOfYear()->format('Y-m-d');
            }

            Log::info('Client analytics - Step 3: Date range calculated', [
                'period' => $period,
                'start_date' => $startDate,
                'end_date' => $endDate
            ]);

            // Step 4: Count all clients
            $allClients = Reservation::where('id_salon', $salon->id_salon)
                ->distinct('id_client')
                ->count('id_client');

            Log::info('Client analytics - Step 4: All clients counted', [
                'total_clients' => $allClients
            ]);

            // Step 5: Count new clients in period
            $newClients = Reservation::where('id_salon', $salon->id_salon)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->distinct('id_client')
                ->count('id_client');

            Log::info('Client analytics - Step 5: New clients counted', [
                'new_clients' => $newClients
            ]);

            // Step 6: Top clients by bookings
            $topClients = Reservation::where('id_salon', $salon->id_salon)
                ->selectRaw('id_client, COUNT(*) as bookings, SUM(total_price) as total_spent')
                ->groupBy('id_client')
                ->orderByDesc('bookings')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    return [
                        'client_id' => $item->id_client,
                        'bookings' => $item->bookings,
                        'total_spent' => round($item->total_spent ?? 0, 2),
                        'average_spent' => round(($item->total_spent ?? 0) / $item->bookings, 2)
                    ];
                });

            Log::info('Client analytics - Step 6: Top clients retrieved', [
                'top_clients_count' => $topClients->count()
            ]);

            // Client retention
            $returningClients = Reservation::where('id_salon', $salon->id_salon)
                ->selectRaw('id_client')
                ->distinct('id_client')
                ->havingRaw('COUNT(*) > 1')
                ->count();

            $retentionRate = $allClients > 0 
                ? round(($returningClients / $allClients) * 100, 2)
                : 0;

            Log::info('Client analytics - Step 7: Retention calculated', [
                'returning_clients' => $returningClients,
                'retention_rate' => $retentionRate
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Analyse des clients récupérée avec succès',
                'data' => [
                    'period' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ],
                    'summary' => [
                        'total_clients' => $allClients,
                        'new_clients' => $newClients,
                        'returning_clients' => $returningClients,
                        'retention_rate' => $retentionRate
                    ],
                    'top_clients' => $topClients
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getClientAnalytics: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'analyse des clients',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'trace' => $e->getTraceAsString()
                ] : null,
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Advanced Analytics - Detailed Service Analysis
     * 
     * @param AnalyticsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getServiceAnalytics(AnalyticsRequest $request)
    {
        try {
            // Step 1: User authenticated
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            Log::info('Service analytics - Step 1: User authenticated', [
                'user_id' => $user->id_user,
                'email' => $user->email
            ]);

            // Step 2: Salon found
            $salon = $this->getAuthenticatedSalon();
            
            if (!$salon) {
                Log::warning('Service analytics - Step 2: Salon not found', [
                    'user_id' => $user->id_user
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            Log::info('Service analytics - Step 2: Salon found', [
                'salon_id' => $salon->id_salon,
                'salon_name' => $salon->name
            ]);

            // Step 3: Determine date range
            $period = $request->input('period', 'month');
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            if ($period === 'custom' && $dateFrom && $dateTo) {
                $startDate = $dateFrom;
                $endDate = $dateTo;
            } elseif ($period === 'today') {
                $startDate = now()->format('Y-m-d');
                $endDate = now()->format('Y-m-d');
            } elseif ($period === 'week') {
                $startDate = now()->startOfWeek()->format('Y-m-d');
                $endDate = now()->endOfWeek()->format('Y-m-d');
            } elseif ($period === 'month') {
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->endOfMonth()->format('Y-m-d');
            } else {
                $startDate = now()->startOfYear()->format('Y-m-d');
                $endDate = now()->endOfYear()->format('Y-m-d');
            }

            Log::info('Service analytics - Step 3: Date range calculated', [
                'period' => $period,
                'start_date' => $startDate,
                'end_date' => $endDate
            ]);

            // Step 4: Service analytics
            $serviceAnalytics = DB::table('reservations as r')
                ->join('reservation_service_items as rsi', 'r.id_reservation', '=', 'rsi.id_reservation')
                ->join('services as s', 'rsi.id_service', '=', 's.id_service')
                ->selectRaw('s.id_service, s.name as service_name, s.price, COUNT(*) as bookings, SUM(r.total_price) as total_revenue, AVG(r.total_price) as avg_booking_value')
                ->where('r.id_salon', $salon->id_salon)
                ->whereBetween('r.reservation_date', [$startDate, $endDate])
                ->where('r.status', 'COMPLETED')
                ->groupBy('s.id_service', 's.name', 's.price')
                ->orderByDesc('bookings')
                ->get()
                ->map(function ($item) {
                    return [
                        'service_id' => $item->id_service,
                        'service_name' => $item->service_name,
                        'base_price' => round($item->price, 2),
                        'bookings' => $item->bookings,
                        'total_revenue' => round($item->total_revenue ?? 0, 2),
                        'average_booking_value' => round($item->avg_booking_value ?? 0, 2)
                    ];
                });

            Log::info('Service analytics - Step 4: Service analytics retrieved', [
                'services_count' => $serviceAnalytics->count()
            ]);

            // Step 5: Total services bookings
            $totalServiceBookings = DB::table('reservations as r')
                ->join('reservation_service_items as rsi', 'r.id_reservation', '=', 'rsi.id_reservation')
                ->where('r.id_salon', $salon->id_salon)
                ->whereBetween('r.reservation_date', [$startDate, $endDate])
                ->where('r.status', 'COMPLETED')
                ->count();

            Log::info('Service analytics - Step 5: Total bookings counted', [
                'total_bookings' => $totalServiceBookings
            ]);

            // Step 6: Total services revenue
            $totalServiceRevenue = DB::table('reservations as r')
                ->join('reservation_service_items as rsi', 'r.id_reservation', '=', 'rsi.id_reservation')
                ->where('r.id_salon', $salon->id_salon)
                ->whereBetween('r.reservation_date', [$startDate, $endDate])
                ->where('r.status', 'COMPLETED')
                ->sum('r.total_price');

            Log::info('Service analytics - Step 6: Total revenue calculated', [
                'total_revenue' => $totalServiceRevenue
            ]);

            Log::info('Service analytics retrieved for salon owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Analyse des services récupérée avec succès',
                'data' => [
                    'period' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ],
                    'summary' => [
                        'total_bookings' => $totalServiceBookings,
                        'total_revenue' => round($totalServiceRevenue ?? 0, 2),
                        'average_booking_value' => $totalServiceBookings > 0 
                            ? round(($totalServiceRevenue ?? 0) / $totalServiceBookings, 2)
                            : 0
                    ],
                    'services' => $serviceAnalytics
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getServiceAnalytics: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'analyse des services',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'trace' => $e->getTraceAsString()
                ] : null,
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Advanced Analytics - Staff Performance Metrics
     * 
     * @param StaffPerformanceRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStaffPerformance(StaffPerformanceRequest $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            $salon = $this->getAuthenticatedSalon();
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Determine date range
            $period = $request->input('period', 'month');
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            if ($period === 'custom' && $dateFrom && $dateTo) {
                $startDate = $dateFrom;
                $endDate = $dateTo;
            } elseif ($period === 'week') {
                $startDate = now()->startOfWeek()->format('Y-m-d');
                $endDate = now()->endOfWeek()->format('Y-m-d');
            } elseif ($period === 'month') {
                $startDate = now()->startOfMonth()->format('Y-m-d');
                $endDate = now()->endOfMonth()->format('Y-m-d');
            } elseif ($period === 'year') {
                $startDate = now()->startOfYear()->format('Y-m-d');
                $endDate = now()->endOfYear()->format('Y-m-d');
            } else {
                $startDate = null;
                $endDate = null;
            }

            // Get barber status filter
            $barberStatus = $request->input('barber_status', 'all');
            $sortBy = $request->input('sort_by', 'revenue');
            $order = $request->input('order', 'desc');

            // Get barbers
            $barbersQuery = Barber::where('id_salon', $salon->id_salon);
            
            if ($barberStatus !== 'all') {
                $barbersQuery->where('status', $barberStatus);
            }

            $barbers = $barbersQuery->with('user')->get();

            // Calculate performance metrics for each barber
            $staffPerformance = $barbers->map(function ($barber) use ($startDate, $endDate) {
                $query = Reservation::whereHas('services', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                });

                if ($startDate && $endDate) {
                    $query->whereBetween('reservation_date', [$startDate, $endDate]);
                }

                $totalBookings = $query->count();
                $completedBookings = (clone $query)->where('status', 'COMPLETED')->count();
                $cancelledBookings = (clone $query)->where('status', 'CANCELLED')->count();
                $noShowBookings = (clone $query)->where('status', 'NO_SHOW')->count();

                $totalRevenue = DB::table('reservations as r')
                    ->join('reservation_service_items as rsi', 'r.id_reservation', '=', 'rsi.id_reservation')
                    ->where('rsi.id_barber', $barber->id_barber)
                    ->where('r.status', 'COMPLETED');

                if ($startDate && $endDate) {
                    $totalRevenue->whereBetween('r.reservation_date', [$startDate, $endDate]);
                }

                $totalRevenue = $totalRevenue->sum('r.total_price');

                $uniqueClients = Reservation::whereHas('services', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })->distinct('id_client')->count('id_client');

                if ($startDate && $endDate) {
                    $uniqueClients = Reservation::whereHas('services', function ($q) use ($barber) {
                        $q->where('id_barber', $barber->id_barber);
                    })->whereBetween('reservation_date', [$startDate, $endDate])->distinct('id_client')->count('id_client');
                }

                return [
                    'id_barber' => $barber->id_barber,
                    'barber_name' => $barber->user->name,
                    'status' => $barber->status,
                    'rating' => round($barber->average_rating, 2),
                    'reviews' => $barber->number_of_reviews,
                    'total_bookings' => $totalBookings,
                    'completed_bookings' => $completedBookings,
                    'cancelled_bookings' => $cancelledBookings,
                    'no_show_bookings' => $noShowBookings,
                    'completion_rate' => $totalBookings > 0 
                        ? round(($completedBookings / $totalBookings) * 100, 2)
                        : 0,
                    'total_revenue' => round($totalRevenue ?? 0, 2),
                    'unique_clients' => $uniqueClients,
                    'average_booking_value' => $completedBookings > 0
                        ? round(($totalRevenue ?? 0) / $completedBookings, 2)
                        : 0
                ];
            });

            // Sort results
            if ($sortBy === 'revenue') {
                $staffPerformance = $staffPerformance->sortBy('total_revenue', SORT_REGULAR, $order === 'desc');
            } elseif ($sortBy === 'bookings') {
                $staffPerformance = $staffPerformance->sortBy('total_bookings', SORT_REGULAR, $order === 'desc');
            } elseif ($sortBy === 'rating') {
                $staffPerformance = $staffPerformance->sortBy('rating', SORT_REGULAR, $order === 'desc');
            } elseif ($sortBy === 'completion_rate') {
                $staffPerformance = $staffPerformance->sortBy('completion_rate', SORT_REGULAR, $order === 'desc');
            } elseif ($sortBy === 'clients_served') {
                $staffPerformance = $staffPerformance->sortBy('unique_clients', SORT_REGULAR, $order === 'desc');
            }

            $staffPerformance = $staffPerformance->values();

            Log::info('Staff performance analytics retrieved for salon owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'period' => $period
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Analyse de performance du personnel récupérée avec succès',
                'data' => [
                    'period' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'period_type' => $period
                    ],
                    'summary' => [
                        'total_staff' => $staffPerformance->count(),
                        'active_staff' => $staffPerformance->where('status', 'active')->count(),
                        'total_bookings' => $staffPerformance->sum('total_bookings'),
                        'total_revenue' => round($staffPerformance->sum('total_revenue'), 2),
                        'average_rating' => round($staffPerformance->avg('rating'), 2),
                        'average_completion_rate' => round($staffPerformance->avg('completion_rate'), 2)
                    ],
                    'staff' => $staffPerformance
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getStaffPerformance: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'analyse de performance du personnel',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }
}
