<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Product extends Model
// {
//     //
// }
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
// class Product extends Model
// {
//     use HasFactory;
//     protected $fillable = [
//   'name','price','old_price','discount','category_id','image_path','in_stock',
//   'description','gallery_images','colors','specs',
// ];
// protected $casts = [
//   'in_stock' => 'boolean',
//   'gallery_images' => 'array',
//   'colors' => 'array',
//   'specs' => 'array',
// ];

//     public function category(): BelongsTo
//     {
//         return $this->belongsTo(Category::class);
//     }
// }


// class Product extends Model
// {
//     protected $fillable = [
//         'name','price','old_price','discount','category_id','image_path','in_stock',
//         'card_images','card_colors','card_specs',
//     ];

//     protected $casts = [
//         'in_stock' => 'boolean',
//         'card_images' => 'array',
//         'card_colors' => 'array',
//         'card_specs' => 'array',
//     ];

//     public function category()
//     {
//         return $this->belongsTo(Category::class);
//     }
// }
class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'old_price',
        'discount',
        'category_id',
        'image_path',
        'in_stock',
        'card_images',
        'card_colors',
        'card_specs',
    ];

    protected $casts = [
        'in_stock'    => 'boolean',
        'card_images' => 'array',
        'card_colors' => 'array',
        'card_specs'  => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function favoredBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}