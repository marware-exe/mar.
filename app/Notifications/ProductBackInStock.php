<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductBackInStock extends Notification
{
    use Queueable;

    public \App\Models\Product $product;

    /**
     * Create a new notification instance.
     */
    public function __construct(\App\Models\Product $product)
    {
        $this->product = $product;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Back in stock: :name', ['name' => $this->product->name]))
            ->greeting(__('Hello!'))
            ->line(__('Good news! The product you were waiting for ":name" is back in stock.', ['name' => $this->product->name]))
            ->action(__('View Product'), route('products.show', $this->product->slug))
            ->line(__('Thank you for shopping with us!'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
