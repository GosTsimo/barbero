<?php

namespace App\Http\Controllers;

use App\Models\UserFavorite;
use App\Models\Salon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserFavoriteController extends Controller
{
    /**
     * Get all favorites for authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $favorites = $user->user_favorites()
            ->with('salon')
            ->when($request->category, function ($query, $category) {
                return $query->where('category', strtoupper($category));
            })
            ->when($request->sort === 'recent', function ($query) {
                return $query->orderBy('last_visited', 'desc');
            })
            ->when($request->sort === 'rating', function ($query) {
                return $query->orderBy('rating_personal', 'desc');
            })
            ->when($request->sort === 'visits', function ($query) {
                return $query->orderBy('visit_count', 'desc');
            })
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'message' => 'Favoris récupérés',
            'data' => $favorites,
        ]);
    }

    /**
     * Get all favorite salons (with user-specific data)
     */
    public function salons(Request $request): JsonResponse
    {
        $user = $request->user();

        $salons = $user->favorite_salons()
            ->when($request->search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->city, function ($query, $city) {
                return $query->where('city', $city);
            })
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'message' => 'Salons favoris récupérés',
            'data' => $salons,
        ]);
    }

    /**
     * Add a salon to favorites
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'salon_id' => 'required|exists:salons,id_salon',
            'category' => 'nullable|in:FAVORITE,RECENT,RECOMMENDED',
            'notes' => 'nullable|string|max:1000',
            'rating_personal' => 'nullable|integer|min:1|max:5',
        ]);

        $user = $request->user();

        // Vérifier si le salon est déjà en favori
        $favorite = $user->user_favorites()
            ->where('salon_id', $request->salon_id)
            ->first();

        if ($favorite) {
            return response()->json([
                'success' => false,
                'message' => 'Ce salon est déjà dans vos favoris',
                'error_code' => 'ALREADY_FAVORITED',
            ], 422);
        }

        // Créer un nouveau favori
        $favorite = $user->user_favorites()->create([
            'salon_id' => $request->salon_id,
            'category' => $request->category ?? 'FAVORITE',
            'notes' => $request->notes,
            'rating_personal' => $request->rating_personal,
            'visit_count' => 0,
            'is_notified' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Salon ajouté aux favoris',
            'data' => $favorite->load('salon'),
        ], 201);
    }

    /**
     * Update favorite (notes, rating, notifications)
     */
    public function update(Request $request, $id_favorite): JsonResponse
    {
        $request->validate([
            'category' => 'nullable|in:FAVORITE,RECENT,RECOMMENDED',
            'notes' => 'nullable|string|max:1000',
            'rating_personal' => 'nullable|integer|min:1|max:5',
            'is_notified' => 'nullable|boolean',
        ]);

        $user = $request->user();
        $favorite = $user->user_favorites()->findOrFail($id_favorite);

        $favorite->update($request->only(['category', 'notes', 'rating_personal', 'is_notified']));

        return response()->json([
            'success' => true,
            'message' => 'Favori mis à jour',
            'data' => $favorite,
        ]);
    }

    /**
     * Record a visit to a salon
     */
    public function recordVisit(Request $request, $salon_id): JsonResponse
    {
        $request->validate([
            'salon_id' => 'required|exists:salons,id_salon',
        ]);

        $user = $request->user();
        $favorite = $user->user_favorites()
            ->where('salon_id', $salon_id)
            ->first();

        if (!$favorite) {
            // Créer un nouveau favori avec RECENT category si pas encore dans les favoris
            $favorite = $user->user_favorites()->create([
                'salon_id' => $salon_id,
                'category' => 'RECENT',
                'visit_count' => 1,
                'last_visited' => now(),
            ]);
        } else {
            // Mettre à jour la visite
            $favorite->recordVisit();
        }

        return response()->json([
            'success' => true,
            'message' => 'Visite enregistrée',
            'data' => $favorite,
        ]);
    }

    /**
     * Delete a favorite
     */
    public function destroy(Request $request, $id_favorite): JsonResponse
    {
        $user = $request->user();
        $favorite = $user->user_favorites()->findOrFail($id_favorite);

        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Favori supprimé',
        ]);
    }

    /**
     * Delete a salon from favorites
     */
    public function destroySalon(Request $request, $salon_id): JsonResponse
    {
        $user = $request->user();
        $favorite = $user->user_favorites()
            ->where('salon_id', $salon_id)
            ->firstOrFail();

        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Salon supprimé des favoris',
        ]);
    }

    /**
     * Get recommendations based on user's favorites
     */
    public function recommendations(Request $request): JsonResponse
    {
        $user = $request->user();

        // Récupérer les salons visités
        $visitedSalons = $user->user_favorites()
            ->where('category', 'RECENT')
            ->orWhereNotNull('last_visited')
            ->get()
            ->pluck('salon_id');

        if ($visitedSalons->isEmpty()) {
            // Si aucun salon visité, recommander les mieux notés
            $recommendations = Salon::where('is_active', true)
                ->orderBy('rating', 'desc')
                ->limit(5)
                ->get();
        } else {
            // Recommander des salons dans les mêmes villes que les salons visités
            $cities = Salon::whereIn('id_salon', $visitedSalons)
                ->distinct()
                ->pluck('city');

            $recommendations = Salon::whereIn('city', $cities)
                ->whereNotIn('id_salon', $visitedSalons)
                ->where('is_active', true)
                ->orderBy('rating', 'desc')
                ->limit(5)
                ->get();
        }

        return response()->json([
            'success' => true,
            'message' => 'Recommandations générées',
            'data' => $recommendations,
        ]);
    }
}
