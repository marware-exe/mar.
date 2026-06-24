<?php

namespace App\Listeners;

use App\Events\ProductRestocked;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifySubscribersOfRestock implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     * Observer in the Observer Pattern responding to the Subject (ProductRestocked event).
     */
    public function handle(ProductRestocked $event): void
    {
        $subscriptions = \App\Models\StockSubscription::where('product_id', $event->product->id)
            ->whereNull('notified_at')
            ->get();

        foreach ($subscriptions as $subscription) {
            \Illuminate\Support\Facades\Mail::to($subscription->email)
                ->send(new \App\Mail\ProductRestockedMail($event->product));
            
            $subscription->update(['notified_at' => now()]);
        }
    }
}
