<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->with(['sellerProfile', 'category'])
            ->take(4)
            ->get();

        $newArrivals = Product::where('is_new_arrival', true)
            ->where('is_active', true)
            ->with(['sellerProfile', 'category'])
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // Simulate bestsellers (products with highest average ratings/reviews count, or just random)
        $bestsellers = Product::where('is_active', true)
            ->withCount('reviews')
            ->with(['sellerProfile', 'category'])
            ->orderBy('reviews_count', 'desc')
            ->take(4)
            ->get();

        // Personalized recommendations for logged in users
        $personalized = collect();
        if (Auth::check()) {
            $user = Auth::user();
            // Fetch category IDs of user's wishlist products
            $wishlistCategoryIds = $user->wishlistProducts()->pluck('products.category_id')->unique();
            
            if ($wishlistCategoryIds->isNotEmpty()) {
                $personalized = Product::whereIn('category_id', $wishlistCategoryIds)
                    ->where('is_active', true)
                    ->whereNotIn('id', $user->wishlistProducts()->pluck('products.id'))
                    ->take(4)
                    ->get();
            }

            // Fallback to random if empty
            if ($personalized->isEmpty()) {
                $personalized = Product::where('is_active', true)
                    ->inRandomOrder()
                    ->take(4)
                    ->get();
            }
        }

        return view('home', compact('featuredProducts', 'newArrivals', 'bestsellers', 'personalized'));
    }

<<<<<<< HEAD
    public function applySeller(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('auth.login')->with('error', 'Please log in to apply for a seller account.');
        }

        $request->validate([
            'store_name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $user = Auth::user();

        // Check if user already has a seller profile
        $existing = SellerProfile::where('user_id', $user->id)->first();
        if ($existing) {
            if ($existing->status === 'approved') {
                return back()->with('toast', [
                    'type' => 'info',
                    'message' => 'You are already an approved seller!',
                ]);
            } elseif ($existing->status === 'pending') {
                return back()->with('toast', [
                    'type' => 'info',
                    'message' => 'Your seller application is already pending admin review.',
                ]);
            } else {
                return back()->with('toast', [
                    'type' => 'error',
                    'message' => 'Your previous seller application was rejected.',
                ]);
            }
        }

        // Create pending seller profile
        SellerProfile::create([
            'user_id' => $user->id,
            'store_name' => $request->store_name,
            'store_slug' => \Illuminate\Support\Str::slug($request->store_name),
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Seller application submitted! Admin will review it shortly.',
        ]);
    }
=======
>>>>>>> fb37c74 (Fix)
}
