<?php

namespace App\Http\Controllers\API\V1\Barber;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Reservation;
use App\Models\BarberEarning;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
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
            
            // Today's reservations
            $todayReservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereDate('reservation_date', $today)
                ->get();

            $todayCount = $todayReservations->count();
            $todayRevenue = $todayReservations->sum('total_price');
            
            // Today's status breakdown
            $todayPending = $todayReservations->where('status', 'pending')->count();
            $todayConfirmed = $todayReservations->where('status', 'confirmed')->count();
            $todayCompleted = $todayReservations->where('status', 'completed')->count();
            $todayCancelled = $todayReservations->where('status', 'cancelled')->count();

            // This month reservations
            $monthReservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereBetween('reservation_date', [$thisMonth, $today])
                ->get();

            $monthCount = $monthReservations->count();
            $monthRevenue = $monthReservations->sum('total_price');
            $monthCompleted = $monthReservations->where('status', 'completed')->count();

            // This year reservations
            $yearReservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereBetween('reservation_date', [$thisYear, $today])
                ->get();

            $yearCount = $yearReservations->count();
            $yearRevenue = $yearReservations->sum('total_price');

            // Upcoming reservations (next 7 days)
            $sevenDaysLater = $today->copy()->addDays(7);
            $upcomingReservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereBetween('reservation_date', [$today, $sevenDaysLater])
                ->where('status', '!=', 'cancelled')
                ->orderBy('reservation_date', 'asc')
                ->orderBy('start_time', 'asc')
                ->limit(5)
                ->get()
                ->map(function ($reservation) {
                    return [
                        'id_reservation' => $reservation->id_reservation,
                        'client_name' => optional($reservation->client)->prenom . ' ' . optional($reservation->client)->nom,
                        'reservation_date' => $reservation->reservation_date->format('Y-m-d'),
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
                        'client_name' => optional($review->client)->prenom . ' ' . optional($review->client)->nom,
                        'rating' => $review->note,
                        'comment' => $review->comment,
                        'created_at' => $review->created_at->format('Y-m-d H:i:s'),
                    ];
                });

            // ===== CANCELLATION RATE =====

            $cancelledCount = $yearReservations->where('status', 'cancelled')->count();
            $cancellationRate = $yearCount > 0 ? round(($cancelledCount / $yearCount) * 100, 2) : 0;

            // ===== NO-SHOW RATE =====

            // Count no-shows (cancelled within 24 hours of reservation)
            $noShowCount = Reservation::where('id_barber', $barber->id_barber)
                ->where('status', 'cancelled')
                ->whereBetween('created_at', [$thisYear, $today->endOfDay()])
                ->get()
                ->filter(function ($reservation) {
                    $hoursUntilReservation = $reservation->reservation_date->diffInHours(Carbon::now());
                    return $hoursUntilReservation <= 24 && $hoursUntilReservation >= 0;
                })
                ->count();

            $noShowRate = $yearCount > 0 ? round(($noShowCount / $yearCount) * 100, 2) : 0;

            // ===== COMPLETION RATE =====

            $completionRate = $yearCount > 0 ? round(($monthCompleted / $monthCount) * 100, 2) : 0;

            // ===== BUILD RESPONSE =====

            $stats = [
                'barber_info' => [
                    'id_barber' => $barber->id_barber,
                    'name' => optional($barber->user)->nom . ' ' . optional($barber->user)->prenom,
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
}
