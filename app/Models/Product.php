<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sizes(): BelongsToMany
    {
        return $this->belongsToMany(Size::class)->withPivot('stock');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function coverImageUrl(): ?string
    {
        $first = $this->images->first();

        return $first?->url ?: $this->image;
    }

    public function stockForSizeName(?string $sizeName): int
    {
        if ($sizeName === null) {
            return $this->stock;
        }

        $size = $this->sizes()->where('sizes.name', $sizeName)->first();

        return $size ? (int) $size->pivot->stock : 0;
    }

    public function decreaseStock(int $quantity, ?int $sizeId = null, ?string $sizeName = null): void
    {
        if ($sizeId === null && $sizeName !== null) {
            $sizeId = $this->sizes()->where('sizes.name', $sizeName)->value('sizes.id');
        }

        if ($sizeId !== null) {
            $size = $this->sizes()->whereKey($sizeId)->first();
            $stock = max(0, ($size?->pivot->stock ?? 0) - max(1, $quantity));

            $this->sizes()->updateExistingPivot($sizeId, ['stock' => $stock]);
            $this->forceFill(['stock' => (int) $this->sizes()->sum('product_size.stock')])->save();

            return;
        }

        if ($this->sizes()->exists()) {
            $this->forceFill(['stock' => (int) $this->sizes()->sum('product_size.stock')])->save();

            return;
        }

        static::query()->whereKey($this->id)->where('stock', '>=', $quantity)->decrement('stock', $quantity);
    }
}
