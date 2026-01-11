<?php

namespace App\Http\Controllers;

use App\Models\UserPreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PreferencesController extends Controller
{
    /**
     * Get user preferences
     */
    public function getPreferences(Request $request): JsonResponse
    {
        $user = $request->user();

        $preferences = UserPreference::firstOrCreate(
            ['id_user' => $user->id_user],
            [
                'notifications' => true,
                'email_updates' => true,
                'sms_reminders' => true,
                'promotional_offers' => false,
                'theme_mode' => 'light',
                'timezone' => 'Africa/Casablanca',
                'color_scheme' => 'blue',
                'date_format' => 'DD/MM/YYYY',
                'time_format' => '24h',
                'auto_booking_confirmation' => false,
                'profile_visibility' => 'public',
                'show_online_status' => true,
            ]
        );

        return response()->json([
            'success' => true,
            'data' => [
                'preferences' => $preferences,
                'language' => $user->language, // Language comes from users table
            ],
        ]);
    }

    /**
     * Update user preferences
     */
    public function updatePreferences(Request $request): JsonResponse
    {
        $user = $request->user();

        // Validation
        $validated = $request->validate([
            'notifications' => 'sometimes|boolean',
            'email_updates' => 'sometimes|boolean',
            'sms_reminders' => 'sometimes|boolean',
            'promotional_offers' => 'sometimes|boolean',
            'theme_mode' => 'sometimes|in:light,dark',
            'timezone' => 'sometimes|timezone',
            'color_scheme' => 'sometimes|string|max:50',
            'date_format' => 'sometimes|in:DD/MM/YYYY,MM/DD/YYYY,YYYY-MM-DD',
            'time_format' => 'sometimes|in:12h,24h',
            'auto_booking_confirmation' => 'sometimes|boolean',
            'profile_visibility' => 'sometimes|in:public,private,friends',
            'show_online_status' => 'sometimes|boolean',
        ]);

        $preferences = UserPreference::firstOrCreate(
            ['id_user' => $user->id_user]
        );

        $preferences->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Préférences mises à jour avec succès',
            'data' => [
                'preferences' => $preferences,
                'language' => $user->language, // Language comes from users table
            ],
        ]);
    }
}
