<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Laravel\Scout\Searchable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable([
    'seller_profile_id', 'category_id', 'name', 'slug', 'description',
    'description_fr', 'description_ar',
    'price', 'compare_at_price', 'stock', 'brand', 'tags', 
    'is_featured', 'is_new_arrival', 'is_active'
])]
class Product extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, Searchable;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function sellerProfile()
    {
        return $this->belongsTo(SellerProfile::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlistedBy()
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }

    public function stockSubscriptions()
    {
        return $this->hasMany(StockSubscription::class);
    }

    public function pendingStockSubscriptions()
    {
        return $this->hasMany(StockSubscription::class)->whereNull('notified_at');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery');
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'brand' => $this->brand,
            'tags' => $this->tags,
            'price' => (float) $this->price,
        ];
    }
}
