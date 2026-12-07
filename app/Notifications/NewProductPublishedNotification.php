<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class NewProductPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public Product $product)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $seller = $this->product->user;

        return (new MailMessage)
            ->subject('New Product Published - Marketplace')
            ->greeting('Hello Administrator,')
            ->line('A new product has been published on your marketplace.')
            ->line('Product: ' . $this->product->title)
            ->line('Seller: ' . ($seller?->name ?? 'Unknown seller'))
            ->line('Price: ' . $this->product->currency . ' ' . number_format($this->product->price))
            ->line('Location: ' . ($this->product->county ?? 'Not specified'))
            ->action(
                'View Admin Products',
                URL::to('/admin/products')
            )
            ->line('Please review the listing if necessary.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_product_published',
            'product_id' => $this->product->id,
            'product_title' => $this->product->title,
            'seller_id' => $this->product->user_id,
            'seller_name' => $this->product->user?->name ?? 'Unknown seller',
            'price' => $this->product->price,
            'county' => $this->product->county,
            'message' => 'A new product has been published.',
            'url' => url('/admin/products'),
        ];
    }
}