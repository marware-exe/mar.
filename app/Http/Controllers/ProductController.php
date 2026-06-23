<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('search');
        $categorySlug = $request->get('category');
        $brand = $request->get('brand');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');

        if ($query) {
            // Use Scout search
            $search = Product::search($query);
            
            // Build subquery for filters
            $products = $search->query(function ($q) use ($categorySlug, $brand, $minPrice, $maxPrice) {
                $q->where('is_active', true);
                if ($categorySlug) {
                    $category = Category::where('slug', $categorySlug)->first();
                    if ($category) {
                        $q->where(function ($sub) use ($category) {
                            $sub->where('category_id', $category->id)
                                ->orWhereIn('category_id', $category->children()->pluck('id'));
                        });
                    }
                }
                if ($brand) {
                    $q->where('brand', $brand);
                }
                if ($minPrice) {
                    $q->where('price', '>=', $minPrice);
                }
                if ($maxPrice) {
                    $q->where('price', '<=', $maxPrice);
                }
                $q->with(['sellerProfile', 'category']);
            })->paginate(12);
        } else {
            // Standard Eloquent query
            $q = Product::where('is_active', true);

            if ($categorySlug) {
                $category = Category::where('slug', $categorySlug)->first();
                if ($category) {
                    $q->where(function ($sub) use ($category) {
                        $sub->where('category_id', $category->id)
                            ->orWhereIn('category_id', $category->children()->pluck('id'));
                    });
                }
            }
            if ($brand) {
                $q->where('brand', $brand);
            }
            if ($minPrice) {
                $q->where('price', '>=', $minPrice);
            }
            if ($maxPrice) {
                $q->where('price', '<=', $maxPrice);
            }

            $products = $q->with(['sellerProfile', 'category'])->paginate(12);
        }

        // Get list of unique brands for filter sidebar
        $brands = Product::where('is_active', true)->distinct()->pluck('brand');
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('products.index', compact('products', 'brands', 'categories'));
    }

    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        $product->load(['sellerProfile', 'category', 'reviews.user']);
        $reviews = $product->reviews()->orderBy('created_at', 'desc')->paginate(5);
        $avgRating = $product->reviews()->avg('rating') ?: 0;

        // Recommendations
        // 1. You might also like (same category)
        $youMightAlsoLike = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        // 2. Customers also bought (correlation based on orders)
        $orderIds = OrderItem::where('product_id', $product->id)->pluck('order_id');
        $relatedProductIds = OrderItem::whereIn('order_id', $orderIds)
            ->where('product_id', '!=', $product->id)
            ->groupBy('product_id')
            ->orderByRaw('COUNT(*) DESC')
            ->take(4)
            ->pluck('product_id');

        $customersAlsoBought = Product::whereIn('id', $relatedProductIds)
            ->where('is_active', true)
            ->get();

        // If not enough related products, fill with random featured ones
        if ($customersAlsoBought->count() < 4) {
            $fillCount = 4 - $customersAlsoBought->count();
            $fillers = Product::where('id', '!=', $product->id)
                ->whereNotIn('id', $customersAlsoBought->pluck('id'))
                ->where('is_active', true)
                ->inRandomOrder()
                ->take($fillCount)
                ->get();
            $customersAlsoBought = $customersAlsoBought->concat($fillers);
        }

        return view('products.show', compact('product', 'reviews', 'avgRating', 'youMightAlsoLike', 'customersAlsoBought'));
    }

    public function storeReview(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5',
        ]);

        $userId = Auth::id();

        // Check if user purchased this product
        $hasPurchased = OrderItem::whereHas('order', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('product_id', $product->id)->exists();

        if (!$hasPurchased) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => __("You can't review a product you haven't purchased"),
            ]);
        }

        // Check if already reviewed
        $existing = Review::where('user_id', $userId)->where('product_id', $product->id)->first();
        if ($existing) {
            return back()->with('toast', [
                'type' => 'info',
<<<<<<< HEAD
                'message' => 'You have already reviewed this product.',
=======
                'message' => __('You have already reviewed this product.'),
>>>>>>> fb37c74 (Fix)
            ]);
        }

        Review::create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'verified_purchase' => true,
        ]);

        return back()->with('toast', [
            'type' => 'success',
<<<<<<< HEAD
            'message' => 'Thank you for your review!',
=======
            'message' => __('Thank you for your review!'),
>>>>>>> fb37c74 (Fix)
        ]);
    }

    public function wishlistIndex()
    {
        if (!Auth::check()) {
            return redirect()->route('auth.login')->with('error', 'Please log in to view your wishlist.');
        }

        $wishlist = Auth::user()->wishlistProducts()->with(['sellerProfile', 'category'])->get();
        return view('products.wishlist', compact('wishlist'));
    }

    public function wishlistToggle(Product $product)
    {
        if (!Auth::check()) {
            return response()->json([
                'error' => 'Unauthorized'
            ], 401);
        }

        $user = Auth::user();
        
        if ($user->wishlistProducts()->where('product_id', $product->id)->exists()) {
            $user->wishlistProducts()->detach($product->id);
            $status = 'removed';
<<<<<<< HEAD
            $msg = 'Removed from wishlist.';
        } else {
            $user->wishlistProducts()->attach($product->id);
            $status = 'added';
            $msg = 'Added to wishlist.';
=======
            $msg = __('Removed from wishlist.');
        } else {
            $user->wishlistProducts()->attach($product->id);
            $status = 'added';
            $msg = __('Added to wishlist!');
>>>>>>> fb37c74 (Fix)
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'status' => $status,
                'message' => $msg,
            ]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => $msg,
        ]);
    }
}
