<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewContentNotification extends Notification
{
    use Queueable;

    public $content;
    public $contentType;

    public function __construct($content, $contentType)
    {
        $this->content = $content;
        $this->contentType = $contentType;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->contentType,
            'title' => $this->content->title,
            'message' => $this->getMessage(),
            'content_id' => $this->content->id,
            'url' => $this->getUrl(),
        ];
    }

    private function getMessage(): string
    {
        return match ($this->contentType) {
            'post' => 'A new post has been published.',
            'announcement' => 'A new announcement has been published.',
            'event' => 'A new event has been published.',
            default => 'New content has been published.',
        };
    }

    private function getUrl(): string
    {
        return match ($this->contentType) {
            'post' => route('post.show', $this->content->slug),
            'announcement' => route('announcement.show', $this->content->slug),
            'event' => route('event.show', $this->content->slug),
            default => '#',
        };
    }
}