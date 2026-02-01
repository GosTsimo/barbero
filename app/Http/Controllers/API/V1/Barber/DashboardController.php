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
}
