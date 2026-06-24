<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Mail\OrderReceiptMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('toast', [
                'type' => 'error',
                'message' => __('Your cart is empty.'),
            ]);
        }

        // Fetch products
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $details) {
            if (isset($products[$productId])) {
                $product = $products[$productId];
                $quantity = $details['quantity'];
                $subtotal = $product->price * $quantity;
                $total += $subtotal;

                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        $addresses = Auth::check() ? Auth::user()->addresses : collect();

        return view('checkout.index', compact('cartItems', 'total', 'addresses'));
    }

    public function process(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', __('Your cart is empty.'));
        }

        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:255',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'payment_method' => 'required|string',
            'promo_code' => 'nullable|string',
        ]);

        // Calculate totals and verify stock
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        $total = 0;

        foreach ($cart as $productId => $details) {
            if (!isset($products[$productId])) {
                return redirect()->route('cart.index')->with('toast', [
                    'type' => 'error',
                    'message' => __('Some items in your cart are no longer available.'),
                ]);
            }
            if ($products[$productId]->stock < $details['quantity']) {
                return redirect()->route('cart.index')->with('toast', [
                    'type' => 'error',
                    'message' => __('Product :name is out of stock.', ['name' => $products[$productId]->name]),
                ]);
            }
            $total += $products[$productId]->price * $details['quantity'];
        }

        $promoCode = null;
        $discountAmount = 0;

        if ($request->filled('promo_code')) {
            $promo = \App\Models\PromoCode::where('code', $request->promo_code)
                ->where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->first();

            if ($promo && (!$promo->max_uses || $promo->used_count < $promo->max_uses)) {
                $promoCode = $promo;
                $discountAmount = ($total * $promoCode->discount_percentage) / 100;
                $discountAmount = min($discountAmount, $total);
            }
        }

        // Generate tracking number MAR-XXXXXXXX
        $trackingNumber = 'MAR-' . strtoupper(Str::random(8));

        // Create shipping address JSON
        $shippingAddress = [
            'name' => $request->name,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
        ];

        // Create Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'guest_email' => Auth::check() ? null : $request->email,
            'guest_name' => Auth::check() ? null : $request->name,
            'total_price' => $total - $discountAmount,
            'promo_code_id' => $promoCode?->id,
            'discount_amount' => $discountAmount,
            'status' => 'Order Placed',
            'tracking_number' => $trackingNumber,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'shipping_address' => $shippingAddress,
        ]);

        if ($promoCode) {
            $promoCode->increment('used_count');
            \App\Models\PromoCodeUsage::create([
                'promo_code_id' => $promoCode->id,
                'user_id' => Auth::id(),
                'order_id' => $order->id,
                'discount_amount' => $discountAmount,
            ]);
        }

        // Create Order Items and update stock
        foreach ($cart as $productId => $details) {
            $product = $products[$productId];
            
            // Proportional discount distribution for the item (informational/record)
            $itemOriginalPrice = $product->price;
            $itemDiscountAmount = $promoCode ? ($itemOriginalPrice * $promoCode->discount_percentage) / 100 : 0;
            $itemFinalPrice = $itemOriginalPrice - $itemDiscountAmount;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'seller_profile_id' => $product->seller_profile_id,
                'quantity' => $details['quantity'],
                'price' => $itemFinalPrice, // Store discounted price to reflect proportional distribution
            ]);

            // Decrement Stock
            $product->decrement('stock', $details['quantity']);
        }

        // Queue order email
        $recipientEmail = Auth::check() ? Auth::user()->email : $request->email;
        Mail::to($recipientEmail)->send(new \App\Mail\OrderReceiptEmail($order));

        // Clear Cart
        session()->forget('cart');

        return redirect()->route('checkout.success')->with('tracking_number', $trackingNumber);
    }

    public function success()
    {
        $trackingNumber = session('tracking_number');
        if (!$trackingNumber) {
            return redirect()->route('home');
        }
        return view('checkout.success', compact('trackingNumber'));
    }

    public function cancel()
    {
        return redirect()->route('checkout.index')->with('toast', [
            'type' => 'error',
            'message' => __('Checkout was cancelled.'),
        ]);
    }
}
