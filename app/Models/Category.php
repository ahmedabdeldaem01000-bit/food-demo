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

    protected $fillable = ['name', 'image'];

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

    public function products():HasMany
    {
        return $this->hasMany(Product::class);
    }
}
