<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory>  */
       use HasFactory;

    protected $fillable = ['name', 'name_ar', 'image'];

    /**
     * Summary of products
     * @return HasMany<Product, $this>
     */

    public function getImageUrlAttribute(): string
    {
        return app(\App\Support\Media\ImageUrlResolver::class)->resolve(
            $this->image,
            'images/categories/image1.jpg'
        );
    }

    public function getImageSrcsetAttribute(): string
    {
        return app(\App\Support\Media\ImageUrlResolver::class)->srcset(
            $this->image,
            'images/categories/image1.jpg'
        );
    }

    public function getDisplayNameAttribute(): string
    {
        return app()->isLocale('ar') && filled($this->name_ar)
            ? (string) $this->name_ar
            : (string) $this->name;
    }

    public function products():HasMany
    {
        return $this->hasMany(Product::class);
    }
}
