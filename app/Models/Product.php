<?php

namespace App\Models;
 
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property float $price
 * 
 
 */
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'image',
        'description',
        'description_ar',
        'kcal',
        'review',
        'price',
        'ingredients',
        'ingredients_ar',
        'category_id',
    ];
    protected $casts = [
    'ingredients' => 'array',
    'ingredients_ar' => 'array',
];

    public function getImageUrlAttribute(): string
    {
        return app(\App\Support\Media\ImageUrlResolver::class)->resolve(
            $this->image,
            'images/products/image1.jpg'
        );
    }

    public function getImageSrcsetAttribute(): string
    {
        return app(\App\Support\Media\ImageUrlResolver::class)->srcset(
            $this->image,
            'images/products/image1.jpg'
        );
    }

    public function getDisplayNameAttribute(): string
    {
        return app()->isLocale('ar') && filled($this->name_ar)
            ? (string) $this->name_ar
            : (string) $this->name;
    }

    public function getDisplayDescriptionAttribute(): ?string
    {
        if (app()->isLocale('ar') && filled($this->description_ar)) {
            return (string) $this->description_ar;
        }

        return $this->description;
    }

    /** @return array<int|string, mixed> */
    public function getDisplayIngredientsAttribute(): array
    {
        if (app()->isLocale('ar') && is_array($this->ingredients_ar) && $this->ingredients_ar !== []) {
            return $this->ingredients_ar;
        }

        return is_array($this->ingredients) ? $this->ingredients : [];
    }


       /**
        * Summary of category
        * @return BelongsTo<Category, $this>
        */
       public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

       /**
        * Summary of order
        * @return HasMany<Order, $this>
        */
       public function order()
    {
        return $this->hasMany(Order::class);
    }
    
/**
 * @return BelongsToMany<User, $this, Favorite>
 */
public function favoritedBy()
{
    return $this->belongsToMany(User::class, 'favorites')
                ->using(Favorite::class)
                ->withTimestamps();
}

/**
 * Summary of carts
 * @return HasMany<Cart, $this>
 */
public function carts():HasMany
{
    return $this->hasMany(Cart::class);
}

protected static function boot()
{
    parent::boot();

    static::creating(function ($product) {

        $last = self::latest('id')->first();

        if (!$last) {
            $number = 1;
        } else {
            $lastNumber = (int) str_replace('PRODUCT-', '', $last->slug);
            $number = $lastNumber + 1;
        }

       $product->slug = 'PRODUCT-' . str_pad((string)$number, 4, '0', STR_PAD_LEFT);
    });
}

 

}
