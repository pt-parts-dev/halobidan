<?php

namespace App\Services;

use App\Models\InternalNotification;
use App\Models\User;

class InternalNotificationService
{
    public function create(User $user, string $title, string $message, string $type = 'info', ?string $relatedType = null, ?int $relatedId = null): InternalNotification
    {
        return $user->internalNotifications()->create([
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
        ]);
    }
}
