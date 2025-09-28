<?php

namespace Modules\Sales\Http\Livewire\Customers;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Sales\Models\Customer;

class CustomerIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingDelete = false;
    public $customerToDelete;

    protected $listeners = ['customerSaved' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmingDelete = true;
        $this->customerToDelete = $id;
    }

    public function deleteCustomer()
    {
        Customer::findOrFail($this->customerToDelete)->delete();
        $this->confirmingDelete = false;
        $this->customerToDelete = null;
        session()->flash('success', 'Customer deleted successfully.');
    }

    public function render()
    {
        $customers = Customer::query()
            ->where('name', 'like', "%{$this->search}%")
            ->orWhere('phone', 'like', "%{$this->search}%")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('sales::livewire.customers.customer-index', compact('customers'));
    }
}
