<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\NotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationApiController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/v1/notifikasi
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $status = (string) $request->query('status', '');
        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $query = $user->notifications()->latest();

        if ($status === 'unread') {
            $query->whereNull('read_at');
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at');
        }

        $paginator = $query->paginate($perPage);

        return $this->paginatedResponse(
            $paginator,
            NotificationResource::class,
            'Daftar notifikasi berhasil dimuat.',
            ['unread_count' => $user->unreadNotifications()->count()]
        );
    }

    /**
     * PATCH /api/v1/notifikasi/{id}/dibaca
     */
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        return $this->successResponse(
            (new NotificationResource($notification->fresh()))->resolve(),
            'Notifikasi ditandai sudah dibaca.'
        );
    }

    /**
     * PATCH /api/v1/notifikasi/dibaca-semua
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return $this->successResponse(
            ['unread_count' => 0],
            'Seluruh notifikasi ditandai sudah dibaca.'
        );
    }
}
