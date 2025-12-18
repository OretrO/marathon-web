<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class ArticleLiked extends Notification implements ShouldQueue
{
    use Queueable;

    protected $article;
    protected $user;

    /**
     * Create a new notification instance.
     */
    public function __construct(Article $article, $user)
    {
        $this->article = $article;
        $this->user = $user;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'article_id' => $this->article->id,
            'article_title' => $this->article->titre,
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'message' => $this->user->name . ' a aimé votre article "' . $this->article->titre . '"',
        ];
    }
}

