<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Mark all notifications belonging to the logged-in user as read.
     */
    public function markAllRead(Request $request)
    {
        try {

            $user = $request->user();

            if (!$user) {

                return response()->json([
                    'success' => false,
                    'message' => 'User is not authenticated.'
                ], 401);

            }

            $user->notifications()
                ->whereNull('read_at')
                ->update([
                    'read_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read.'
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Unable to mark notifications as read.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}