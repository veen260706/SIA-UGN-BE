<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    /**
     * Get notifications for current user
     * GET /api/notifications
     */
    public function getNotifications(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Log ID User untuk debugging (pastikan tidak 0/null)
            // Menggunakan id_user karena di User Model kamu pakai primaryKey = 'id_user'
            Log::info('Getting notifications for user ID: ' . $user->id_user);
            
            // Query ke Database
            // 'user_id' -> nama kolom di tabel database notifications (biasanya default Laravel)
            // $user->id_user -> nilai ID dari user yang sedang login
            $notifications = Notification::where('user_id', $user->id_user)
                ->orderBy('created_at', 'desc')
                ->get();

            $unreadCount = Notification::where('user_id', $user->id_user)
                ->where('is_read', false)
                ->count();

            Log::info('Found ' . $notifications->count() . ' notifications');

            return response()->json([
                'success' => true,
                'data' => [
                    'notifications' => $notifications,
                    'total' => $notifications->count(),
                    'unread_count' => $unreadCount
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get notifications error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get notifications: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get unread notifications count
     * GET /api/notifications/unread-count
     */
    public function getUnreadCount()
    {
        try {
            $user = Auth::user();
            
            $unreadCount = Notification::where('user_id', $user->id_user)
                ->where('is_read', false)
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'unread_count' => $unreadCount
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get unread count error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get unread count: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send notification to all applicants (Admin/Manager only)
     * POST /api/notifications/send
     */
    public function sendNotification(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!in_array($user->role, ['admin', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'message' => 'required|string',
                'type' => 'nullable|string|in:info,warning,important,success',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $applicants = User::where('role', 'pendaftar')->get();

            $notificationsData = [];
            foreach ($applicants as $applicant) {
                $notificationsData[] = [
                    'user_id' => $applicant->id_user, // Target User ID
                    'title' => $request->title,
                    'message' => $request->message,
                    'type' => $request->type ?? 'info',
                    'is_read' => false,
                    'sent_by' => $user->id_user, // Pengirim ID
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($notificationsData)) {
                Notification::insert($notificationsData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Notification sent successfully',
                'data' => [
                    'notifications_sent' => count($notificationsData)
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Send notification error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark notification as read
     * POST /api/notifications/{id}/read
     */
    public function markAsRead($id)
    {
        try {
            $user = Auth::user();
            
            $notification = Notification::where('id', $id)
                ->where('user_id', $user->id_user) // Cek kepemilikan
                ->first();

            if (!$notification) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification not found'
                ], 404);
            }

            $notification->update([
                'is_read' => true,
                'read_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read',
                'data' => [
                    'notification' => $notification
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Mark as read error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     * POST /api/notifications/mark-all-read
     */
    public function markAllAsRead()
    {
        try {
            $user = Auth::user();
            
            $updated = Notification::where('user_id', $user->id_user)
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read',
                'data' => [
                    'updated_count' => $updated
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Mark all as read error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark all notifications as read: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete notification
     * DELETE /api/notifications/{id}
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $notification = Notification::where('id', $id)->first();

            if (!$notification) {
                return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
            }

            if (!in_array($user->role, ['admin', 'manager']) && $notification->user_id !== $user->id_user) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $notification->delete();

            return response()->json(['success' => true, 'message' => 'Notification deleted'], 200);

        } catch (\Exception $e) {
            Log::error('Delete error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}