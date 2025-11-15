<?php

namespace App\Http\Controllers\API\V1\Notification;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Notification::query();

        if ($request->has('recipient_type')) {
            $query->where('recipient_type', $request->recipient_type);
        }

        if ($request->has('recipient_id')) {
            $query->where('recipient_id', $request->recipient_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('channel')) {
            $query->where('channel', $request->channel);
        }

        $notifications = $query->orderBy('scheduled_ts', 'desc')->get();
        return response()->json(['data' => $notifications, 'total' => $notifications->count()]);
    }

    public function show(string $id): JsonResponse
    {
        $notification = Notification::findOrFail($id);
        return response()->json($notification);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('send-notifications');

        $validated = $request->validate([
            'recipient_type' => 'required|in:Staff,Candidate,Voter,Commission',
            'recipient_id' => 'nullable|uuid',
            'channel' => 'required|in:Email,SMS,Push,In-App',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
            'scheduled_ts' => 'nullable|date',
            'priority' => 'required|in:Low,Normal,High,Urgent',
        ]);

        $notification = Notification::create(array_merge($validated, [
            'status' => $validated['scheduled_ts'] ? 'Scheduled' : 'Pending',
        ]));

        return response()->json([
            'message' => 'Notification created successfully',
            'data' => $notification,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('send-notifications');

        $notification = Notification::findOrFail($id);

        // Only allow updates to pending/scheduled notifications
        if (!in_array($notification->status, ['Pending', 'Scheduled'])) {
            return response()->json([
                'message' => 'Cannot update notification with status: ' . $notification->status,
            ], 422);
        }

        $validated = $request->validate([
            'subject' => 'sometimes|string|max:255',
            'message' => 'sometimes|string',
            'scheduled_ts' => 'nullable|date',
            'priority' => 'sometimes|in:Low,Normal,High,Urgent',
        ]);

        $notification->update($validated);

        return response()->json([
            'message' => 'Notification updated successfully',
            'data' => $notification,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Gate::authorize('send-notifications');

        $notification = Notification::findOrFail($id);

        // Only allow deletion of pending/scheduled notifications
        if (!in_array($notification->status, ['Pending', 'Scheduled'])) {
            return response()->json([
                'message' => 'Cannot delete notification with status: ' . $notification->status,
            ], 422);
        }

        $notification->delete();

        return response()->json(['message' => 'Notification deleted successfully']);
    }

    public function send(string $id): JsonResponse
    {
        Gate::authorize('send-notifications');

        $notification = Notification::findOrFail($id);

        if ($notification->status !== 'Pending') {
            return response()->json([
                'message' => 'Notification must be in Pending status to send',
            ], 422);
        }

        // TODO: Implement actual sending logic (queue job, integrate with email/SMS services)
        $notification->update([
            'status' => 'Sent',
            'sent_ts' => now(),
        ]);

        return response()->json([
            'message' => 'Notification sent successfully',
            'data' => $notification,
        ]);
    }

    public function markAsRead(string $id): JsonResponse
    {
        $notification = Notification::findOrFail($id);

        $notification->update(['read_at' => now()]);

        return response()->json([
            'message' => 'Notification marked as read',
            'data' => $notification,
        ]);
    }
}
