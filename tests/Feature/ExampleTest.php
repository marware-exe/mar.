<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

use App\Models\User;
use App\Models\Category;
use App\Models\SellerProfile;
use App\Models\Product;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_with_wishlist_products(): void
    {
        // Create Role
        $customerRole = \Spatie\Permission\Models\Role::create(['name' => 'customer']);
        $sellerRole = \Spatie\Permission\Models\Role::create(['name' => 'seller']);

        // Create Seller and Product
        $sellerUser = User::create([
            'name' => 'Alex Vintage',
            'email' => 'seller1@mar.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
        ]);
        $sellerUser->assignRole($sellerRole);

        $sellerProfile = SellerProfile::create([
            'user_id' => $sellerUser->id,
            'store_name' => 'Vintage Club',
            'store_slug' => 'vintage-club',
            'status' => 'approved',
        ]);

        $category = Category::create(['name' => 'Clothing', 'slug' => 'clothing']);

        $product = Product::create([
            'seller_profile_id' => $sellerProfile->id,
            'category_id' => $category->id,
            'name' => 'Classic Trench',
            'slug' => 'classic-trench',
            'description' => 'A beautiful vintage trench coat.',
            'price' => 1200.00,
            'brand' => 'Burberry',
            'is_active' => true,
        ]);

        // Create Customer
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'customer@mar.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
        ]);
        $user->assignRole($customerRole);

        // Add to wishlist
        $user->wishlistProducts()->attach($product->id);

        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);
    }
}

