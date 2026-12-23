<?php

namespace App\Services;

use App\Models\AppNotification;

class Notifier
{
    public static function send(
        int $userId,
        string $type,
        string $title,
        ?string $message = null,
        ?string $link = null
    ): void {
        AppNotification::create([
            'user_id' => $userId,
            'type' => substr($type, 0, 40),
            'title' => substr($title, 0, 150),
            'message' => $message,
            'link' => $link ? substr($link, 0, 255) : null,
            'is_read' => false,
            'created_at' => now(),
        ]);
    }
}