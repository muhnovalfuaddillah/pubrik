<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePartCatalog extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'stock',
        'unit',
        'price',
        'minimum_stock',
        'location_bin',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'minimum_stock' => 'integer',
    ];

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->minimum_stock;
    }
}
