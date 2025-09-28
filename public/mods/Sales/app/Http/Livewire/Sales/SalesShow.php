<?php

namespace Modules\Sales\Http\Livewire\Sales;

use Livewire\Component;
use Modules\Sales\Models\Sale;

class SalesShow extends Component
{
    public $sale;

    public function mount($sale_id)
    {
        $this->sale = Sale::with(['customer', 'items.product'])
            ->findOrFail($sale_id);
    }

    public function render()
    {
        return view('sales::livewire.sales.sales-show', [
            'sale' => $this->sale,
        ]);
    }
}
