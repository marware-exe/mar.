<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockSubscription;
use Illuminate\Http\Request;

class StockSubscriptionController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        StockSubscription::firstOrCreate([
            'product_id' => $product->id,
            'email' => $request->email,
            'notified_at' => null,
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => __('You will be notified when this product is back in stock.'),
        ]);
    }
}
