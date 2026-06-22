<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\SellerProfile;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Roles
        $adminRole = Role::create(['name' => 'super_admin']);
        $sellerRole = Role::create(['name' => 'seller']);
        $customerRole = Role::create(['name' => 'customer']);

        // 2. Create Admin
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@mar.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'phone' => '+212600000001',
        ]);
        $admin->assignRole($adminRole);

        // 3. Create Sellers
        // Seller 1: Approved
        $userSeller1 = User::create([
            'name' => 'Alex Vintage',
            'email' => 'seller1@mar.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'phone' => '+212600000002',
        ]);
        $userSeller1->assignRole($sellerRole);
        $seller1 = SellerProfile::create([
            'user_id' => $userSeller1->id,
            'store_name' => 'Vintage Club',
            'store_slug' => 'vintage-club',
            'description' => 'Curated premium vintage clothing from big brands.',
            'status' => 'approved',
        ]);

        // Seller 2: Approved
        $userSeller2 = User::create([
            'name' => 'Sara Aura',
            'email' => 'seller2@mar.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'phone' => '+212600000003',
        ]);
        $userSeller2->assignRole($sellerRole);
        $seller2 = SellerProfile::create([
            'user_id' => $userSeller2->id,
            'store_name' => 'Aura Wear',
            'store_slug' => 'aura-wear',
            'description' => 'Independent brand focusing on sustainable organic basics.',
            'status' => 'approved',
        ]);

        // Seller 3: Pending
        $userSeller3 = User::create([
            'name' => 'John Retro',
            'email' => 'seller3@mar.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'phone' => '+212600000004',
        ]);
        $userSeller3->assignRole($sellerRole);
        $seller3 = SellerProfile::create([
            'user_id' => $userSeller3->id,
            'store_name' => 'Retro Fit',
            'store_slug' => 'retro-fit',
            'description' => 'High quality streetwear inspired by the 90s.',
            'status' => 'pending',
        ]);

        // 4. Create Customers
        $customerUser = User::create([
            'name' => 'Marouan Kaddouri',
            'email' => 'customer@mar.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'phone' => '+212611111111',
        ]);
        $customerUser->assignRole($customerRole);

        // 5. Create Categories
        $clothing = Category::create(['name' => 'Clothing', 'slug' => 'clothing']);
        $shoes = Category::create(['name' => 'Shoes', 'slug' => 'shoes']);
        $accessories = Category::create(['name' => 'Accessories', 'slug' => 'accessories']);

        $tshirts = Category::create(['name' => 'T-Shirts', 'slug' => 't-shirts', 'parent_id' => $clothing->id]);
        $jackets = Category::create(['name' => 'Jackets', 'slug' => 'jackets', 'parent_id' => $clothing->id]);
        $sneakers = Category::create(['name' => 'Sneakers', 'slug' => 'sneakers', 'parent_id' => $shoes->id]);
        $caps = Category::create(['name' => 'Caps', 'slug' => 'caps', 'parent_id' => $accessories->id]);

        // 6. Create Products
        // Seller 1 Products
        $p1 = Product::create([
            'seller_profile_id' => $seller1->id,
            'category_id' => $jackets->id,
            'name' => 'Classic Denim Jacket',
            'slug' => 'classic-denim-jacket',
            'description' => 'Authentic vintage Levi\'s denim jacket. Soft worn-in feel, unisex regular fit.',
            'price' => 650.00,
            'compare_at_price' => 850.00,
            'stock' => 5,
            'brand' => 'Levi\'s',
            'tags' => 'vintage,denim,jacket,levis',
            'is_featured' => true,
            'is_new_arrival' => false,
            'is_active' => true,
        ]);

        $p2 = Product::create([
            'seller_profile_id' => $seller1->id,
            'category_id' => $tshirts->id,
            'name' => '90s Graphic Band Tee',
            'slug' => '90s-graphic-band-tee',
            'description' => 'Rare retro oversized music tee from 1994. Single stitch, distressed look.',
            'price' => 320.00,
            'compare_at_price' => null,
            'stock' => 2,
            'brand' => 'Vintage Brand',
            'tags' => '90s,band,oversized,distressed',
            'is_featured' => true,
            'is_new_arrival' => true,
            'is_active' => true,
        ]);

        // Seller 2 Products
        $p3 = Product::create([
            'seller_profile_id' => $seller2->id,
            'category_id' => $tshirts->id,
            'name' => 'Organic Cotton White Tee',
            'slug' => 'organic-cotton-white-tee',
            'description' => 'Clean, heavyweight organic cotton tee. Ethically made, perfect minimalist basic.',
            'price' => 240.00,
            'compare_at_price' => 300.00,
            'stock' => 25,
            'brand' => 'Aura Wear',
            'tags' => 'organic,cotton,basic,minimalist',
            'is_featured' => false,
            'is_new_arrival' => true,
            'is_active' => true,
        ]);

        $p4 = Product::create([
            'seller_profile_id' => $seller2->id,
            'category_id' => $sneakers->id,
            'name' => 'Eco-Leather Court Sneakers',
            'slug' => 'eco-leather-court-sneakers',
            'description' => 'Classic sleek silhouette made with premium vegan leather and recycled rubber soles.',
            'price' => 890.00,
            'compare_at_price' => 1100.00,
            'stock' => 12,
            'brand' => 'Aura Wear',
            'tags' => 'sneakers,vegan,eco,shoes',
            'is_featured' => true,
            'is_new_arrival' => true,
            'is_active' => true,
        ]);

        $p5 = Product::create([
            'seller_profile_id' => $seller2->id,
            'category_id' => $caps->id,
            'name' => 'Minimalist Linen Cap',
            'slug' => 'minimalist-linen-cap',
            'description' => 'Lightweight linen unstructured dad hat. Adjustable brass closure, highly breathable.',
            'price' => 150.00,
            'compare_at_price' => null,
            'stock' => 8,
            'brand' => 'Aura Wear',
            'tags' => 'cap,hat,linen,accessories',
            'is_featured' => false,
            'is_new_arrival' => false,
            'is_active' => true,
        ]);

        // 7. Create Reviews
        Review::create([
            'user_id' => $customerUser->id,
            'product_id' => $p1->id,
            'rating' => 5,
            'comment' => 'Amazing fit, exactly as described! True vintage piece.',
            'verified_purchase' => true,
        ]);

        Review::create([
            'user_id' => $customerUser->id,
            'product_id' => $p3->id,
            'rating' => 4,
            'comment' => 'Great basic tee, feels premium but fits slightly large.',
            'verified_purchase' => true,
        ]);
    }
}
