<?php

namespace App\Http\Controllers\API\V1\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\ListNotificationsRequest;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /**
     * Get notifications with filtering and pagination
     *
     * @param ListNotificationsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNotifications(ListNotificationsRequest $request)
    {
        try {
            $user = $request->user();
            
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUnreadCount($request)
    {
        try {
            $user = $request->user();
            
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsRead($notificationId, $request)
    {
        try {
            $user = $request->user();
            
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAllAsRead($request)
    {
        try {
            $user = $request->user();
            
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteNotification($notificationId, $request)
    {
        try {
            $user = $request->user();
            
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function clearAllNotifications($request)
    {
        try {
            $user = $request->user();
            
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
}
