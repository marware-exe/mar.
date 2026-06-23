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
            return back()->with('toast', [
                'type' => 'error',
<<<<<<< HEAD
                'message' => 'Not enough stock available.',
=======
                'message' => __('Not enough stock available.'),
>>>>>>> fb37c74 (Fix)
            ]);
        }

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['quantity'] + $quantity;
            if ($product->stock < $newQty) {
                return back()->with('toast', [
                    'type' => 'error',
<<<<<<< HEAD
                    'message' => 'Cannot add more. Not enough stock available.',
=======
                    'message' => __('Cannot add more. Not enough stock available.'),
>>>>>>> fb37c74 (Fix)
                ]);
            }
            $cart[$product->id]['quantity'] = $newQty;
        } else {
            $cart[$product->id] = [
                'quantity' => $quantity,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('toast', [
            'type' => 'success',
<<<<<<< HEAD
            'message' => 'Product added to cart!',
=======
            'message' => __('Product added to cart!'),
>>>>>>> fb37c74 (Fix)
        ]);
    }

    public function update(Request $request, $productId)
    {
        $quantity = $request->input('quantity');
        $product = Product::find($productId);

        if (!$product) {
            return back()->with('toast', [
                'type' => 'error',
<<<<<<< HEAD
                'message' => 'Product not found.',
=======
                'message' => __('Product not found.'),
>>>>>>> fb37c74 (Fix)
            ]);
        }

        if ($quantity <= 0) {
            return $this->remove($productId);
        }

        if ($product->stock < $quantity) {
            return back()->with('toast', [
                'type' => 'error',
<<<<<<< HEAD
                'message' => 'Not enough stock available.',
=======
                'message' => __('Not enough stock available.'),
>>>>>>> fb37c74 (Fix)
            ]);
        }

        $cart = session('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            session(['cart' => $cart]);
        }

        return back()->with('toast', [
            'type' => 'success',
<<<<<<< HEAD
            'message' => 'Cart updated.',
=======
            'message' => __('Cart updated.'),
>>>>>>> fb37c74 (Fix)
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
<<<<<<< HEAD
            'message' => 'Item removed from cart.',
=======
            'message' => __('Item removed from cart.'),
>>>>>>> fb37c74 (Fix)
        ]);
    }
}
