<?php

namespace Modules\Sales\Http\Livewire\Customers;

use Livewire\Component;
use Modules\Sales\Models\Customer;

class CustomerShow extends Component
{
    public $customer;

    public function mount($customer_id)
    {
        $this->customer = Customer::findOrFail($customer_id);
    }

    public function render()
    {
        return view('sales::livewire.customers.customer-show');
    }
}
