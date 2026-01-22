<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $casts = [
        'tags' => 'array',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
    ];

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'sku',
        'category',
        'brand',
        'device_type',
        'is_featured',
        'tags',
        'image_path',
    ];

    public function getImageUrlAttribute(): string
    {
        return $this->image_path ? asset('storage/' . ltrim($this->image_path, '/')) : asset('images/placeholder-product.png');
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) return 'Agotado';
        if ($this->stock <= 3) return 'Bajo stock';
        return 'En stock';
    }
}
