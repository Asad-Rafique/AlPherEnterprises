<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'series',
        'badge',
        'badge_color',
        'price',
        'original_price',
        'image',
        'image_url',
        'size',
        'material',
        'description',
        'rating',
        'review_count',
        'is_featured',
        'is_customizable',
        'in_stock',
        'stock_count',
        'sort_order',
    ];

    protected $casts = [
        'price'           => 'decimal:2',
        'original_price'  => 'decimal:2',
        'rating'          => 'decimal:1',
        'is_featured'     => 'boolean',
        'is_customizable' => 'boolean',
        'in_stock'        => 'boolean',
    ];

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
                     ->orderBy('sort_order');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute()
    {
        if (!empty($this->attributes['image_url'])) {
            return $this->attributes['image_url'];
        }

        if (!empty($this->image) && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        return null;
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->original_price && $this->original_price > $this->price) {
            return (int) round(
                (1 - $this->price / $this->original_price) * 100
            );
        }

        return null;
    }

    public static function getCategoryLabel(string $category): string
    {
        return match ($category) {
            'match'       => 'Match Footballs',
            'training'    => 'Training Footballs',
            'club'        => 'Club Footballs',
            'academy'     => 'Academy Footballs',
            'tournament'  => 'Tournament',
            'promotional' => 'Promotional',
            'futsal'      => 'Futsal',
            'mini'        => 'Mini Footballs',
            'signature'   => 'Signature Premium',
            'premium'     => 'Premium Collection',
            default       => ucfirst($category),
        };
    }

    public static function getCategoryIcon(string $category): string
    {
        return match ($category) {
            'match'       => '⚽',
            'training'    => '🏋️',
            'club'        => '🏆',
            'academy'     => '🎓',
            'tournament'  => '🥇',
            'promotional' => '🎁',
            'futsal'      => '🏟️',
            'mini'        => '✨',
            'signature'   => '💎',
            'premium'     => '👑',
            default       => '⚽',
        };
    }

    public static function categories(): array
    {
        return [
            'match'      => 'Match Footballs',
            'training'   => 'Training Footballs',
            'club'       => 'Club Footballs',
            'academy'    => 'Academy Footballs',
            'tournament' => 'Tournament',
            'premium'    => 'Premium Collection',
        ];
    }

    public static function allSeries(): array
    {
        return [
            'Pro Match',
            'Stadium Elite',
            'Tournament Pro',
            'Champion League',
            'Velocity X',
            'Heritage Gold',
            'Signature Edition',
            'Limited Reserve',
            'Onyx Elite',
            'Aurum',
        ];
    }
}