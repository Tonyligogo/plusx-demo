<?php

namespace Modules\Inventory\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Modules\Inventory\Models\ItemStock;
use Modules\Items\Models\Item;
use Illuminate\Support\Facades\Mail;
use Modules\Inventory\Mail\LowStockAlertMail;

class StockManager extends Component
{
    protected $listeners = ['increaseStock', 'decreaseStock'];

    public function increaseStock($itemId)
    {
        $stock = ItemStock::firstOrCreate(['item_id' => $itemId]);
        $stock->increment('quantity');
        $stock->save();
    }

    public function decreaseStock($itemId)
    {
        $stock = ItemStock::firstOrCreate(['item_id' => $itemId]);
        if ($stock->quantity > 0) {
            $stock->decrement('quantity');
            $stock->save();

            if ($stock->quantity <= $stock->min_stock_level) {
                Mail::to(Auth::user()->email)
                ->send(new LowStockAlertMail($stock));
            }
        }
    }

    public function render()
    {
        // return view('inventory::livewire.stock-manager');
        $items = Item::with('stock')->get();
        return view('inventory::livewire.stock-manager', compact('items'));
    }
}
