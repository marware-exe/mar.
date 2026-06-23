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
<<<<<<< HEAD
        // Seller 1: Approved
=======
>>>>>>> fb37c74 (Fix)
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

<<<<<<< HEAD
        // Seller 2: Approved
=======
>>>>>>> fb37c74 (Fix)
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

<<<<<<< HEAD
        // Seller 3: Pending
=======
>>>>>>> fb37c74 (Fix)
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

<<<<<<< HEAD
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
=======
        // 5. Create Categories (parent + subcategories)
        $clothing     = Category::create(['name' => 'Clothing', 'slug' => 'clothing']);
        $shoes        = Category::create(['name' => 'Shoes', 'slug' => 'shoes']);
        $accessories  = Category::create(['name' => 'Accessories', 'slug' => 'accessories']);
        $bags         = Category::create(['name' => 'Bags', 'slug' => 'bags']);
        $lifestyle    = Category::create(['name' => 'Lifestyle', 'slug' => 'lifestyle']);

        // Clothing children
        $tshirts  = Category::create(['name' => 'T-Shirts', 'slug' => 't-shirts', 'parent_id' => $clothing->id]);
        $jackets  = Category::create(['name' => 'Jackets', 'slug' => 'jackets', 'parent_id' => $clothing->id]);
        $knitwear = Category::create(['name' => 'Knitwear', 'slug' => 'knitwear', 'parent_id' => $clothing->id]);
        $trousers = Category::create(['name' => 'Trousers', 'slug' => 'trousers', 'parent_id' => $clothing->id]);
        $dresses  = Category::create(['name' => 'Dresses', 'slug' => 'dresses', 'parent_id' => $clothing->id]);

        // Shoes children
        $sneakers = Category::create(['name' => 'Sneakers', 'slug' => 'sneakers', 'parent_id' => $shoes->id]);
        $boots    = Category::create(['name' => 'Boots', 'slug' => 'boots', 'parent_id' => $shoes->id]);
        $loafers  = Category::create(['name' => 'Loafers', 'slug' => 'loafers', 'parent_id' => $shoes->id]);

        // Accessories children
        $caps      = Category::create(['name' => 'Caps', 'slug' => 'caps', 'parent_id' => $accessories->id]);
        $sunglasses = Category::create(['name' => 'Sunglasses', 'slug' => 'sunglasses', 'parent_id' => $accessories->id]);
        $scarves   = Category::create(['name' => 'Scarves', 'slug' => 'scarves', 'parent_id' => $accessories->id]);

        // Bags children
        $totes     = Category::create(['name' => 'Tote Bags', 'slug' => 'tote-bags', 'parent_id' => $bags->id]);
        $backpacks = Category::create(['name' => 'Backpacks', 'slug' => 'backpacks', 'parent_id' => $bags->id]);

        // Lifestyle children
        $candles     = Category::create(['name' => 'Candles', 'slug' => 'candles', 'parent_id' => $lifestyle->id]);
        $fragrances  = Category::create(['name' => 'Fragrances', 'slug' => 'fragrances', 'parent_id' => $lifestyle->id]);

        // 6. Products with Unsplash images and multilingual descriptions
        $products = [
            // --- Vintage Club ---
            [
                'data' => [
                    'seller_profile_id' => $seller1->id,
                    'category_id'       => $jackets->id,
                    'name'              => 'Classic Denim Jacket',
                    'slug'              => 'classic-denim-jacket',
                    'description'       => 'Authentic vintage Levi\'s denim jacket. Soft worn-in feel, unisex regular fit.',
                    'description_fr'    => 'Veste en jean vintage authentique Levi\'s. Toucher doux et usé, coupe unisexe régulière.',
                    'description_ar'    => 'جاكيت جينز فينتاج أصيل من Levi\'s. ملمس ناعم ومتهالك، قصة يونيسكس عادية.',
                    'price'             => 650.00,
                    'compare_at_price'  => 850.00,
                    'stock'             => 5,
                    'brand'             => 'Levi\'s',
                    'tags'              => 'vintage,denim,jacket,levis',
                    'is_featured'       => true,
                    'is_new_arrival'    => false,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1551537482-f2075a1d41f2?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller1->id,
                    'category_id'       => $tshirts->id,
                    'name'              => '90s Graphic Band Tee',
                    'slug'              => '90s-graphic-band-tee',
                    'description'       => 'Rare retro oversized music tee from 1994. Single stitch, distressed look.',
                    'description_fr'    => 'T-shirt de groupe rétro oversize rare des années 90. Couture simple, look vintage distressed.',
                    'description_ar'    => 'تيشيرت موسيقي عتيق نادر من التسعينيات. خياطة مفردة، مظهر مهالك.',
                    'price'             => 320.00,
                    'compare_at_price'  => null,
                    'stock'             => 2,
                    'brand'             => 'Vintage Brand',
                    'tags'              => '90s,band,oversized,distressed',
                    'is_featured'       => true,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller1->id,
                    'category_id'       => $caps->id,
                    'name'              => 'Vintage Washed Cap',
                    'slug'              => 'vintage-washed-cap',
                    'description'       => 'Distressed dad cap with a worn-in premium finish. One-size-fits-all adjustable strap.',
                    'description_fr'    => 'Casquette dad cap délavée avec une finition premium usée. Dragonne ajustable taille unique.',
                    'description_ar'    => 'قبعة داد كاب مغسولة بلمسة نهائية فاخرة ومتهالكة. حزام قابل للتعديل لجميع المقاسات.',
                    'price'             => 190.00,
                    'compare_at_price'  => 250.00,
                    'stock'             => 10,
                    'brand'             => 'Vintage Club',
                    'tags'              => 'cap,hat,vintage,accessories',
                    'is_featured'       => false,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1521369909029-2afed882baee?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller1->id,
                    'category_id'       => $knitwear->id,
                    'name'              => 'Chunky Knit Cardigan',
                    'slug'              => 'chunky-knit-cardigan',
                    'description'       => 'Warm and cozy oversized hand-knit cardigan in natural ecru tones.',
                    'description_fr'    => 'Cardigan oversize tricoté à la main, chaud et douillet en tons naturels écru.',
                    'description_ar'    => 'كارديغان منسوج يدوياً فضفاض وناعم في ألوان الكريم الطبيعية.',
                    'price'             => 520.00,
                    'compare_at_price'  => 680.00,
                    'stock'             => 4,
                    'brand'             => 'Vintage Club',
                    'tags'              => 'knitwear,cardigan,cozy,winter',
                    'is_featured'       => true,
                    'is_new_arrival'    => false,
                    'is_active'         => true,
                ],
                // Verified working Unsplash knit cardigan image
                'image' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=800&auto=format&fit=crop',
            ],

            // --- Aura Wear ---
            [
                'data' => [
                    'seller_profile_id' => $seller2->id,
                    'category_id'       => $tshirts->id,
                    'name'              => 'Organic Cotton White Tee',
                    'slug'              => 'organic-cotton-white-tee',
                    'description'       => 'Clean, heavyweight organic cotton tee. Ethically made, perfect minimalist basic.',
                    'description_fr'    => 'T-shirt en coton biologique épais et épuré. Fabriqué de façon éthique, la base minimaliste parfaite.',
                    'description_ar'    => 'تيشيرت من القطن العضوي الثقيل والنظيف. مصنوع بشكل أخلاقي، الأساس المثالي للأناقة البسيطة.',
                    'price'             => 240.00,
                    'compare_at_price'  => 300.00,
                    'stock'             => 25,
                    'brand'             => 'Aura Wear',
                    'tags'              => 'organic,cotton,basic,minimalist',
                    'is_featured'       => false,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller2->id,
                    'category_id'       => $sneakers->id,
                    'name'              => 'Eco-Leather Court Sneakers',
                    'slug'              => 'eco-leather-court-sneakers',
                    'description'       => 'Classic sleek silhouette made with premium vegan leather and recycled rubber soles.',
                    'description_fr'    => 'Silhouette élégante et classique en cuir vegan premium avec semelles en caoutchouc recyclé.',
                    'description_ar'    => 'صورة ظلية أنيقة وكلاسيكية من الجلد النباتي الفاخر ونعال المطاط المُعاد تدويره.',
                    'price'             => 890.00,
                    'compare_at_price'  => 1100.00,
                    'stock'             => 12,
                    'brand'             => 'Aura Wear',
                    'tags'              => 'sneakers,vegan,eco,shoes',
                    'is_featured'       => true,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller2->id,
                    'category_id'       => $caps->id,
                    'name'              => 'Minimalist Linen Cap',
                    'slug'              => 'minimalist-linen-cap',
                    'description'       => 'Lightweight linen unstructured dad hat. Adjustable brass closure, highly breathable.',
                    'description_fr'    => 'Casquette déstructurée légère en lin. Fermeture en laiton ajustable, très respirante.',
                    'description_ar'    => 'قبعة خفيفة الوزن غير منظمة من الكتان. إغلاق نحاسي قابل للتعديل، تهوية ممتازة.',
                    'price'             => 150.00,
                    'compare_at_price'  => null,
                    'stock'             => 8,
                    'brand'             => 'Aura Wear',
                    'tags'              => 'cap,hat,linen,accessories',
                    'is_featured'       => false,
                    'is_new_arrival'    => false,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller2->id,
                    'category_id'       => $totes->id,
                    'name'              => 'Premium Canvas Tote Bag',
                    'slug'              => 'premium-canvas-tote-bag',
                    'description'       => 'Heavy-duty organic canvas tote with long handles and a structured shape for daily use.',
                    'description_fr'    => 'Tote bag en toile biologique robuste avec de longues anses et une forme structurée pour un usage quotidien.',
                    'description_ar'    => 'حقيبة توت من القماش العضوي المتين بمقابض طويلة وشكل منظم للاستخدام اليومي.',
                    'price'             => 350.00,
                    'compare_at_price'  => 420.00,
                    'stock'             => 15,
                    'brand'             => 'Aura Wear',
                    'tags'              => 'bag,tote,canvas,eco',
                    'is_featured'       => true,
                    'is_new_arrival'    => false,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1591561954557-26941169b49e?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller2->id,
                    'category_id'       => $dresses->id,
                    'name'              => 'Linen Midi Dress',
                    'slug'              => 'linen-midi-dress',
                    'description'       => 'Flowy, breathable 100% linen midi dress. Perfect for summer, available in sand and white.',
                    'description_fr'    => 'Robe midi fluide et respirante en 100% lin. Parfaite pour l\'été, disponible en sable et blanc.',
                    'description_ar'    => 'فستان ميدي منسدل وخفيف 100% كتان. مثالي للصيف، متوفر بألوان رملية وبيضاء.',
                    'price'             => 680.00,
                    'compare_at_price'  => 850.00,
                    'stock'             => 7,
                    'brand'             => 'Aura Wear',
                    'tags'              => 'dress,linen,midi,summer',
                    'is_featured'       => true,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?q=80&w=800&auto=format&fit=crop',
            ],

            // --- Retro Fit ---
            [
                'data' => [
                    'seller_profile_id' => $seller3->id,
                    'category_id'       => $jackets->id,
                    'name'              => 'Retro Bomber Jacket',
                    'slug'              => 'retro-bomber-jacket',
                    'description'       => 'Premium nylon bomber jacket with retro embroidered patches. Limited run.',
                    'description_fr'    => 'Blouson bomber en nylon premium avec des patchs brodés rétro. Édition limitée.',
                    'description_ar'    => 'جاكيت بومبر نايلون فاخر مع شارات مطرزة بأسلوب ريترو. إصدار محدود.',
                    'price'             => 780.00,
                    'compare_at_price'  => 980.00,
                    'stock'             => 3,
                    'brand'             => 'Retro Fit',
                    'tags'              => 'bomber,jacket,retro,streetwear',
                    'is_featured'       => true,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller3->id,
                    'category_id'       => $trousers->id,
                    'name'              => 'Wide-Leg Cargo Pants',
                    'slug'              => 'wide-leg-cargo-pants',
                    'description'       => 'Oversized wide-leg cargo trousers with double-knee panel. Streetwear essential.',
                    'description_fr'    => 'Pantalon cargo oversize à jambes larges avec double genou. L\'essentiel du streetwear.',
                    'description_ar'    => 'بنطلون كارغو واسع الأرجل بلوحة مزدوجة عند الركبة. ضرورة ملابس الشارع.',
                    'price'             => 480.00,
                    'compare_at_price'  => null,
                    'stock'             => 9,
                    'brand'             => 'Retro Fit',
                    'tags'              => 'cargo,pants,streetwear,wide-leg',
                    'is_featured'       => false,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller3->id,
                    'category_id'       => $boots->id,
                    'name'              => 'Leather Chelsea Boots',
                    'slug'              => 'leather-chelsea-boots',
                    'description'       => 'Polished leather Chelsea boots with elastic side panels. A timeless wardrobe staple.',
                    'description_fr'    => 'Boots Chelsea en cuir poli avec élastiques sur les côtés. Un intemporel indispensable.',
                    'description_ar'    => 'حذاء تشيلسي من الجلد اللامع مع جوانب مطاطية. ركيزة خزانة ملابس خالدة.',
                    'price'             => 1100.00,
                    'compare_at_price'  => 1400.00,
                    'stock'             => 6,
                    'brand'             => 'Retro Fit',
                    'tags'              => 'boots,chelsea,leather,shoes',
                    'is_featured'       => true,
                    'is_new_arrival'    => false,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1605812860427-4024433a70fd?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller3->id,
                    'category_id'       => $sunglasses->id,
                    'name'              => 'Retro Oval Sunglasses',
                    'slug'              => 'retro-oval-sunglasses',
                    'description'       => 'Slim oval frames with polarized lenses in tortoiseshell. UV400 protection.',
                    'description_fr'    => 'Montures ovales fines avec verres polarisés en écaille de tortue. Protection UV400.',
                    'description_ar'    => 'إطارات بيضاوية نحيلة بعدسات مستقطبة باللون الصدفي. حماية UV400.',
                    'price'             => 290.00,
                    'compare_at_price'  => 350.00,
                    'stock'             => 20,
                    'brand'             => 'Retro Fit',
                    'tags'              => 'sunglasses,oval,retro,accessories',
                    'is_featured'       => false,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'data' => [
                    'seller_profile_id' => $seller2->id,
                    'category_id'       => $candles->id,
                    'name'              => 'Bergamot Cedar Candle',
                    'slug'              => 'bergamot-cedar-candle',
                    'description'       => 'Hand-poured soy wax candle with bergamot, cedarwood, and oakmoss. 40hr burn.',
                    'description_fr'    => 'Bougie en cire de soja coulée à la main avec bergamote, cèdre et mousse de chêne. 40h de combustion.',
                    'description_ar'    => 'شمعة شمع الصويا المسكوبة يدوياً مع البرغموت وخشب الأرز والطحلب. تدوم 40 ساعة.',
                    'price'             => 220.00,
                    'compare_at_price'  => null,
                    'stock'             => 30,
                    'brand'             => 'Aura Wear',
                    'tags'              => 'candle,fragrance,soy,lifestyle',
                    'is_featured'       => false,
                    'is_new_arrival'    => true,
                    'is_active'         => true,
                ],
                // Verified candle image from Unsplash
                'image' => 'https://images.unsplash.com/photo-1603006905003-be475563bc59?q=80&w=800&auto=format&fit=crop',
            ],
        ];

        $seededProducts = [];
        foreach ($products as $item) {
            $product = Product::create($item['data']);

            // Add product image from Unsplash
            try {
                $product->addMediaFromUrl($item['image'])
                    ->toMediaCollection('gallery');
            } catch (\Exception $e) {
                // Silently skip image if network fails during seeding
            }

            $seededProducts[] = $product;
        }

        // 7. Create Reviews
        Review::create([
            'user_id'          => $customerUser->id,
            'product_id'       => $seededProducts[0]->id,
            'rating'           => 5,
            'comment'          => 'Amazing fit, exactly as described! True vintage piece.',
>>>>>>> fb37c74 (Fix)
            'verified_purchase' => true,
        ]);

        Review::create([
<<<<<<< HEAD
            'user_id' => $customerUser->id,
            'product_id' => $p3->id,
            'rating' => 4,
            'comment' => 'Great basic tee, feels premium but fits slightly large.',
=======
            'user_id'          => $customerUser->id,
            'product_id'       => $seededProducts[4]->id,
            'rating'           => 4,
            'comment'          => 'Great basic tee, feels premium but fits slightly large.',
            'verified_purchase' => true,
        ]);

        Review::create([
            'user_id'          => $customerUser->id,
            'product_id'       => $seededProducts[5]->id,
            'rating'           => 5,
            'comment'          => 'Absolutely love these sneakers. Super clean look.',
>>>>>>> fb37c74 (Fix)
            'verified_purchase' => true,
        ]);
    }
}
