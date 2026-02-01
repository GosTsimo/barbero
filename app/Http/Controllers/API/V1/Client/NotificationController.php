<?php

namespace App\Http\Controllers\API\V1\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\ListNotificationsRequest;
use App\Http\Requests\API\V1\RegisterPushTokenRequest;
use App\Http\Requests\API\V1\CreateNotificationRequest;
use App\Models\Notification;
use App\Models\UserDevice;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * @var NotificationService
     */
    protected $notificationService;

    /**
     * Injecter le NotificationService
     *
     * @param NotificationService $notificationService
     */
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Helper method to get authenticated user with error handling
     * 
     * @param Request $request
     * @return mixed
     */
    private function getAuthenticatedUser(Request $request)
    {
        // Essayer d'abord avec Sanctum (pour les API tokens)
        $user = auth('sanctum')->user();
        
        // Fallback sur request->user() si Sanctum ne retourne rien
        if (!$user) {
            $user = $request->user();
        }
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié. Veuillez vous connecter.',
            ], 401);
        }
        
        return $user;
    }
    /**
     * Get notifications with filtering and pagination
     *
     * @param ListNotificationsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNotifications(ListNotificationsRequest $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }
            
            $query = Notification::where('id_user', $user->id_user);

            // Filter by type
            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            // Filter by read status
            if ($request->filled('is_read')) {
                if ($request->boolean('is_read')) {
                    $query->whereNotNull('read_at');
                } else {
                    $query->whereNull('read_at');
                }
            }

            // Sorting
            $sortBy = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->input('per_page', 15);
            $notifications = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Notifications récupérées avec succès.',
                'data' => $notifications->items(),
                'pagination' => [
                    'current_page' => $notifications->currentPage(),
                    'per_page' => $notifications->perPage(),
                    'total' => $notifications->total(),
                    'last_page' => $notifications->lastPage(),
                    'from' => $notifications->firstItem(),
                    'to' => $notifications->lastItem(),
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des notifications.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get count of unread notifications
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUnreadCount(Request $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }
            
            $unreadCount = Notification::where('id_user', $user->id_user)
                ->whereNull('read_at')
                ->count();

            return response()->json([
                'success' => true,
                'message' => 'Nombre de notifications non lues récupéré.',
                'data' => [
                    'unread_count' => $unreadCount,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du nombre de notifications non lues.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark a notification as read
     *
     * @param int $notificationId
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsRead($notificationId, Request $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }
            
            $notification = Notification::where('id_notification', $notificationId)
                ->where('id_user', $user->id_user)
                ->first();

            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification non trouvée.',
                ], 404);
            }

            $notification->update(['read_at' => now()]);

            return response()->json([
                'success' => true,
                'message' => 'Notification marquée comme lue.',
                'data' => $notification,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du marquage de la notification comme lue.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAllAsRead(Request $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }
            
            $updated = Notification::where('id_user', $user->id_user)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            return response()->json([
                'success' => true,
                'message' => 'Toutes les notifications ont été marquées comme lues.',
                'data' => [
                    'updated_count' => $updated,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du marquage de toutes les notifications comme lues.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a specific notification
     *
     * @param int $notificationId
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteNotification($notificationId, Request $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }
            
            $notification = Notification::where('id_notification', $notificationId)
                ->where('id_user', $user->id_user)
                ->first();

            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification non trouvée.',
                ], 404);
            }

            $notification->delete();

            return response()->json([
                'success' => true,
                'message' => 'Notification supprimée avec succès.',
                'data' => [
                    'deleted_id' => $notificationId,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la notification.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clear all notifications for the user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function clearAllNotifications(Request $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }
            
            $deletedCount = Notification::where('id_user', $user->id_user)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Toutes les notifications ont été supprimées.',
                'data' => [
                    'deleted_count' => $deletedCount,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression des notifications.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Register push notification token
     *
     * @param RegisterPushTokenRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function registerPushToken(RegisterPushTokenRequest $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }
            
            // Vérifier si le token existe déjà pour cet utilisateur et ce type d'appareil
            $existingToken = UserDevice::where('id_user', $user->id_user)
                ->where('device_type', $request->device_type)
                ->where('push_token', $request->token)
                ->first();

            if ($existingToken) {
                return response()->json([
                    'success' => true,
                    'message' => 'Le token push est déjà enregistré.',
                    'data' => $existingToken,
                ], 200);
            }

            // Créer ou mettre à jour le token push
            $device = UserDevice::create([
                'id_user' => $user->id_user,
                'device_type' => $request->device_type,
                'device_name' => $request->input('device_name', 'Unknown Device'),
                'push_token' => $request->token,
                'is_active' => true,
                'last_used_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Token push enregistré avec succès.',
                'data' => $device,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement du token push.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Unregister push notification token for current device
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function unregisterPushToken(Request $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }
            
            // Récupérer le device_id depuis le header ou la requête
            $deviceId = $request->input('device_id') ?? $request->header('X-Device-ID');

            if (!$deviceId) {
                return response()->json([
                    'success' => false,
                    'message' => 'L\'ID d\'appareil est obligatoire pour se désinscrire.',
                ], 400);
            }

            // Trouver et supprimer le token push
            $device = UserDevice::where('id_device', $deviceId)
                ->where('id_user', $user->id_user)
                ->first();

            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => 'Appareil non trouvé.',
                ], 404);
            }

            $device->update(['push_token' => null, 'is_active' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Token push supprimé avec succès.',
                'data' => [
                    'device_id' => $deviceId,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du token push.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Debug - Test endpoint pour tester le service
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function testNotificationService(Request $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }

            // Test 1: Vérifier que le service est injecté
            if (!$this->notificationService) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non injecté',
                ], 500);
            }

            // Test 2: Essayer de créer une notification simple
            $result = Notification::create([
                'id_user' => $user->id_user,
                'type' => 'system',
                'title' => 'Test Direct',
                'message' => 'Test de création directe',
                'data' => null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test réussi - Notification créée directement',
                'data' => $result,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du test',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    /**
     * Create a notification manually using NotificationService
     * (For testing or manual notification creation)
     *
     * @param CreateNotificationRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createNotificationManually(CreateNotificationRequest $request)
    {
        try {
            $user = $this->getAuthenticatedUser($request);
            if ($user instanceof \Illuminate\Http\JsonResponse) {
                return $user;
            }

            $data = null;
            if ($request->filled('data')) {
                $data = json_decode($request->data, true);
            }

            // Essayer directement avant d'utiliser le service
            try {
                $notification = Notification::create([
                    'id_user' => $user->id_user,
                    'type' => $request->type,
                    'title' => $request->title,
                    'message' => $request->message,
                    'data' => $data ? json_encode($data) : null,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Notification créée avec succès.',
                    'data' => $notification,
                ], 201);
            } catch (\Exception $directError) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création de la notification.',
                    'error' => $directError->getMessage(),
                    'file' => $directError->getFile(),
                    'line' => $directError->getLine(),
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la notification.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }
}
