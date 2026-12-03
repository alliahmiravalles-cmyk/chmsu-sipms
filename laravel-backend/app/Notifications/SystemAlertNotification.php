<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SystemAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $category = 'System',
        public string $icon = 'fa-circle-info',
        public string $level = 'info',
        public string $actionUrl = '/dashboard'
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'category' => $this->category,
            'icon' => $this->icon,
            'type' => $this->level,
            'action_url' => $this->actionUrl,
        ];
    }
}
