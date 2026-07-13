<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
  

    protected $fillable = [
        'name',
        'product_title',
        'barcode',
        'product_category_id',
        'product_status',
        'description',
        'width',
        'height',
        'price',
        'image_path',
        'category',
        'subcategory',
        'is_campaign',
        'discount_rate',
        'features'
    ];

    protected $casts = [
        'features' => 'array',
        'is_campaign' => 'boolean',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function getAverageRatingAttribute()
    {
        return round($this->ratings()->avg('stars') ?? 0, 1);
    }
}
