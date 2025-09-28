<?php

namespace Modules\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Modules\Sales\Models\Sale;
use Modules\Product\Models\Product;

class SaleItem extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // hook that inventory plugin will hook into
//     protected static function booted()
// {
//     static::created(function ($item) {
//         if ($item->product) {
//             $item->product->decrement('quantity', $item->quantity);
//         }
//     });

//     static::deleted(function ($item) {
//         // Optional: restore stock if a sale item is removed/canceled
//         if ($item->product) {
//             $item->product->increment('quantity', $item->quantity);
//         }
//     });
// }


    /**
     * Relationship: Sale item belongs to a sale.
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Relationship: Sale item belongs to a product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Helper: Auto-calculate total price.
     */
    public function setTotalPriceAttribute($value)
    {
        $this->attributes['total_price'] = $this->quantity * $this->unit_price;
    }
}

