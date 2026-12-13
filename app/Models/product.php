<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'emoji',
        'description',
        'category',
        'price',
        'discount',
        'stock',
        'image',
        'is_active',
        'is_featured',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'discount' => 'float',
            'stock' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Model Booting
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = static::generateUniqueSlug($product->name);
            }
        });

        static::updating(function (Product $product) {
            if ($product->isDirty('name') && empty($product->slug)) {
                $product->slug = static::generateUniqueSlug($product->name);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Unique Slug Generator
    |--------------------------------------------------------------------------
    */

    public static function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (static::withTrashed()
            ->where('slug', $slug)
            ->exists()) {

            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /*
    |--------------------------------------------------------------------------
    | Product Pricing
    |--------------------------------------------------------------------------
    */

    public function getDiscountedPriceAttribute(): float
    {
        return round(
            $this->price * (1 - ($this->discount / 100)),
            2
        );
    }

    public function getDiscountAmountAttribute(): float
    {
        return round($this->price - $this->discounted_price, 2);
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->discount > 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Stock Management
    |--------------------------------------------------------------------------
    */

    public function getIsInStockAttribute(): bool
    {
        return $this->stock > 0;
    }

    public function getIsOutOfStockAttribute(): bool
    {
        return $this->stock <= 0;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'Out of Stock';
        }

        if ($this->stock <= 5) {
            return 'Low Stock';
        }

        return 'In Stock';
    }

    public function reduceStock(int $quantity): bool
    {
        if ($quantity <= 0 || $this->stock < $quantity) {
            return false;
        }

        $updated = static::whereKey($this->getKey())
            ->where('stock', '>=', $quantity)
            ->decrement('stock', $quantity);

        if ($updated) {
            $this->refresh();
            return true;
        }

        return false;
    }

    public function increaseStock(int $quantity): bool
    {
        if ($quantity <= 0) {
            return false;
        }

        $updated = static::whereKey($this->getKey())
            ->increment('stock', $quantity);

        if ($updated) {
            $this->refresh();
            return true;
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Product Status
    |--------------------------------------------------------------------------
    */

    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }

    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    public function markAsFeatured(): bool
    {
        return $this->update(['is_featured' => true]);
    }

    public function removeFromFeatured(): bool
    {
        return $this->update(['is_featured' => false]);
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock', '<=', 0);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereBetween('stock', [1, 5]);
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->where('discount', '>', 0);
    }

    public function scopeInCategory(
        Builder $query,
        string $category
    ): Builder {
        return $query->where('category', $category);
    }

    /*
    |--------------------------------------------------------------------------
    | Product Search
    |--------------------------------------------------------------------------
    */

    public function scopeSearch(
        Builder $query,
        string $search
    ): Builder {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%")
              ->orWhere('category', 'LIKE', "%{$search}%")
              ->orWhere('sku', 'LIKE', "%{$search}%");
        });
    }
        /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}