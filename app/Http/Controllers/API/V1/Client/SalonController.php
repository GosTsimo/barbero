<?php

namespace App\Http\Controllers\API\V1\Client;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use App\Http\Requests\API\V1\ListSalonsRequest;
use App\Http\Requests\API\V1\SearchSalonsRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
                ->where('status', 'active');

            // Filtrer par ville si fournie
            if ($request->has('city') && !empty($request->city)) {
                $query->where('city', 'ilike', '%' . $request->city . '%');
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

            // Construire la requête de base avec recherche
            $query = Salon::where('is_active', true)
                ->where('status', 'active')
                ->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'ilike', '%' . $searchTerm . '%')
                        ->orWhere('description', 'ilike', '%' . $searchTerm . '%')
                        ->orWhere('city', 'ilike', '%' . $searchTerm . '%')
                        ->orWhere('address', 'ilike', '%' . $searchTerm . '%');
                });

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
}
