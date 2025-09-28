<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
// use Modules\Items\Models\Item;
use Modules\Product\Models\Product;

class ItemStock extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'item_stocks';

    protected $fillable = [
        'item_id',
        'quantity',
        'min_stock_level'
    ];

    // public function item()
    // {
    //     return $this->belongsTo(Item::class, 'item_id');
    // }
    public function item()
    {
        return $this->belongsTo(Product::class, 'item_id');
    }
}
