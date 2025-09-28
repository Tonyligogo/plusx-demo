<?php

namespace Modules\Sales\Http\Livewire\Customers;

use Livewire\Component;
use Modules\Sales\Models\Customer;
use Illuminate\Validation\Rule;

class CustomerForm extends Component
{
    public $customer_id;
    public $name;
    public $email;
    public $phone;
    public $address;

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->ignore($this->customer_id, 'id'),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('customers', 'phone')->ignore($this->customer_id, 'id'),
            ],
            'address' => 'nullable|string|max:500',
        ];
    }

    public function mount($customer_id = null)
    {
        if ($customer_id) {
            $customer = Customer::findOrFail($customer_id);
            $this->customer_id = $customer->id;
            $this->name = $customer->name;
            $this->email = $customer->email;
            $this->phone = $customer->phone;
            $this->address = $customer->address;
        }
    }

    public function save()
    {
        $this->validate();

        Customer::updateOrCreate(
            ['id' => $this->customer_id],
            [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
            ]
        );

        session()->flash(
            'success',
            $this->customer_id ? 'Customer updated successfully.' : 'Customer created successfully.'
        );

        $this->dispatch('customerSaved');

        return redirect()->route('customers.index');
    }

    public function render()
    {
        return view('sales::livewire.customers.customer-form');
    }
}
