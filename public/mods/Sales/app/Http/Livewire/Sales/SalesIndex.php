<?php

namespace Modules\Sales\Http\Livewire\Sales;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Sales\Models\Sale;

class SalesIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $paymentStatus = '';
    public $dateFrom;
    public $dateTo;
    public $confirmingSaleDeletion = false;
    public $saleToDelete;

    protected $paginationTheme = 'tailwind';
    protected $listeners = ['saleSaved' => '$refresh'];

    // Reset pagination when search or filters change
    public function updatingSearch() { $this->resetPage(); }
    public function updatingPaymentStatus() { $this->resetPage(); }
    public function updatingDateFrom() { $this->resetPage(); }
    public function updatingDateTo() { $this->resetPage(); }

    /** Show confirmation modal before deletion */
    public function confirmSaleDeletion($saleId)
    {
        $this->saleToDelete = $saleId;
        $this->confirmingSaleDeletion = true;
    }

    /** Delete a sale */
    public function deleteSale()
{
    if (! $this->saleToDelete) {
        $this->confirmingSaleDeletion = false;
        return;
    }

    $sale = Sale::with('items')->find($this->saleToDelete);

    if (! $sale) {
        session()->flash('error', 'Sale not found.');
        $this->confirmingSaleDeletion = false;
        $this->saleToDelete = null;
        return;
    }

    // remove items then sale
    $sale->items()->delete();
    $sale->delete();

    $this->confirmingSaleDeletion = false;
    $this->saleToDelete = null;

    session()->flash('success', 'Sale deleted successfully.');
    $this->resetPage();
}

    public function render()
    {
        $sales = Sale::with(['customer', 'items.product'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('customer', function ($customerQuery) {
                        $customerQuery->where('name', 'like', '%' . $this->search . '%')
                                      ->orWhere('phone', 'like', '%' . $this->search . '%');
                    })
                    ->orWhere('customer_name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->paymentStatus, function ($query) {
                $query->where('payment_status', $this->paymentStatus);
            })
            ->when($this->dateFrom, function ($query) {
                $query->whereDate('created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                $query->whereDate('created_at', '<=', $this->dateTo);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('sales::livewire.sales.sales-index', [
            'sales' => $sales,
        ]);
    }
}
