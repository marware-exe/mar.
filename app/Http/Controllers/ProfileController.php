<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Address;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = $user->orders()->orderBy('created_at', 'desc')->get();
        $addresses = $user->addresses;
        $reviews = $user->reviews()->with('product')->get();
        $wishlist = $user->wishlistProducts;
        
        $reviewedProductIds = $reviews->pluck('product_id')->toArray();
        $readyForReviewProducts = \App\Models\Product::whereHas('orderItems.order', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('status', 'completed');
        })->whereNotIn('id', $reviewedProductIds)->get();

        return view('profile.index', compact('user', 'orders', 'addresses', 'reviews', 'wishlist', 'readyForReviewProducts'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Profile updated successfully.',
        ]);
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048', // 2MB max
        ]);

        $user = Auth::user();

        if ($request->hasFile('avatar')) {
            $user->clearMediaCollection('avatar');
            $user->addMediaFromRequest('avatar')
                ->toMediaCollection('avatar');

            return back()->with('toast', [
                'type' => 'success',
                'message' => 'Profile picture uploaded.',
            ]);
        }

        return back()->with('toast', [
            'type' => 'error',
            'message' => 'Failed to upload profile picture.',
        ]);
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'is_default' => 'nullable|boolean',
        ]);

        $user = Auth::user();

        if ($request->boolean('is_default')) {
            Address::where('user_id', $user->id)->update(['is_default' => false]);
        }

        Address::create([
            'user_id' => $user->id,
            'label' => $request->label,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
            'is_default' => $request->boolean('is_default') || $user->addresses()->count() === 0,
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Address saved successfully.',
        ]);
    }

    public function destroyAddress(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = Address::where('user_id', Auth::id())->first();
            if ($next) {
                $next->is_default = true;
                $next->save();
            }
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Address deleted successfully.',
        ]);
    }

    public function deleteAccount(Request $request)
    {
        $user = Auth::user();
        
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Delete user
        $user->delete();

        return redirect()->route('home')->with('toast', [
            'type' => 'info',
            'message' => 'Account permanently deleted.',
        ]);
    }

    public function trackOrderForm()
    {
        return view('orders.track');
    }

    public function trackOrder($tracking_number)
    {
        $order = Order::where('tracking_number', $tracking_number)->with('items.product')->first();

        if (!$order) {
            return redirect()->route('orders.track.form')->withErrors([
                'tracking_number' => 'No order found with this tracking number.'
            ]);
        }

        return view('orders.tracking-details', compact('order'));
    }
}
