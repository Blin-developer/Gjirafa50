<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'name_en',
        'badge',
        'image_path',
        'regular_price',
        'discount_percentage',
        'discounted_price',
    ];

    /**
     * Get the translated name.
     */
    public function getTranslatedNameAttribute()
    {
        if (app()->getLocale() === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }

        return $this->name;
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            $regularPrice = floatval($product->regular_price ?? 0);
            $discountPercentage = floatval($product->discount_percentage ?? 0);
            $product->discounted_price = round($regularPrice - ($regularPrice * $discountPercentage / 100), 2);
        });
    }

    /**
     * Get the variants for the product.
     */
    public function variants(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
