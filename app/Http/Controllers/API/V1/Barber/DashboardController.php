<?php

namespace App\Http\Controllers\API\V1\Barber;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Barber\AnalyticsRequest;
use App\Models\Barber;
use App\Models\Reservation;
use App\Models\BarberEarning;
use App\Models\Review;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Get comprehensive dashboard statistics for a barber
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getDashboardStats(Request $request): JsonResponse
    {
        try {
            // Get authenticated user (barber)
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            // Find barber record for this user
            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            // Get date ranges for statistics
            $today = Carbon::today();
            $thisMonth = $today->copy()->startOfMonth();
            $thisYear = $today->copy()->startOfYear();
            $last30Days = $today->copy()->subDays(30);

            // ===== RESERVATIONS STATISTICS =====
            // Using reservation_service_items as join to get reservations for this barber
        
            // Today's reservations (with proper join)
            $todayReservations = DB::table('reservations')
                ->join('reservation_service_items', 'reservations.id_reservation', '=', 'reservation_service_items.id_reservation')
                ->where('reservation_service_items.id_barber', $barber->id_barber)
                ->whereDate('reservations.reservation_date', $today)
                ->select('reservations.*')
                ->get();

            $todayCount = $todayReservations->count();
            $todayRevenue = $todayReservations->sum('total_price');
            
            // Today's status breakdown
            $todayPending = $todayReservations->where('status', 'PENDING')->count();
            $todayConfirmed = $todayReservations->where('status', 'CONFIRMED')->count();
            $todayCompleted = $todayReservations->where('status', 'COMPLETED')->count();
            $todayCancelled = $todayReservations->where('status', 'CANCELLED')->count();

            // This month reservations
            $monthReservations = DB::table('reservations')
                ->join('reservation_service_items', 'reservations.id_reservation', '=', 'reservation_service_items.id_reservation')
                ->where('reservation_service_items.id_barber', $barber->id_barber)
                ->whereBetween('reservations.reservation_date', [$thisMonth->toDateString(), $today->toDateString()])
                ->select('reservations.*')
                ->get();

            $monthCount = $monthReservations->count();
            $monthRevenue = $monthReservations->sum('total_price');
            $monthCompleted = $monthReservations->where('status', 'COMPLETED')->count();

            // This year reservations
            $yearReservations = DB::table('reservations')
                ->join('reservation_service_items', 'reservations.id_reservation', '=', 'reservation_service_items.id_reservation')
                ->where('reservation_service_items.id_barber', $barber->id_barber)
                ->whereBetween('reservations.reservation_date', [$thisYear->toDateString(), $today->toDateString()])
                ->select('reservations.*')
                ->get();

            $yearCount = $yearReservations->count();
            $yearRevenue = $yearReservations->sum('total_price');

            // Upcoming reservations (next 7 days)
            $sevenDaysLater = $today->copy()->addDays(7);
            $upcomingReservations = DB::table('reservations')
                ->join('reservation_service_items', 'reservations.id_reservation', '=', 'reservation_service_items.id_reservation')
                ->where('reservation_service_items.id_barber', $barber->id_barber)
                ->whereBetween('reservations.reservation_date', [$today->toDateString(), $sevenDaysLater->toDateString()])
                ->where('reservations.status', '!=', 'CANCELLED')
                ->orderBy('reservations.reservation_date', 'asc')
                ->orderBy('reservations.start_time', 'asc')
                ->select('reservations.*')
                ->limit(5)
                ->get()
                ->map(function ($reservation) {
                    return [
                        'id_reservation' => $reservation->id_reservation,
                        'reservation_date' => $reservation->reservation_date,
                        'start_time' => $reservation->start_time,
                        'end_time' => $reservation->end_time,
                        'status' => $reservation->status,
                        'total_price' => $reservation->total_price,
                    ];
                });

            // ===== EARNINGS STATISTICS =====

            // This month earnings
            $monthEarnings = BarberEarning::where('id_barber', $barber->id_barber)
                ->whereBetween('created_at', [$thisMonth, $today->endOfDay()])
                ->get();

            $monthTotalEarned = $monthEarnings->sum('amount_earned');
            $monthEarningsCount = $monthEarnings->count();
            $monthEarningsPaid = $monthEarnings->where('status', 'paid')->sum('amount_earned');
            $monthEarningsPending = $monthEarnings->where('status', 'pending')->sum('amount_earned');

            // This year earnings
            $yearEarnings = BarberEarning::where('id_barber', $barber->id_barber)
                ->whereBetween('created_at', [$thisYear, $today->endOfDay()])
                ->get();

            $yearTotalEarned = $yearEarnings->sum('amount_earned');

            // Last 30 days earnings
            $thirtyDaysEarnings = BarberEarning::where('id_barber', $barber->id_barber)
                ->whereBetween('created_at', [$last30Days, $today->endOfDay()])
                ->get();

            $thirtyDaysTotalEarned = $thirtyDaysEarnings->sum('amount_earned');

            // ===== REVIEWS & RATINGS =====

            $reviews = Review::where('id_barber', $barber->id_barber)
                ->whereNotNull('id_review')
                ->get();

            $reviewsCount = $reviews->count();
            $averageRating = $reviews->avg('note') ?? 0;
            $fiveStarReviews = $reviews->where('note', 5)->count();
            $fourStarReviews = $reviews->where('note', 4)->count();
            $threeStarReviews = $reviews->where('note', 3)->count();
            $twoStarReviews = $reviews->where('note', 2)->count();
            $oneStarReviews = $reviews->where('note', 1)->count();

            // Recent reviews (last 5)
            $recentReviews = $reviews->sortByDesc('created_at')
                ->take(5)
                ->map(function ($review) {
                    return [
                        'id_review' => $review->id_review,
                        'rating' => $review->note,
                        'comment' => $review->comment,
                        'created_at' => $review->created_at->format('Y-m-d H:i:s'),
                    ];
                });

            // ===== CANCELLATION RATE =====

            $cancelledCount = $yearReservations->where('status', 'CANCELLED')->count();
            $cancellationRate = $yearCount > 0 ? round(($cancelledCount / $yearCount) * 100, 2) : 0;

            // ===== NO-SHOW RATE =====

            $noShowCount = $yearReservations->where('no_show', 1)->count();
            $noShowRate = $yearCount > 0 ? round(($noShowCount / $yearCount) * 100, 2) : 0;

            // ===== COMPLETION RATE =====

            $completionRate = $monthCount > 0 ? round(($monthCompleted / $monthCount) * 100, 2) : 0;

            // ===== BUILD RESPONSE =====

            $stats = [
                'barber_info' => [
                    'id_barber' => $barber->id_barber,
                    'id_salon' => $barber->id_salon,
                    'average_rating' => round($barber->average_rating, 2),
                    'number_of_reviews' => $barber->number_of_reviews,
                    'status' => $barber->status,
                    'years_of_experience' => $barber->years_of_experience,
                ],
                'today' => [
                    'total_reservations' => $todayCount,
                    'total_revenue' => round($todayRevenue, 2),
                    'reservations_breakdown' => [
                        'pending' => $todayPending,
                        'confirmed' => $todayConfirmed,
                        'completed' => $todayCompleted,
                        'cancelled' => $todayCancelled,
                    ],
                ],
                'this_month' => [
                    'total_reservations' => $monthCount,
                    'total_revenue' => round($monthRevenue, 2),
                    'completed_reservations' => $monthCompleted,
                    'earnings' => [
                        'total_earned' => round($monthTotalEarned, 2),
                        'paid' => round($monthEarningsPaid, 2),
                        'pending' => round($monthEarningsPending, 2),
                        'earnings_count' => $monthEarningsCount,
                    ],
                ],
                'this_year' => [
                    'total_reservations' => $yearCount,
                    'total_revenue' => round($yearRevenue, 2),
                    'total_earnings' => round($yearTotalEarned, 2),
                ],
                'last_30_days' => [
                    'total_earnings' => round($thirtyDaysTotalEarned, 2),
                ],
                'upcoming_reservations' => [
                    'count' => $upcomingReservations->count(),
                    'reservations' => $upcomingReservations,
                ],
                'reviews' => [
                    'total_reviews' => $reviewsCount,
                    'average_rating' => round($averageRating, 2),
                    'rating_breakdown' => [
                        'five_stars' => $fiveStarReviews,
                        'four_stars' => $fourStarReviews,
                        'three_stars' => $threeStarReviews,
                        'two_stars' => $twoStarReviews,
                        'one_star' => $oneStarReviews,
                    ],
                    'recent_reviews' => $recentReviews,
                ],
                'performance_metrics' => [
                    'cancellation_rate' => $cancellationRate . '%',
                    'no_show_rate' => $noShowRate . '%',
                    'completion_rate' => $completionRate . '%',
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Statistiques du tableau de bord récupérées avec succès.',
                'data' => $stats,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching barber dashboard stats: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTrace(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques.',
                'data' => null,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get today overview with quick stats
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getTodayOverview(Request $request): JsonResponse
    {
        try {
            // Get authenticated user (barber)
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            // Find barber record for this user
            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            $today = Carbon::today();

            // Today's reservations
            $todayReservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereDate('reservation_date', $today)
                ->get();

            $overview = [
                'date' => $today->format('Y-m-d'),
                'total_reservations' => $todayReservations->count(),
                'revenue' => round($todayReservations->sum('total_price'), 2),
                'completed' => $todayReservations->where('status', 'completed')->count(),
                'pending' => $todayReservations->where('status', 'pending')->count(),
                'confirmed' => $todayReservations->where('status', 'confirmed')->count(),
                'cancelled' => $todayReservations->where('status', 'cancelled')->count(),
                'next_appointment' => $todayReservations
                    ->where('status', '!=', 'cancelled')
                    ->sortBy('start_time')
                    ->first()
                    ? [
                        'client_name' => optional($todayReservations->sortBy('start_time')->first()?->client)->prenom . ' ' . optional($todayReservations->sortBy('start_time')->first()?->client)->nom,
                        'start_time' => $todayReservations->sortBy('start_time')->first()?->start_time,
                        'duration_minutes' => $todayReservations->sortBy('start_time')->first() 
                            ? \Carbon\Carbon::createFromFormat('H:i:s', $todayReservations->sortBy('start_time')->first()->end_time)
                                ->diffInMinutes(\Carbon\Carbon::createFromFormat('H:i:s', $todayReservations->sortBy('start_time')->first()->start_time))
                            : null,
                    ]
                    : null,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Aperçu du jour récupéré avec succès.',
                'data' => $overview,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching today overview: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'aperçu du jour.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Get weekly statistics
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getWeeklyStats(Request $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            $today = Carbon::today();
            $startOfWeek = $today->copy()->startOfWeek();
            $endOfWeek = $today->copy()->endOfWeek();

            // Weekly data by day
            $weeklyData = [];
            $totalRevenue = 0;
            $totalReservations = 0;
            $totalCompleted = 0;

            for ($i = 0; $i < 7; $i++) {
                $date = $startOfWeek->copy()->addDays($i);
                $reservations = Reservation::where('id_barber', $barber->id_barber)
                    ->whereDate('reservation_date', $date)
                    ->get();

                $dayRevenue = $reservations->sum('total_price');
                $completed = $reservations->where('status', 'completed')->count();

                $totalRevenue += $dayRevenue;
                $totalReservations += $reservations->count();
                $totalCompleted += $completed;

                $weeklyData[] = [
                    'date' => $date->format('Y-m-d'),
                    'day_name' => $date->format('l'),
                    'reservations' => $reservations->count(),
                    'revenue' => round($dayRevenue, 2),
                    'completed' => $completed,
                    'cancelled' => $reservations->where('status', 'cancelled')->count(),
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Statistiques hebdomadaires récupérées avec succès.',
                'data' => [
                    'period' => $startOfWeek->format('Y-m-d') . ' à ' . $endOfWeek->format('Y-m-d'),
                    'total_reservations' => $totalReservations,
                    'total_revenue' => round($totalRevenue, 2),
                    'total_completed' => $totalCompleted,
                    'daily_breakdown' => $weeklyData,
                ],
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching weekly stats: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques hebdomadaires.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Get monthly statistics
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getMonthlyStats(Request $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            $today = Carbon::today();
            $startOfMonth = $today->copy()->startOfMonth();
            $endOfMonth = $today->copy()->endOfMonth();

            // Monthly reservations
            $monthlyReservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereBetween('reservation_date', [$startOfMonth, $endOfMonth])
                ->get();

            // Monthly earnings
            $monthlyEarnings = BarberEarning::where('id_barber', $barber->id_barber)
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth->endOfDay()])
                ->get();

            $stats = [
                'period' => $startOfMonth->format('Y-m') . ' (' . $startOfMonth->format('F Y') . ')',
                'total_reservations' => $monthlyReservations->count(),
                'total_revenue' => round($monthlyReservations->sum('total_price'), 2),
                'completed_reservations' => $monthlyReservations->where('status', 'completed')->count(),
                'cancelled_reservations' => $monthlyReservations->where('status', 'cancelled')->count(),
                'pending_reservations' => $monthlyReservations->where('status', 'pending')->count(),
                'confirmed_reservations' => $monthlyReservations->where('status', 'confirmed')->count(),
                'earnings' => [
                    'total_earned' => round($monthlyEarnings->sum('amount_earned'), 2),
                    'paid' => round($monthlyEarnings->where('status', 'paid')->sum('amount_earned'), 2),
                    'pending' => round($monthlyEarnings->where('status', 'pending')->sum('amount_earned'), 2),
                    'earnings_count' => $monthlyEarnings->count(),
                ],
                'average_daily_revenue' => $monthlyReservations->count() > 0 
                    ? round($monthlyReservations->sum('total_price') / $today->daysInMonth, 2)
                    : 0,
                'completion_rate' => $monthlyReservations->count() > 0
                    ? round(($monthlyReservations->where('status', 'completed')->count() / $monthlyReservations->count()) * 100, 2) . '%'
                    : '0%',
            ];

            return response()->json([
                'success' => true,
                'message' => 'Statistiques mensuelles récupérées avec succès.',
                'data' => $stats,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching monthly stats: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques mensuelles.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Get performance metrics for barber
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getPerformanceMetrics(Request $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            $today = Carbon::today();
            $thisYear = $today->copy()->startOfYear();

            // All reservations for the year
            $yearReservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereBetween('reservation_date', [$thisYear, $today])
                ->get();

            // All reviews
            $reviews = Review::where('id_barber', $barber->id_barber)
                ->whereNotNull('id_review')
                ->get();

            // Calculate metrics
            $totalReservations = $yearReservations->count();
            $completedCount = $yearReservations->where('status', 'completed')->count();
            $cancelledCount = $yearReservations->where('status', 'cancelled')->count();

            // No-shows (cancelled within 24h)
            $noShowCount = $yearReservations
                ->where('status', 'cancelled')
                ->filter(function ($reservation) {
                    $hoursUntilReservation = $reservation->reservation_date->diffInHours(Carbon::now());
                    return $hoursUntilReservation <= 24 && $hoursUntilReservation >= 0;
                })
                ->count();

            // Average rating
            $averageRating = $reviews->avg('note') ?? 0;

            // Response time (if available)
            $avgResponseTime = $reviews->count() > 0 ? round($reviews->avg('note'), 2) : 0;

            $metrics = [
                'year' => $thisYear->year,
                'overview' => [
                    'total_reservations' => $totalReservations,
                    'completed_reservations' => $completedCount,
                    'cancelled_reservations' => $cancelledCount,
                    'total_reviews' => $reviews->count(),
                ],
                'rates' => [
                    'completion_rate' => $totalReservations > 0 
                        ? round(($completedCount / $totalReservations) * 100, 2) . '%'
                        : '0%',
                    'cancellation_rate' => $totalReservations > 0 
                        ? round(($cancelledCount / $totalReservations) * 100, 2) . '%'
                        : '0%',
                    'no_show_rate' => $totalReservations > 0 
                        ? round(($noShowCount / $totalReservations) * 100, 2) . '%'
                        : '0%',
                ],
                'ratings' => [
                    'average_rating' => round($averageRating, 2),
                    'rating_distribution' => [
                        'five_stars' => $reviews->where('note', 5)->count(),
                        'four_stars' => $reviews->where('note', 4)->count(),
                        'three_stars' => $reviews->where('note', 3)->count(),
                        'two_stars' => $reviews->where('note', 2)->count(),
                        'one_star' => $reviews->where('note', 1)->count(),
                    ],
                ],
                'reputation' => [
                    'status' => $barber->status,
                    'years_of_experience' => $barber->years_of_experience,
                    'commission_rate' => $barber->commission_rate,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Métriques de performance récupérées avec succès.',
                'data' => $metrics,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching performance metrics: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des métriques de performance.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Get revenue analytics with detailed breakdown
     * 
     * @param AnalyticsRequest $request
     * @return JsonResponse
     */
    public function getRevenueAnalytics(AnalyticsRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            // Déterminer les dates
            $period = $request->input('period', 'month');
            $groupBy = $request->input('group_by', 'day');
            $today = Carbon::today();

            if ($period === 'custom') {
                $startDate = Carbon::createFromFormat('Y-m-d', $request->input('start_date', $today->format('Y-m-d')));
                $endDate = Carbon::createFromFormat('Y-m-d', $request->input('end_date', $today->format('Y-m-d')));
            } else {
                switch ($period) {
                    case 'week':
                        $startDate = $today->copy()->startOfWeek();
                        $endDate = $today->copy()->endOfWeek();
                        break;
                    case 'quarter':
                        $startDate = $today->copy()->startOfQuarter();
                        $endDate = $today->copy()->endOfQuarter();
                        break;
                    case 'year':
                        $startDate = $today->copy()->startOfYear();
                        $endDate = $today->copy()->endOfYear();
                        break;
                    case 'month':
                    default:
                        $startDate = $today->copy()->startOfMonth();
                        $endDate = $today->copy()->endOfMonth();
                }
            }

            // Récupérer les réservations
            $reservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->get();

            // Analyser par service
            $revenueByService = [];
            foreach ($reservations as $reservation) {
                $services = $reservation->services ?? collect();
                foreach ($services as $service) {
                    $serviceName = $service->name ?? 'Unknown';
                    if (!isset($revenueByService[$serviceName])) {
                        $revenueByService[$serviceName] = [
                            'service_name' => $serviceName,
                            'total_revenue' => 0,
                            'count' => 0,
                            'average_price' => 0,
                        ];
                    }
                    $revenueByService[$serviceName]['total_revenue'] += $reservation->total_price;
                    $revenueByService[$serviceName]['count']++;
                }
            }

            // Calculer moyennes
            foreach ($revenueByService as &$service) {
                $service['total_revenue'] = round($service['total_revenue'], 2);
                $service['average_price'] = $service['count'] > 0 
                    ? round($service['total_revenue'] / $service['count'], 2)
                    : 0;
            }

            // Analyser par période (jour, semaine, mois)
            $revenueByPeriod = [];
            
            if ($groupBy === 'day') {
                $currentDate = $startDate->copy();
                while ($currentDate <= $endDate) {
                    $dayReservations = $reservations->filter(function ($res) use ($currentDate) {
                        return $res->reservation_date->format('Y-m-d') === $currentDate->format('Y-m-d');
                    });

                    $revenueByPeriod[] = [
                        'period' => $currentDate->format('Y-m-d'),
                        'day_name' => $currentDate->format('l'),
                        'revenue' => round($dayReservations->sum('total_price'), 2),
                        'reservations' => $dayReservations->count(),
                        'completed' => $dayReservations->where('status', 'completed')->count(),
                    ];

                    $currentDate->addDay();
                }
            }

            // Totaux généraux
            $totalRevenue = $reservations->sum('total_price');
            $completedRevenue = $reservations->where('status', 'completed')->sum('total_price');
            $cancelledRevenue = $reservations->where('status', 'cancelled')->sum('total_price');

            $analytics = [
                'period' => [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'type' => $period,
                    'group_by' => $groupBy,
                ],
                'summary' => [
                    'total_revenue' => round($totalRevenue, 2),
                    'completed_revenue' => round($completedRevenue, 2),
                    'cancelled_revenue' => round($cancelledRevenue, 2),
                    'total_reservations' => $reservations->count(),
                    'completed_reservations' => $reservations->where('status', 'completed')->count(),
                    'average_transaction' => $reservations->count() > 0
                        ? round($totalRevenue / $reservations->count(), 2)
                        : 0,
                ],
                'by_service' => array_values($revenueByService),
                'by_period' => $revenueByPeriod,
                'trend' => [
                    'highest_day' => $revenueByPeriod ? array_reduce($revenueByPeriod, function ($carry, $item) {
                        return $carry === null || $item['revenue'] > $carry['revenue'] ? $item : $carry;
                    }) : null,
                    'lowest_day' => $revenueByPeriod ? array_reduce($revenueByPeriod, function ($carry, $item) {
                        return $carry === null || $item['revenue'] < $carry['revenue'] ? $item : $carry;
                    }) : null,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Analyses de revenus récupérées avec succès.',
                'data' => $analytics,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching revenue analytics: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des analyses de revenus.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Get client analytics with detailed breakdown
     * 
     * @param AnalyticsRequest $request
     * @return JsonResponse
     */
    public function getClientAnalytics(AnalyticsRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            // Déterminer les dates
            $period = $request->input('period', 'month');
            $today = Carbon::today();

            if ($period === 'custom') {
                $startDate = Carbon::createFromFormat('Y-m-d', $request->input('start_date', $today->format('Y-m-d')));
                $endDate = Carbon::createFromFormat('Y-m-d', $request->input('end_date', $today->format('Y-m-d')));
            } else {
                switch ($period) {
                    case 'week':
                        $startDate = $today->copy()->startOfWeek();
                        $endDate = $today->copy()->endOfWeek();
                        break;
                    case 'quarter':
                        $startDate = $today->copy()->startOfQuarter();
                        $endDate = $today->copy()->endOfQuarter();
                        break;
                    case 'year':
                        $startDate = $today->copy()->startOfYear();
                        $endDate = $today->copy()->endOfYear();
                        break;
                    case 'month':
                    default:
                        $startDate = $today->copy()->startOfMonth();
                        $endDate = $today->copy()->endOfMonth();
                }
            }

            // Récupérer les réservations
            $reservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->with('client')
                ->get();

            // Analyser par client
            $clientAnalytics = [];
            $uniqueClients = $reservations->groupBy('id_client');

            foreach ($uniqueClients as $clientId => $clientReservations) {
                $client = $clientReservations->first()->client;
                $clientName = optional($client)->prenom . ' ' . optional($client)->nom;
                
                $reviews = Review::where('id_barber', $barber->id_barber)
                    ->where('id_client', $clientId)
                    ->get();

                $clientAnalytics[] = [
                    'client_id' => $clientId,
                    'client_name' => $clientName,
                    'total_visits' => $clientReservations->count(),
                    'completed_visits' => $clientReservations->where('status', 'completed')->count(),
                    'cancelled_visits' => $clientReservations->where('status', 'cancelled')->count(),
                    'total_spent' => round($clientReservations->sum('total_price'), 2),
                    'average_visit' => round($clientReservations->count() > 0 
                        ? $clientReservations->sum('total_price') / $clientReservations->count() 
                        : 0, 2),
                    'loyalty_score' => $clientReservations->where('status', 'completed')->count() * 10,
                    'reviews' => [
                        'count' => $reviews->count(),
                        'average_rating' => $reviews->count() > 0 ? round($reviews->avg('note'), 2) : 0,
                    ],
                    'last_visit' => $clientReservations->sortByDesc('reservation_date')->first()?->reservation_date->format('Y-m-d'),
                ];
            }

            // Trier par total dépensé
            usort($clientAnalytics, function ($a, $b) {
                return $b['total_spent'] <=> $a['total_spent'];
            });

            // Top clients
            $topClients = array_slice($clientAnalytics, 0, 10);

            // Statistiques générales
            $totalClients = count($clientAnalytics);
            $returningClients = count(array_filter($clientAnalytics, function ($client) {
                return $client['total_visits'] > 1;
            }));
            $newClients = $totalClients - $returningClients;

            $analytics = [
                'period' => [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'type' => $period,
                ],
                'summary' => [
                    'total_unique_clients' => $totalClients,
                    'new_clients' => $newClients,
                    'returning_clients' => $returningClients,
                    'returning_rate' => $totalClients > 0 
                        ? round(($returningClients / $totalClients) * 100, 2) . '%'
                        : '0%',
                    'total_visits' => $reservations->count(),
                    'average_visits_per_client' => $totalClients > 0
                        ? round($reservations->count() / $totalClients, 2)
                        : 0,
                    'total_revenue' => round($reservations->sum('total_price'), 2),
                    'average_client_value' => $totalClients > 0
                        ? round($reservations->sum('total_price') / $totalClients, 2)
                        : 0,
                ],
                'top_clients' => $topClients,
                'client_retention' => [
                    'one_time_clients' => count(array_filter($clientAnalytics, function ($client) {
                        return $client['total_visits'] === 1;
                    })),
                    'regular_clients' => count(array_filter($clientAnalytics, function ($client) {
                        return $client['total_visits'] >= 3;
                    })),
                    'vip_clients' => count(array_filter($clientAnalytics, function ($client) {
                        return $client['total_spent'] >= 200;
                    })),
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Analyses clients récupérées avec succès.',
                'data' => $analytics,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching client analytics: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des analyses clients.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Get service analytics with detailed breakdown
     * 
     * @param AnalyticsRequest $request
     * @return JsonResponse
     */
    public function getServiceAnalytics(AnalyticsRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            // Déterminer les dates
            $period = $request->input('period', 'month');
            $today = Carbon::today();

            if ($period === 'custom') {
                $startDate = Carbon::createFromFormat('Y-m-d', $request->input('start_date', $today->format('Y-m-d')));
                $endDate = Carbon::createFromFormat('Y-m-d', $request->input('end_date', $today->format('Y-m-d')));
            } else {
                switch ($period) {
                    case 'week':
                        $startDate = $today->copy()->startOfWeek();
                        $endDate = $today->copy()->endOfWeek();
                        break;
                    case 'quarter':
                        $startDate = $today->copy()->startOfQuarter();
                        $endDate = $today->copy()->endOfQuarter();
                        break;
                    case 'year':
                        $startDate = $today->copy()->startOfYear();
                        $endDate = $today->copy()->endOfYear();
                        break;
                    case 'month':
                    default:
                        $startDate = $today->copy()->startOfMonth();
                        $endDate = $today->copy()->endOfMonth();
                }
            }

            // Récupérer les réservations avec les services
            $reservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereBetween('reservation_date', [$startDate, $endDate])
                ->with('services')
                ->get();

            // Analyser par service
            $serviceAnalytics = [];
            $serviceDetailsMap = [];

            foreach ($reservations as $reservation) {
                $services = $reservation->services ?? collect();
                
                if ($services->isEmpty()) {
                    // Si pas de services attachés, utiliser le prix total comme service générique
                    if (!isset($serviceAnalytics['General'])) {
                        $serviceAnalytics['General'] = [
                            'service_name' => 'General',
                            'service_id' => null,
                            'total_bookings' => 0,
                            'completed_bookings' => 0,
                            'cancelled_bookings' => 0,
                            'total_revenue' => 0,
                            'average_price' => 0,
                            'average_duration' => 0,
                            'satisfaction_rating' => 0,
                        ];
                    }
                    $serviceAnalytics['General']['total_bookings']++;
                    if ($reservation->status === 'completed') {
                        $serviceAnalytics['General']['completed_bookings']++;
                    } else if ($reservation->status === 'cancelled') {
                        $serviceAnalytics['General']['cancelled_bookings']++;
                    }
                    $serviceAnalytics['General']['total_revenue'] += $reservation->total_price;
                } else {
                    foreach ($services as $service) {
                        $serviceKey = $service->id_service;
                        
                        if (!isset($serviceAnalytics[$serviceKey])) {
                            $serviceAnalytics[$serviceKey] = [
                                'service_name' => $service->name ?? 'Unknown',
                                'service_id' => $service->id_service,
                                'total_bookings' => 0,
                                'completed_bookings' => 0,
                                'cancelled_bookings' => 0,
                                'total_revenue' => 0,
                                'average_price' => $service->price ?? 0,
                                'average_duration' => $service->duration ?? 0,
                                'satisfaction_rating' => 0,
                            ];
                            $serviceDetailsMap[$serviceKey] = $service;
                        }
                        
                        $serviceAnalytics[$serviceKey]['total_bookings']++;
                        if ($reservation->status === 'completed') {
                            $serviceAnalytics[$serviceKey]['completed_bookings']++;
                        } else if ($reservation->status === 'cancelled') {
                            $serviceAnalytics[$serviceKey]['cancelled_bookings']++;
                        }
                        $serviceAnalytics[$serviceKey]['total_revenue'] += $reservation->total_price;
                    }
                }
            }

            // Calculer les moyennes et taux
            foreach ($serviceAnalytics as $key => &$service) {
                $service['total_revenue'] = round($service['total_revenue'], 2);
                $service['average_price'] = round($service['average_price'], 2);
                
                if ($service['total_bookings'] > 0) {
                    $service['completion_rate'] = round(($service['completed_bookings'] / $service['total_bookings']) * 100, 2) . '%';
                    $service['cancellation_rate'] = round(($service['cancelled_bookings'] / $service['total_bookings']) * 100, 2) . '%';
                    
                    // Satisfaction rating pour ce service
                    $serviceReviews = Review::where('id_barber', $barber->id_barber);
                    if ($service['service_id']) {
                        $serviceReviews = $serviceReviews->whereHas('services', function ($q) use ($service) {
                            $q->where('id_service', $service['service_id']);
                        });
                    }
                    $serviceReviews = $serviceReviews->get();
                    $service['satisfaction_rating'] = $serviceReviews->count() > 0 
                        ? round($serviceReviews->avg('note'), 2)
                        : 0;
                } else {
                    $service['completion_rate'] = '0%';
                    $service['cancellation_rate'] = '0%';
                    $service['satisfaction_rating'] = 0;
                }
            }

            // Trier par revenu total
            usort($serviceAnalytics, function ($a, $b) {
                return $b['total_revenue'] <=> $a['total_revenue'];
            });

            // Statistiques générales
            $totalBookings = array_sum(array_column($serviceAnalytics, 'total_bookings'));
            $totalRevenue = array_sum(array_column($serviceAnalytics, 'total_revenue'));
            $avgCompletionRate = $totalBookings > 0 
                ? round(array_sum(array_column($serviceAnalytics, 'completed_bookings')) / $totalBookings * 100, 2)
                : 0;

            $analytics = [
                'period' => [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'type' => $period,
                ],
                'summary' => [
                    'total_services_offered' => count($serviceAnalytics),
                    'total_bookings' => $totalBookings,
                    'total_revenue' => round($totalRevenue, 2),
                    'average_completion_rate' => $avgCompletionRate . '%',
                    'most_popular_service' => !empty($serviceAnalytics) ? $serviceAnalytics[0]['service_name'] : null,
                ],
                'services' => $serviceAnalytics,
                'insights' => [
                    'top_revenue_service' => !empty($serviceAnalytics) ? [
                        'name' => $serviceAnalytics[0]['service_name'],
                        'revenue' => $serviceAnalytics[0]['total_revenue'],
                        'bookings' => $serviceAnalytics[0]['total_bookings'],
                    ] : null,
                    'least_popular_service' => !empty($serviceAnalytics) ? [
                        'name' => end($serviceAnalytics)['service_name'],
                        'revenue' => end($serviceAnalytics)['total_revenue'],
                        'bookings' => end($serviceAnalytics)['total_bookings'],
                    ] : null,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Analyses des services récupérées avec succès.',
                'data' => $analytics,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching service analytics: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des analyses des services.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Get rating and reviews analytics
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getRatingAnalytics(Request $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'data' => null
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'data' => null
                ], 404);
            }

            // Récupérer toutes les évaluations
            $reviews = Review::where('id_barber', $barber->id_barber)
                ->whereNotNull('id_review')
                ->with('client')
                ->get();

            // Analyser par note
            $ratingDistribution = [
                5 => 0,
                4 => 0,
                3 => 0,
                2 => 0,
                1 => 0,
            ];

            $monthlyRatings = [];
            $averageRating = 0;
            $totalReviews = $reviews->count();

            if ($totalReviews > 0) {
                foreach ($reviews as $review) {
                    $rating = intval($review->note);
                    if (isset($ratingDistribution[$rating])) {
                        $ratingDistribution[$rating]++;
                    }

                    // Grouper par mois
                    $monthKey = $review->created_at->format('Y-m');
                    if (!isset($monthlyRatings[$monthKey])) {
                        $monthlyRatings[$monthKey] = [
                            'month' => $monthKey,
                            'average' => 0,
                            'count' => 0,
                            'sum' => 0,
                        ];
                    }
                    $monthlyRatings[$monthKey]['count']++;
                    $monthlyRatings[$monthKey]['sum'] += $review->note;
                }

                // Calculer les moyennes mensuelles
                foreach ($monthlyRatings as &$month) {
                    $month['average'] = round($month['sum'] / $month['count'], 2);
                }
                ksort($monthlyRatings);

                $averageRating = round($reviews->avg('note'), 2);
            }

            // Récent reviews
            $recentReviews = $reviews->sortByDesc('created_at')
                ->take(10)
                ->map(function ($review) {
                    return [
                        'id_review' => $review->id_review,
                        'client_name' => optional($review->client)->prenom . ' ' . optional($review->client)->nom,
                        'rating' => $review->note,
                        'comment' => $review->comment,
                        'created_at' => $review->created_at->format('Y-m-d H:i:s'),
                    ];
                })->values();

            // Sentiments
            $positiveReviews = $reviews->where('note', '>=', 4)->count();
            $neutralReviews = $reviews->where('note', '==', 3)->count();
            $negativeReviews = $reviews->where('note', '<', 3)->count();

            $analytics = [
                'overall_stats' => [
                    'total_reviews' => $totalReviews,
                    'average_rating' => $averageRating,
                    'rating_distribution' => [
                        '5_stars' => [
                            'count' => $ratingDistribution[5],
                            'percentage' => $totalReviews > 0 ? round(($ratingDistribution[5] / $totalReviews) * 100, 2) . '%' : '0%',
                        ],
                        '4_stars' => [
                            'count' => $ratingDistribution[4],
                            'percentage' => $totalReviews > 0 ? round(($ratingDistribution[4] / $totalReviews) * 100, 2) . '%' : '0%',
                        ],
                        '3_stars' => [
                            'count' => $ratingDistribution[3],
                            'percentage' => $totalReviews > 0 ? round(($ratingDistribution[3] / $totalReviews) * 100, 2) . '%' : '0%',
                        ],
                        '2_stars' => [
                            'count' => $ratingDistribution[2],
                            'percentage' => $totalReviews > 0 ? round(($ratingDistribution[2] / $totalReviews) * 100, 2) . '%' : '0%',
                        ],
                        '1_star' => [
                            'count' => $ratingDistribution[1],
                            'percentage' => $totalReviews > 0 ? round(($ratingDistribution[1] / $totalReviews) * 100, 2) . '%' : '0%',
                        ],
                    ],
                ],
                'sentiment_analysis' => [
                    'positive' => [
                        'count' => $positiveReviews,
                        'percentage' => $totalReviews > 0 ? round(($positiveReviews / $totalReviews) * 100, 2) . '%' : '0%',
                    ],
                    'neutral' => [
                        'count' => $neutralReviews,
                        'percentage' => $totalReviews > 0 ? round(($neutralReviews / $totalReviews) * 100, 2) . '%' : '0%',
                    ],
                    'negative' => [
                        'count' => $negativeReviews,
                        'percentage' => $totalReviews > 0 ? round(($negativeReviews / $totalReviews) * 100, 2) . '%' : '0%',
                    ],
                ],
                'monthly_trend' => array_values($monthlyRatings),
                'recent_reviews' => $recentReviews,
                'reputation_score' => [
                    'score' => round($averageRating * 20, 2), // Score 0-100
                    'level' => $averageRating >= 4.5 ? 'Excellent' : ($averageRating >= 4 ? 'Très bon' : ($averageRating >= 3 ? 'Bon' : ($averageRating >= 2 ? 'Acceptable' : 'À améliorer'))),
                    'recommendation' => $totalReviews > 0 ? round(($positiveReviews / $totalReviews) * 100, 2) . '%' : '0%',
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Analyses des évaluations récupérées avec succès.',
                'data' => $analytics,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching rating analytics: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des analyses des évaluations.',
                'data' => null,
            ], 500);
        }
    }

    /**
     * Assign services to authenticated barber
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function assignServices(Request $request): JsonResponse
    {
        try {
            // Get authenticated barber
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'error_code' => 'UNAUTHENTICATED',
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Validate services array
            $services = $request->input('service_ids', []);
            if (empty($services)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Au moins un service est requis',
                    'error_code' => 'VALIDATION_ERROR',
                ], 422);
            }

            // Verify all services exist and belong to the same salon
            $validServices = Service::whereIn('id_service', $services)
                ->where('id_salon', $barber->id_salon)
                ->pluck('id_service')
                ->toArray();

            if (count($validServices) !== count($services)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Un ou plusieurs services n\'existent pas ou n\'appartiennent pas à votre salon',
                    'error_code' => 'INVALID_SERVICES',
                ], 422);
            }

            // Get already assigned services to avoid duplicates
            $existingServices = $barber->services()->pluck('services.id_service')->toArray();
            $servicesToAdd = array_diff($validServices, $existingServices);

            if (empty($servicesToAdd)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Ces services sont déjà assignés à votre profil',
                    'data' => [
                        'barber_id' => $barber->id_barber,
                        'services' => $barber->services()->pluck('services.id_service')->toArray(),
                        'count' => $barber->services()->count(),
                    ],
                ], 200);
            }

            // Attach only new services (add without removing existing)
            $barber->services()->attach($servicesToAdd);

            \App\Models\ActivityLog::create([
                'log_name' => 'barber',
                'action' => 'attach_services',
                'description' => 'Services ajoutés au profil du coiffeur',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Barber',
                'subject_id' => $barber->id_barber,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Services assignés avec succès',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'services' => $barber->services()->pluck('services.id_service')->toArray(),
                    'count' => $barber->services()->count(),
                ],
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error assigning services to barber: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'assignation des services.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Remove service from authenticated barber
     * 
     * @param int $serviceId
     * @param Request $request
     * @return JsonResponse
     */
    public function unassignService($serviceId, Request $request): JsonResponse
    {
        try {
            // Get authenticated barber
            $user = auth('sanctum')->user() ?? $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentification requise.',
                    'error_code' => 'UNAUTHENTICATED',
                ], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé.',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Check if service is attached to barber
            $isAttached = $barber->services()->where('services.id_service', $serviceId)->exists();
            if (!$isAttached) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce service n\'est pas associé à votre profil',
                    'error_code' => 'SERVICE_NOT_ATTACHED',
                ], 404);
            }

            // Detach the service
            $barber->services()->detach($serviceId);

            \App\Models\ActivityLog::create([
                'log_name' => 'barber',
                'action' => 'detach_service',
                'description' => 'Service supprimé du profil du coiffeur (Service ID: ' . $serviceId . ')',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Barber',
                'subject_id' => $barber->id_barber,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service supprimé avec succès',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'service_id' => $serviceId,
                    'remaining_services' => $barber->services()->pluck('services.id_service')->toArray(),
                    'count' => $barber->services()->count(),
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Error unassigning service from barber: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du service.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Apply to become a staff member of a salon
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function applyToSalon(Request $request): JsonResponse
    {
        try {
            // Validate request
            $validated = $request->validate([
                'id_salon' => 'required|integer|exists:salons,id_salon',
                'role' => 'required|string|in:barber,manager,receptionist,accountant,admin',
                'commission_percentage' => 'nullable|numeric|min:0|max:100',
                'fixed_salary' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string|max:1000',
            ]);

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

            // Check if user already has a barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé. Veuillez d\'abord créer un profil barbier.',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Check if already a staff member of this salon
            $existingStaff = DB::table('salon_staff')
                ->where('salon_id', $validated['id_salon'])
                ->where('user_id', $user->id_user)
                ->first();

            if ($existingStaff) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous êtes déjà un membre du personnel de ce salon',
                    'data' => null,
                    'timestamp' => now()
                ], 422);
            }

            DB::beginTransaction();

            try {
                // Insert into salon_staff table
                $staffId = DB::table('salon_staff')->insertGetId([
                    'salon_id' => $validated['id_salon'],
                    'user_id' => $user->id_user,
                    'role' => $validated['role'] ?? 'barber',
                    'status' => 'active',
                    'start_date' => now()->format('Y-m-d'),
                    'commission_percentage' => $validated['commission_percentage'] ?? null,
                    'fixed_salary' => $validated['fixed_salary'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // If the user doesn't have a barber entry for this salon, create one
                if ($barber->id_salon !== $validated['id_salon']) {
                    // Create new barber entry for this salon
                    Barber::create([
                        'id_user' => $user->id_user,
                        'id_salon' => $validated['id_salon'],
                        'years_of_experience' => $barber->years_of_experience,
                        'biography' => $barber->biography,
                        'specialization' => $barber->specialization,
                        'status' => 'active',
                        'is_owner' => false,
                        'commission_rate' => $validated['commission_percentage'] ?? 70,
                    ]);
                }

                // Log activity
                Log::info('Barber applied to salon', [
                    'id_user' => $user->id_user,
                    'id_salon' => $validated['id_salon'],
                    'role' => $validated['role'] ?? 'barber',
                    'staff_id' => $staffId,
                ]);

                // Register in audit trail
                DB::table('audit_logs')->insert([
                    'id_user' => $user->id_user,
                    'table_name' => 'salon_staff',
                    'record_id' => $staffId,
                    'action' => 'create',
                    'new_values' => json_encode([
                        'salon_id' => $validated['id_salon'],
                        'role' => $validated['role'] ?? 'barber',
                        'status' => 'active',
                    ]),
                    'description' => 'Barbier ajouté au personnel du salon',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'created_at' => now()
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Candidature soumise avec succès',
                    'data' => [
                        'id_staff' => $staffId,
                        'id_salon' => $validated['id_salon'],
                        'role' => $validated['role'] ?? 'barber',
                        'status' => 'active',
                        'start_date' => now()->format('Y-m-d'),
                        'commission_percentage' => $validated['commission_percentage'] ?? null,
                        'fixed_salary' => $validated['fixed_salary'] ?? null,
                    ],
                    'timestamp' => now()
                ], 201);

            } catch (\Exception $innerException) {
                DB::rollBack();
                throw $innerException;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors(),
                'data' => null,
                'timestamp' => now()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error in applyToSalon: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la soumission de la candidature',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'file' => config('app.debug') ? $e->getFile() : null,
                'line' => config('app.debug') ? $e->getLine() : null,
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }
}

