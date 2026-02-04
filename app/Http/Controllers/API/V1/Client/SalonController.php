<?php

namespace App\Http\Controllers\API\V1\Client;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use App\Models\Service;
use App\Models\Barber;
use App\Models\Review;
use App\Models\ClientGallery;
use App\Models\BarberAvailability;
use App\Models\Reservation;
use App\Http\Requests\API\V1\ListSalonsRequest;
use App\Http\Requests\API\V1\SearchSalonsRequest;
use App\Http\Requests\API\V1\ListReviewsRequest;
use App\Http\Requests\API\V1\AvailabilityRequest;
use App\Http\Requests\API\V1\NearbyRequest;
use App\Http\Requests\API\V1\AddToFavoritesRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalonController extends Controller
{
    /**
     * Lister les salons avec filtres optionnels
     * 
     * @param ListSalonsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function listSalons(ListSalonsRequest $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 15);
            $sortBy = $request->input('sort_by', 'name');
            $order = $request->input('order', 'asc');

            // Construire la requête de base
            $query = Salon::where('is_active', true)
                ->where('status', 'APPROVED');

            // Filtrer par ville si fournie
            if ($request->has('city') && !empty($request->city)) {
                $query->where('city', 'LIKE', '%' . $request->city . '%');
            }

            // Filtrer par note minimale si fournie
            if ($request->has('min_rating') && is_numeric($request->min_rating)) {
                $query->where('rating', '>=', $request->min_rating);
            }

            // Filtrer par gamme de prix si fournie
            if ($request->has('price_range') && !empty($request->price_range)) {
                $query->where('price_range', $request->price_range);
            }

            // Filtrer par proximité géographique si coordonnées fournies
            if ($request->has('latitude') && $request->has('longitude') && $request->has('radius_km')) {
                $latitude = $request->latitude;
                $longitude = $request->longitude;
                $radiusKm = $request->radius_km;

                // Utiliser la formule de Haversine pour calculer la distance
                $query->selectRaw(
                    "*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance",
                    [$latitude, $longitude, $latitude]
                )
                ->havingRaw("distance <= ?", [$radiusKm]);

                // Trier par distance si demandé
                if ($sortBy === 'distance') {
                    $query->orderByRaw("distance asc");
                    $sortBy = null; // Éviter le tri supplémentaire
                }
            }

            // Appliquer le tri
            if ($sortBy) {
                switch ($sortBy) {
                    case 'name':
                        $query->orderBy('name', $order);
                        break;
                    case 'rating':
                        $query->orderBy('rating', $order === 'asc' ? 'asc' : 'desc');
                        break;
                    case 'newest':
                        $query->orderBy('created_at', $order === 'asc' ? 'asc' : 'desc');
                        break;
                    default:
                        $query->orderBy('name', 'asc');
                }
            }

            // Paginer les résultats
            $salons = $query->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'message' => 'Salons récupérés avec succès',
                'data' => $salons->map(function ($salon) {
                    return $this->formatSalon($salon);
                })->toArray(),
                'pagination' => [
                    'total' => $salons->total(),
                    'per_page' => $salons->perPage(),
                    'current_page' => $salons->currentPage(),
                    'last_page' => $salons->lastPage(),
                    'from' => $salons->firstItem(),
                    'to' => $salons->lastItem(),
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('List salons error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des salons',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rechercher des salons par terme
     * 
     * @param SearchSalonsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchSalons(SearchSalonsRequest $request)
    {
        try {
            $searchTerm = $request->input('q');
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 15);

            // Construire la requête de base
            $query = Salon::where('is_active', true)
                ->where('status', 'APPROVED');
            
            // Ajouter la recherche si fournie
            if (!empty($searchTerm)) {
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                        ->orWhere('description', 'LIKE', '%' . $searchTerm . '%')
                        ->orWhere('city', 'LIKE', '%' . $searchTerm . '%')
                        ->orWhere('address', 'LIKE', '%' . $searchTerm . '%');
                });
            }

            // Filtrer par note minimale si fournie
            if ($request->has('min_rating') && is_numeric($request->min_rating)) {
                $query->where('rating', '>=', $request->min_rating);
            }

            // Filtrer par gamme de prix si fournie
            if ($request->has('price_range') && !empty($request->price_range)) {
                $query->where('price_range', $request->price_range);
            }

            // Filtrer par proximité géographique si coordonnées fournies
            if ($request->has('latitude') && $request->has('longitude') && $request->has('radius_km')) {
                $latitude = $request->latitude;
                $longitude = $request->longitude;
                $radiusKm = $request->radius_km;

                // Utiliser la formule de Haversine pour calculer la distance
                $query->selectRaw(
                    "*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance",
                    [$latitude, $longitude, $latitude]
                )
                ->havingRaw("distance <= ?", [$radiusKm])
                ->orderByRaw("distance asc");
            } else {
                // Trier par pertinence (rating par défaut)
                $query->orderBy('rating', 'desc');
            }

            // Paginer les résultats
            $salons = $query->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'message' => 'Recherche effectuée avec succès',
                'data' => $salons->map(function ($salon) {
                    return $this->formatSalon($salon);
                })->toArray(),
                'pagination' => [
                    'total' => $salons->total(),
                    'per_page' => $salons->perPage(),
                    'current_page' => $salons->currentPage(),
                    'last_page' => $salons->lastPage(),
                    'from' => $salons->firstItem(),
                    'to' => $salons->lastItem(),
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Search salons error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche de salons',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Formater les données du salon pour la réponse
     * 
     * @param Salon $salon
     * @return array
     */
    private function formatSalon(Salon $salon): array
    {
        return [
            'id' => $salon->id_salon,
            'name' => $salon->name,
            'description' => $salon->description,
            'logo_url' => $salon->logo_url,
            'address' => $salon->address,
            'city' => $salon->city,
            'postal_code' => $salon->postal_code,
            'latitude' => $salon->latitude,
            'longitude' => $salon->longitude,
            'phone' => $salon->phone,
            'email' => $salon->email,
            'website' => $salon->website,
            'currency' => $salon->currency,
            'rating' => $salon->rating,
            'total_reviews' => $salon->total_reviews,
            'price_range' => $salon->price_range,
            'capacity' => $salon->capacity,
            'distance' => isset($salon->distance) ? round($salon->distance, 2) : null,
            'is_active' => $salon->is_active,
            'created_at' => $salon->created_at,
            'updated_at' => $salon->updated_at,
        ];
    }

    /**
     * Obtenir les détails complets d'un salon
     * 
     * @param int $salonId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSalonDetails($salonId)
    {
        try {
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Détails du salon récupérés avec succès',
                'data' => $this->formatSalon($salon)
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get salon details error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des détails du salon',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les services d'un salon
     * 
     * @param int $salonId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSalonServices($salonId)
    {
        try {
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé'
                ], 404);
            }

            $services = Service::where('id_salon', $salonId)
                ->where('is_active', true)
                ->with('service_category')
                ->orderBy('popularity_score', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Services du salon récupérés avec succès',
                'data' => $services->map(function ($service) {
                    return [
                        'id' => $service->id_service,
                        'name' => $service->name,
                        'description' => $service->description,
                        'duration' => $service->duration,
                        'price' => $service->price,
                        'gender_target' => $service->gender_target,
                        'skill_level_required' => $service->skill_level_required,
                        'category' => $service->service_category ? [
                            'id' => $service->service_category->id_category,
                            'name' => $service->service_category->name,
                        ] : null,
                        'popularity_score' => $service->popularity_score,
                    ];
                })->toArray()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get salon services error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des services',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les barbiers d'un salon
     * 
     * @param int $salonId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSalonBarbers($salonId)
    {
        try {
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé'
                ], 404);
            }

            $barbers = Barber::where('id_salon', $salonId)
                ->where('status', 'active')
                ->with('user', 'services')
                ->orderBy('average_rating', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Barbiers du salon récupérés avec succès',
                'data' => $barbers->map(function ($barber) {
                    return [
                        'id' => $barber->id_barber,
                        'name' => $barber->user ? $barber->user->name : 'N/A',
                        'biography' => $barber->biography,
                        'specialization' => $barber->specialization,
                        'years_of_experience' => $barber->years_of_experience,
                        'average_rating' => $barber->average_rating,
                        'number_of_reviews' => $barber->number_of_reviews,
                        'is_owner' => $barber->is_owner,
                        'walk_in_enabled' => $barber->walk_in_enabled,
                        'services_count' => $barber->services->count(),
                    ];
                })->toArray()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get salon barbers error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des barbiers',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les avis d'un salon
     * 
     * @param int $salonId
     * @param ListReviewsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSalonReviews($salonId, ListReviewsRequest $request)
    {
        try {
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé'
                ], 404);
            }

            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 15);
            $sortBy = $request->input('sort_by', 'newest');

            // Construire la requête
            $query = Review::where('id_salon', $salonId)
                ->where('is_visible', true)
                ->with('client', 'barber', 'review_photos');

            // Filtrer par note si fournie
            if ($request->has('min_rating') && is_numeric($request->min_rating)) {
                $query->where('rating', '>=', $request->min_rating);
            }
            if ($request->has('max_rating') && is_numeric($request->max_rating)) {
                $query->where('rating', '<=', $request->max_rating);
            }

            // Filtrer par avis vérifiés
            if ($request->has('verified_only') && $request->verified_only) {
                $query->where('is_verified', true);
            }

            // Appliquer le tri
            switch ($sortBy) {
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'rating_high':
                    $query->orderBy('rating', 'desc');
                    break;
                case 'rating_low':
                    $query->orderBy('rating', 'asc');
                    break;
                case 'helpful':
                    $query->orderBy('helpful_count', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }

            // Paginer
            $reviews = $query->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'message' => 'Avis du salon récupérés avec succès',
                'data' => $reviews->map(function ($review) {
                    return [
                        'id' => $review->id_review,
                        'rating' => $review->rating,
                        'service_rating' => $review->service_rating,
                        'cleanliness_rating' => $review->cleanliness_rating,
                        'ambiance_rating' => $review->ambiance_rating,
                        'staff_rating' => $review->staff_rating,
                        'comment' => $review->comment,
                        'is_verified' => $review->is_verified,
                        'helpful_count' => $review->helpful_count,
                        'client_name' => $review->client ? ($review->client->isGuest() ? 'Guest' : ($review->client->user ? $review->client->user->name : 'N/A')) : 'N/A',
                        'barber_name' => $review->barber ? $review->barber->user->name : null,
                        'photos' => $review->review_photos->map(fn($photo) => [
                            'url' => $photo->photo_url,
                            'caption' => $photo->caption,
                        ])->toArray(),
                        'created_at' => $review->created_at,
                    ];
                })->toArray(),
                'pagination' => [
                    'total' => $reviews->total(),
                    'per_page' => $reviews->perPage(),
                    'current_page' => $reviews->currentPage(),
                    'last_page' => $reviews->lastPage(),
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get salon reviews error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des avis',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir le portfolio (galerie) d'un salon
     * 
     * @param int $salonId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSalonPortfolio($salonId)
    {
        try {
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé'
                ], 404);
            }

            $portfolio = ClientGallery::whereHas('client', function ($q) use ($salonId) {
                $q->whereHas('reservations', function ($q2) use ($salonId) {
                    $q2->where('id_salon', $salonId);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

            return response()->json([
                'success' => true,
                'message' => 'Portfolio du salon récupéré avec succès',
                'data' => $portfolio->map(function ($item) {
                    return [
                        'id' => $item->id_gallery,
                        'image_url' => $item->image_url,
                        'title' => $item->title,
                        'description' => $item->description,
                        'created_at' => $item->created_at,
                    ];
                })->toArray()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get salon portfolio error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du portfolio',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir la disponibilité d'un salon
     * 
     * @param int $salonId
     * @param AvailabilityRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSalonAvailability($salonId, AvailabilityRequest $request)
    {
        try {
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé'
                ], 404);
            }

            $date = $request->input('date');
            $barberId = $request->input('barber_id');
            $serviceId = $request->input('service_id');
            $durationMinutes = $request->input('duration_minutes', 30);

            // Récupérer les disponibilités
            $query = BarberAvailability::where('id_salon', $salonId)
                ->whereDate('available_date', $date);

            if ($barberId) {
                $query->where('id_barber', $barberId);
            }

            $availabilities = $query->orderBy('start_time', 'asc')->get();

            if ($availabilities->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucune disponibilité trouvée pour cette date',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Disponibilités du salon récupérées avec succès',
                'data' => $availabilities->map(function ($availability) {
                    return [
                        'barber_id' => $availability->id_barber,
                        'barber_name' => $availability->barber ? $availability->barber->user->name : 'N/A',
                        'date' => $availability->available_date,
                        'start_time' => $availability->start_time,
                        'end_time' => $availability->end_time,
                        'is_available' => $availability->is_available,
                    ];
                })->toArray()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get salon availability error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la disponibilité',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les salons à proximité basés sur les coordonnées GPS
     * 
     * @param NearbyRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNearbySalons(NearbyRequest $request)
    {
        try {
            $latitude = $request->input('latitude');
            $longitude = $request->input('longitude');
            $radiusKm = $request->input('radius_km', 10);
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 15);
            $sortBy = $request->input('sort_by', 'distance');

            // Construire la requête avec calcul de distance
            $query = Salon::where('is_active', true)
                ->where('status', 'APPROVED')
                ->selectRaw(
                    "*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance",
                    [$latitude, $longitude, $latitude]
                )
                ->havingRaw("distance <= ?", [$radiusKm]);

            // Filtrer par note minimale si fournie
            if ($request->has('min_rating') && is_numeric($request->min_rating)) {
                $query->where('rating', '>=', $request->min_rating);
            }

            // Filtrer par gamme de prix si fournie
            if ($request->has('price_range') && !empty($request->price_range)) {
                $query->where('price_range', $request->price_range);
            }

            // Appliquer le tri
            switch ($sortBy) {
                case 'rating':
                    $query->orderBy('rating', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'distance':
                default:
                    $query->orderByRaw("distance asc");
            }

            // Paginer les résultats
            $salons = $query->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'message' => 'Salons à proximité récupérés avec succès',
                'data' => $salons->map(function ($salon) {
                    $formatted = $this->formatSalon($salon);
                    $formatted['distance'] = isset($salon->distance) ? round($salon->distance, 2) : null;
                    return $formatted;
                })->toArray(),
                'pagination' => [
                    'total' => $salons->total(),
                    'per_page' => $salons->perPage(),
                    'current_page' => $salons->currentPage(),
                    'last_page' => $salons->lastPage(),
                    'from' => $salons->firstItem(),
                    'to' => $salons->lastItem(),
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Get nearby salons error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des salons à proximité',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les salons d'une ville spécifique
     * 
     * @param string $city
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSalonsByCity($city)
    {
        try {
            // Valider le nom de la ville
            if (empty($city) || strlen($city) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le nom de la ville doit contenir au moins 2 caractères'
                ], 400);
            }

            // Sanitize input pour éviter les injections
            $city = trim($city);

            $salons = Salon::where('is_active', true)
                ->where('status', 'APPROVED')
                ->where('city', 'LIKE', $city)
                ->orderBy('rating', 'desc')
                ->orderBy('total_reviews', 'desc')
                ->get();

            if ($salons->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun salon trouvé pour cette ville',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Salons de ' . $city . ' récupérés avec succès',
                'data' => $salons->map(function ($salon) {
                    return $this->formatSalon($salon);
                })->toArray(),
                'count' => $salons->count()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get salons by city error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des salons',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les salons favoris de l'utilisateur authentifié
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFavoriteSalons()
    {
        try {
            $userId = auth('sanctum')->id();

            $favoriteSalons = DB::table('user_favorites')
                ->join('salons', 'user_favorites.salon_id', '=', 'salons.id_salon')
                ->where('user_favorites.user_id', $userId)
                ->where('salons.is_active', true)
                ->where('salons.status', 'APPROVED')
                ->select('salons.*')
                ->orderBy('user_favorites.created_at', 'desc')
                ->get();

            if ($favoriteSalons->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun salon favori trouvé',
                    'data' => []
                ], 200);
            }

            $salons = Salon::whereIn('id_salon', $favoriteSalons->pluck('id_salon'))->get();

            return response()->json([
                'success' => true,
                'message' => 'Salons favoris récupérés avec succès',
                'data' => $salons->map(function ($salon) {
                    return $this->formatSalon($salon);
                })->toArray(),
                'count' => $salons->count()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get favorite salons error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des salons favoris',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ajouter un salon aux favoris
     *
     * @param AddToFavoritesRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addToFavorites(AddToFavoritesRequest $request)
    {
        try {
            $userId = auth('sanctum')->id();
            $salonId = $request->input('id_salon');

            // Vérifier que le salon existe et est actif
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé ou non actif'
                ], 404);
            }

            // Vérifier si le salon est déjà dans les favoris
            $existingFavorite = DB::table('user_favorites')
                ->where('user_id', $userId)
                ->where('salon_id', $salonId)
                ->first();

            if ($existingFavorite) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce salon est déjà dans vos favoris'
                ], 409);
            }

            // Ajouter aux favoris
            DB::table('user_favorites')->insert([
                'user_id' => $userId,
                'salon_id' => $salonId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salon ajouté aux favoris avec succès',
                'data' => $this->formatSalon($salon)
            ], 201);

        } catch (\Exception $e) {
            Log::error('Add to favorites error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout aux favoris',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retirer un salon des favoris
     *
     * @param int $salonId
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeFromFavorites($salonId)
    {
        try {
            $userId = auth('sanctum')->id();

            // Vérifier que le salon existe
            $salon = Salon::where('id_salon', $salonId)->first();

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé'
                ], 404);
            }

            // Vérifier si le salon est dans les favoris
            $favorite = DB::table('user_favorites')
                ->where('user_id', $userId)
                ->where('salon_id', $salonId)
                ->first();

            if (!$favorite) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce salon n\'est pas dans vos favoris'
                ], 404);
            }

            // Supprimer des favoris
            DB::table('user_favorites')
                ->where('user_id', $userId)
                ->where('salon_id', $salonId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Salon retiré des favoris avec succès',
                'data' => $this->formatSalon($salon)
            ], 200);

        } catch (\Exception $e) {
            Log::error('Remove from favorites error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du retrait des favoris',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lister toutes les catégories de services disponibles
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function listServiceCategories()
    {
        try {
            // Récupérer toutes les catégories avec le nombre de services
            $categories = \App\Models\ServiceCategory::withCount('services')
                ->orderBy('name', 'asc')
                ->get();

            if ($categories->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucune catégorie de service trouvée',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Catégories de services récupérées avec succès',
                'data' => $categories->map(function ($category) {
                    return [
                        'id' => $category->id_category,
                        'name' => $category->name,
                        'description' => $category->description,
                        'icon_url' => $category->icon_url ?? null,
                        'services_count' => $category->services_count,
                        'created_at' => $category->created_at,
                    ];
                })->toArray(),
                'total' => $categories->count()
            ], 200);

        } catch (\Exception $e) {
            Log::error('List service categories error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des catégories',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les barbiers disponibles pour un salon et un service spécifiques
     * Retourne la liste des barbiers actifs qui offrent le service demandé
     * 
     * @param int $salonId
     * @param Request $request - Paramètres: service_id (requis)
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableBarbers($salonId, Request $request)
    {
        $debugLogs = [];
        try {
            $logEntry = "🔄 getAvailableBarbers: Starting (salonId=$salonId)";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Valider les paramètres requis
            $logEntry = "🔍 getAvailableBarbers: Validating parameters...";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            $validated = $request->validate([
                'service_id' => 'required|integer|exists:services,id_service'
            ]);

            $logEntry = "✅ getAvailableBarbers: Parameters validated (service_id={$validated['service_id']})";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Vérifier que le salon existe et est actif
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                $logEntry = "❌ getAvailableBarbers: Salon not found or not active (id_salon=$salonId)";
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé ou non actif',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }

            $logEntry = "✅ getAvailableBarbers: Salon found (id_salon=$salonId, name={$salon->name})";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Vérifier que le service existe et appartient au salon
            $service = Service::where('id_service', $validated['service_id'])
                ->where('id_salon', $salonId)
                ->first();

            if (!$service) {
                $logEntry = "❌ getAvailableBarbers: Service not found for this salon (id_service={$validated['service_id']}, id_salon=$salonId)";
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé pour ce salon',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }

            $logEntry = "✅ getAvailableBarbers: Service found (id_service={$service->id_service}, name={$service->name}, duration={$service->duration}min)";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            $date = $validated['date'] ?? now()->format('Y-m-d');
            $dateObj = Carbon::createFromFormat('Y-m-d', $date)->startOfDay();

            // Récupérer tous les barbiers actifs du salon qui offrent ce service
            $logEntry = "🔍 getAvailableBarbers: Fetching barbers for salon...";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            $barbersWithService = Barber::where('id_salon', $salonId)
                ->where('status', 'active')
                ->with(['user', 'services' => function ($query) use ($validated) {
                    $query->where('services.id_service', $validated['service_id']);
                }])
                ->get()
                ->filter(function ($barber) {
                    // Filtrer seulement les barbiers qui offrent le service
                    return $barber->services->count() > 0;
                })
                ->values();

            $logEntry = "✅ getAvailableBarbers: Found {$barbersWithService->count()} barber(s) offering this service";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Construire la réponse avec les barbiers
            $availableBarbers = [];
            
            foreach ($barbersWithService as $barber) {
                $barberLogPrefix = "  👨‍💼 Barber {$barber->id_barber} ({$barber->user->name})";
                $logEntry = "$barberLogPrefix: ✅ Added to available list";
                Log::info($logEntry);
                $debugLogs[] = $logEntry;

                $availableBarbers[] = [
                    'id_barber' => (int)$barber->id_barber,
                    'name' => $barber->user ? $barber->user->name : 'N/A',
                    'biography' => $barber->biography,
                    'specialization' => $barber->specialization,
                    'years_of_experience' => (int)$barber->years_of_experience,
                    'average_rating' => (float)($barber->average_rating ?? 0),
                    'number_of_reviews' => (int)($barber->number_of_reviews ?? 0),
                    'is_owner' => (bool)$barber->is_owner
                ];
            }

            $logEntry = "🎉 getAvailableBarbers: Completed. Found " . count($availableBarbers) . " barber(s)";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            Log::info('Available barbers retrieved', [
                'id_salon' => $salonId,
                'service_id' => $validated['service_id'],
                'barbers_found' => count($availableBarbers)
            ]);

            return response()->json([
                'success' => true,
                'message' => count($availableBarbers) > 0 
                    ? 'Barbiers disponibles récupérés avec succès'
                    : 'Aucun barbier ne propose ce service',
                'data' => [
                    'available_barbers' => $availableBarbers,
                    'service_id' => (int)$validated['service_id'],
                    'service_name' => $service->name,
                    'service_duration' => (int)$service->duration,
                    'total_available' => count($availableBarbers)
                ],
                'debug' => config('app.debug') ? $debugLogs : null
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            $logEntry = "❌ getAvailableBarbers: Validation error: " . json_encode($e->errors());
            Log::error($logEntry);
            $debugLogs[] = $logEntry;

            return response()->json([
                'success' => false,
                'message' => 'Paramètres invalides',
                'errors' => $e->errors(),
                'debug' => config('app.debug') ? $debugLogs : null
            ], 422);

        } catch (\Exception $e) {
            $logEntry = "❌ getAvailableBarbers: Exception - " . $e->getMessage() . " (File: " . $e->getFile() . ", Line: " . $e->getLine() . ")";
            Log::error($logEntry);
            $debugLogs[] = $logEntry;

            Log::error('Get available barbers error: ' . $e->getMessage(), [
                'exception' => $e,
                'salon_id' => $salonId ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des barbiers disponibles',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? $debugLogs : null
            ], 500);
        }
    }

    /**
     * Obtenir les créneaux disponibles pour un barber, un salon, un service et une date spécifiques
     * 
     * @param int $salonId ID du salon
     * @param int $serviceId ID du service
     * @param int $barberId ID du barber
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableSlots($salonId, $serviceId, $barberId, Request $request)
    {
        $debugLogs = [];
        try {
            $logEntry = "🔄 getAvailableSlots: Starting (salonId=$salonId, serviceId=$serviceId, barberId=$barberId)";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Valider les paramètres requis
            $logEntry = "🔍 getAvailableSlots: Validating parameters...";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            $validated = $request->validate([
                'date' => 'required|date_format:Y-m-d|after_or_equal:today'
            ]);

            $logEntry = "✅ getAvailableSlots: Parameters validated (date={$validated['date']})";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Vérifier que le salon existe et est actif
            $salon = Salon::where('id_salon', $salonId)
                ->where('is_active', true)
                ->where('status', 'APPROVED')
                ->first();

            if (!$salon) {
                $logEntry = "❌ getAvailableSlots: Salon not found or not active (id_salon=$salonId)";
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé ou non actif',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }

            $logEntry = "✅ getAvailableSlots: Salon found (id_salon=$salonId, name={$salon->name})";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Vérifier que le service existe et appartient au salon
            $service = Service::where('id_service', $serviceId)
                ->where('id_salon', $salonId)
                ->first();

            if (!$service) {
                $logEntry = "❌ getAvailableSlots: Service not found for this salon (id_service=$serviceId, id_salon=$salonId)";
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé pour ce salon',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }

            $logEntry = "✅ getAvailableSlots: Service found (id_service=$serviceId, name={$service->name}, duration={$service->duration}min)";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Vérifier que le barber existe, est actif et travaille au salon
            $barber = Barber::where('id_barber', $barberId)
                ->where('id_salon', $salonId)
                ->where('status', 'active')
                ->with('user')
                ->first();

            if (!$barber) {
                $logEntry = "❌ getAvailableSlots: Barber not found, not active, or doesn't work at this salon (id_barber=$barberId, id_salon=$salonId)";
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Barber non trouvé ou ne travaille pas dans ce salon',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }

            $logEntry = "✅ getAvailableSlots: Barber found (id_barber=$barberId, name={$barber->user->name})";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Vérifier que le barber offre ce service
            $barbersServices = $barber->services()->where('services.id_service', $serviceId)->first();
            if (!$barbersServices) {
                $logEntry = "❌ getAvailableSlots: Barber does not offer this service (id_barber=$barberId, id_service=$serviceId)";
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Ce barber ne propose pas ce service',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }

            $logEntry = "✅ getAvailableSlots: Barber offers this service";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Récupérer la date et déterminer le jour de la semaine
            $date = Carbon::createFromFormat('Y-m-d', $validated['date']);
            $dayOfWeek = (int)$date->format('N'); // 1=Monday, 7=Sunday

            $logEntry = "🔍 getAvailableSlots: Getting working hours for day $dayOfWeek";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Récupérer les heures de travail du barber pour ce jour
            $workingHours = BarberAvailability::where('id_barber', $barberId)
                ->where('day_of_week', $dayOfWeek)
                ->first();

            if (!$workingHours) {
                $logEntry = "⚠️ getAvailableSlots: Barber is not working on day $dayOfWeek";
                Log::warning($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => true,
                    'message' => 'Le barber ne travaille pas ce jour-là',
                    'data' => [
                        'id_salon' => (int)$salonId,
                        'id_service' => (int)$serviceId,
                        'id_barber' => (int)$barberId,
                        'barber_name' => $barber->user->name,
                        'date' => $validated['date'],
                        'available_slots' => [],
                        'total_slots' => 0
                    ],
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 200);
            }

            $logEntry = "✅ getAvailableSlots: Working hours found (start={$workingHours->start_time}, end={$workingHours->end_time})";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Déterminer les heures de début et fin
            // Les times sont stockées comme datetime, extraire juste l'heure/minute
            if ($workingHours->start_time instanceof \Carbon\Carbon) {
                $startHour = (int)$workingHours->start_time->format('H');
                $startMinute = (int)$workingHours->start_time->format('i');
            } else {
                $time = Carbon::parse($workingHours->start_time);
                $startHour = (int)$time->format('H');
                $startMinute = (int)$time->format('i');
            }

            if ($workingHours->end_time instanceof \Carbon\Carbon) {
                $endHour = (int)$workingHours->end_time->format('H');
                $endMinute = (int)$workingHours->end_time->format('i');
            } else {
                $time = Carbon::parse($workingHours->end_time);
                $endHour = (int)$time->format('H');
                $endMinute = (int)$time->format('i');
            }

            $logEntry = "✅ getAvailableSlots: Parsed working hours ({$startHour}:{$startMinute} - {$endHour}:{$endMinute})";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Créer des créneaux de 30 minutes
            $slotDuration = 30; // minutes
            $slots = [];
            $serviceDuration = (int)$service->duration;

            $currentTime = Carbon::create($date->year, $date->month, $date->day, $startHour, $startMinute);
            $endTime = Carbon::create($date->year, $date->month, $date->day, $endHour, $endMinute);

            $logEntry = "🔍 getAvailableSlots: Generating time slots...";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Récupérer toutes les réservations du barber pour cette date
            $reservations = Reservation::where('id_salon', $salonId)
                ->whereDate('reservation_date', $date->format('Y-m-d'))
                ->where(function ($query) {
                    // Exclure les réservations annulées ou no-show
                    $query->where('status', '!=', 'CANCELLED')
                          ->where('status', '!=', 'NO_SHOW');
                })
                ->whereHas('services', function ($query) use ($barberId) {
                    $query->where('reservation_service_items.id_barber', $barberId);
                })
                ->with(['services' => function ($query) use ($barberId) {
                    $query->wherePivot('id_barber', $barberId);
                }])
                ->get();

            $logEntry = "✅ getAvailableSlots: Found {$reservations->count()} reservation(s) for this date";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Générer les créneaux disponibles
            while ($currentTime->copy()->addMinutes($serviceDuration) <= $endTime) {
                $slotStart = $currentTime->format('H:i');
                $slotEnd = $currentTime->copy()->addMinutes($serviceDuration)->format('H:i');

                // Vérifier si ce créneau est en conflit avec une réservation existante
                $isAvailable = true;
                foreach ($reservations as $reservation) {
                    // Récupérer les temps de cette réservation
                    $reservationStart = Carbon::parse($reservation->start_time);
                    $reservationDuration = 0;

                    // Calculer la durée totale de cette réservation pour ce barber
                    foreach ($reservation->services as $service) {
                        if ((int)$service->pivot->id_barber == $barberId) {
                            $reservationDuration += (int)$service->duration;
                        }
                    }

                    $reservationEnd = $reservationStart->copy()->addMinutes($reservationDuration);

                    // Vérifier le chevauchement
                    if ($currentTime < $reservationEnd && $currentTime->copy()->addMinutes($serviceDuration) > $reservationStart) {
                        $isAvailable = false;
                        break;
                    }
                }

                // Si c'est aujourd'hui, exclure les créneaux qui sont dans le passé ou trop proches
                if ($isAvailable && $date->isToday()) {
                    // Les créneaux doivent commencer au moins 1 heure dans le futur
                    if ($currentTime < now()->addHours(1)) {
                        $isAvailable = false;
                    }
                }

                if ($isAvailable) {
                    $slots[] = [
                        'start_time' => $slotStart,
                        'end_time' => $slotEnd
                    ];
                }

                $currentTime->addMinutes($slotDuration);
            }

            $logEntry = "✅ getAvailableSlots: Generated " . count($slots) . " available slot(s)";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            $logEntry = "🎉 getAvailableSlots: Completed successfully";
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            Log::info('Available slots retrieved', [
                'id_salon' => $salonId,
                'id_service' => $serviceId,
                'id_barber' => $barberId,
                'date' => $validated['date'],
                'slots_found' => count($slots)
            ]);

            return response()->json([
                'success' => true,
                'message' => count($slots) > 0
                    ? 'Créneaux disponibles récupérés avec succès'
                    : 'Aucun créneau disponible pour cette date',
                'data' => [
                    'id_salon' => (int)$salonId,
                    'id_service' => (int)$serviceId,
                    'id_barber' => (int)$barberId,
                    'service_name' => $service->name,
                    'service_duration' => (int)$service->duration,
                    'barber_name' => $barber->user->name,
                    'date' => $validated['date'],
                    'working_hours' => [
                        'start' => sprintf('%02d:%02d', $startHour, $startMinute),
                        'end' => sprintf('%02d:%02d', $endHour, $endMinute)
                    ],
                    'available_slots' => $slots,
                    'total_slots' => count($slots)
                ],
                'debug' => config('app.debug') ? $debugLogs : null
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            $logEntry = "❌ getAvailableSlots: Validation error: " . json_encode($e->errors());
            Log::error($logEntry);
            $debugLogs[] = $logEntry;

            return response()->json([
                'success' => false,
                'message' => 'Paramètres invalides',
                'errors' => $e->errors(),
                'debug' => config('app.debug') ? $debugLogs : null
            ], 422);

        } catch (\Exception $e) {
            $logEntry = "❌ getAvailableSlots: Exception - " . $e->getMessage() . " (File: " . $e->getFile() . ", Line: " . $e->getLine() . ")";
            Log::error($logEntry);
            $debugLogs[] = $logEntry;

            Log::error('Get available slots error: ' . $e->getMessage(), [
                'exception' => $e,
                'salon_id' => $salonId ?? null,
                'service_id' => $serviceId ?? null,
                'barber_id' => $barberId ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des créneaux disponibles',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? $debugLogs : null
            ], 500);
        }
    }
}
