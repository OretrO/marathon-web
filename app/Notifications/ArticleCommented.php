<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class ArticleCommented extends Notification implements ShouldQueue
{
    use Queueable;

    protected $article;
    protected $user;
    protected $comment;

    /**
     * Create a new notification instance.
     */
    public function __construct(Article $article, $user, $comment)
    {
        $this->article = $article;
        $this->user = $user;
        $this->comment = $comment;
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
            'comment_excerpt' => substr($this->comment, 0, 100) . (strlen($this->comment) > 100 ? '...' : ''),
            'message' => $this->user->name . ' a commenté votre article "' . $this->article->titre . '"',
        ];
    }
}

