<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'price', 'unit', 'location', 'image_urls',
        'stock_quantity', 'is_organic', 'rating', 'review_count', 'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'image_urls' => 'array',
            'is_organic' => 'boolean',
            'rating' => 'float',
            'stock_quantity' => 'integer',
            'review_count' => 'integer',
        ];
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }
}
