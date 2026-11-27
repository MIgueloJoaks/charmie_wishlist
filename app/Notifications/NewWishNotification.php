<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewWishNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public WishlistItem $wishItem,
        public User $author
    ) {}

    /**
     * Get the notification's delivery channels (database in-app).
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
            'wish_id' => $this->wishItem->id,
            'title' => $this->wishItem->title,
            'store_name' => $this->wishItem->store_name ?? 'Tienda',
            'image_url' => $this->wishItem->image_url,
            'author_name' => $this->author->name,
            'message' => '¡'.$this->author->name.' agregó "'.$this->wishItem->title.'" a sus deseos! 🎁',
            'url' => route('wishlist.index', ['view' => 'partner']),
        ];
    }
}
