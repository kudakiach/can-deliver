<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewProductPostedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Product $product
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'New Product Posted',
            'message' => 'A new product is awaiting approval.',
            'product_id' => $this->product->id,
            'product_title' => $this->product->title,
            'seller_id' => $this->product->user_id,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Product Awaiting Approval')
            ->greeting('Hello Admin!')
            ->line('A new product has been submitted.')
            ->line('Product: ' . $this->product->title)
            ->action(
                'Review Product',
                url('/admin/products')
            );
    }
}
