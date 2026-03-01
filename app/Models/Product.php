<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku', 'name', 'category_id', 'description', 
        'purchase_price', 'selling_price', 'stock', 
        'minimum_stock', 'unit', 'expired_date', 'is_active',
        'image'
    ];

    protected $casts = [
        'expired_date' => 'date',
        'is_active' => 'boolean',
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'minimum_stock');
    }

    public function scopeExpiringSoon($query)
    {
        return $query->where('expired_date', '<=', now()->addMonths(3))
                     ->where('expired_date', '>', now());
    }
}
