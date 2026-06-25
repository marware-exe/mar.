<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        
        // Fetch full product models for the items in the cart
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->with('sellerProfile')->get()->keyBy('id');

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $details) {
            if (isset($products[$productId])) {
                $product = $products[$productId];
                $quantity = $details['quantity'];
                $price = $product->price;
                $subtotal = $price * $quantity;
                $total += $subtotal;

                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                    'seller_id' => $product->seller_profile_id,
                    'seller_name' => $product->sellerProfile->store_name,
                ];
            }
        }

        // Group items by seller for multi-vendor display
        $groupedItems = collect($cartItems)->groupBy('seller_name');

        return view('cart.index', compact('groupedItems', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $quantity = $request->input('quantity', 1);

        if ($product->stock < $quantity) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => __('Not enough stock available.')
                ], 400);
            }
            return back()->with('toast', [
                'type' => 'error',
                'message' => __('Not enough stock available.'),
            ]);
        }

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['quantity'] + $quantity;
            if ($product->stock < $newQty) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => __('Cannot add more. Not enough stock available.')
                    ], 400);
                }
                return back()->with('toast', [
                    'type' => 'error',
                    'message' => __('Cannot add more. Not enough stock available.'),
                ]);
            }
            $cart[$product->id]['quantity'] = $newQty;
        } else {
            $cart[$product->id] = [
                'quantity' => $quantity,
            ];
        }

        session(['cart' => $cart]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => __('Product added to cart!'),
                'cartCount' => collect($cart)->sum('quantity')
            ]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => __('Product added to cart!'),
        ]);
    }

    public function update(Request $request, $productId)
    {
        $quantity = $request->input('quantity');
        $product = Product::find($productId);

        if (!$product) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => __('Product not found.'),
            ]);
        }

        if ($quantity <= 0) {
            return $this->remove($productId);
        }

        if ($product->stock < $quantity) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => __('Not enough stock available.'),
            ]);
        }

        $cart = session('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            session(['cart' => $cart]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => __('Cart updated.'),
        ]);
    }

    public function remove($productId)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session(['cart' => $cart]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => __('Item removed from cart.'),
        ]);
    }

    public function applyPromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $promo = \App\Models\PromoCode::where('code', $request->code)
            ->where('is_active', true)
            ->where(function($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();

        if (!$promo) {
            return response()->json([
                'message' => __('Invalid or expired promo code.')
            ], 400);
        }

        if ($promo->max_uses && $promo->used_count >= $promo->max_uses) {
            return response()->json([
                'message' => __('This promo code has reached its usage limit.')
            ], 400);
        }

        return response()->json([
            'message' => __('Promo code applied successfully!'),
            'discount_percentage' => $promo->discount_percentage,
        ]);
    }
}
