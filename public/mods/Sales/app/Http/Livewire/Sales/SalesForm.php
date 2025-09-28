<?php

namespace Modules\Sales\Http\Livewire\Sales;

use Livewire\Component;
use Modules\Sales\Models\Sale;
use Modules\Sales\Models\Customer;
use Modules\Product\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SalesForm extends Component
{
    public $sale_id;

    // Customer fields
    public $customer_mode = 'existing'; // existing | manual
    public $customer_id;
    public $customer_name;
    public $customer_email;
    public $customer_phone;
    public $customer_address;

    // Products & Items
    public $products = [];
    public $sale_items = [];

    // Totals
    public $subtotal = 0;
    public $discount = 0;
    public $tax = 0;
    public $total = 0;
    public $payment_status = 'pending'; // Default

    protected function rules()
    {
        return [
            'customer_mode' => 'required|in:existing,manual',
            'customer_id' => [
                Rule::requiredIf($this->customer_mode === 'existing'),
                'nullable',
                'exists:customers,id'
            ],
            'customer_name' => Rule::requiredIf($this->customer_mode === 'manual'),
            'customer_email' => 'nullable|email',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:500',

            'sale_items' => 'required|array|min:1',
            'sale_items.*.product_id' => 'required|exists:products,id',
            'sale_items.*.quantity' => 'required|integer|min:1',
            'sale_items.*.unit_price' => 'required|numeric|min:0',
            'sale_items.*.total_price' => 'required|numeric|min:0',

            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:paid,pending'
        ];
    }

    public function mount($sale_id = null)
    {
        $this->products = Product::orderBy('name')->get();

        if ($sale_id) {
            $sale = Sale::with('items')->findOrFail($sale_id);
            $this->sale_id = $sale->id;

            // Handle customer mode
            if ($sale->customer_id) {
                $this->customer_mode = 'existing';
                $this->customer_id = $sale->customer_id;
            } else {
                $this->customer_mode = 'manual';
                $this->customer_name = $sale->customer_name;
                $this->customer_email = $sale->customer_email;
                $this->customer_phone = $sale->customer_phone;
                $this->customer_address = $sale->customer_address;
            }

            // Load totals
            $this->discount = $sale->discount;
            $this->tax = $sale->tax;
            $this->subtotal = $sale->subtotal;
            $this->total = $sale->total;

            // Load items
            $this->sale_items = $sale->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->total_price,
                ];
            })->toArray();
        } else {
            // Default: one blank row
            $this->sale_items = [
                ['product_id' => '', 'quantity' => 1, 'unit_price' => 0, 'total_price' => 0]
            ];
        }
    }

    /** Add a new product row */
    public function addItem()
    {
        $this->sale_items[] = ['product_id' => '', 'quantity' => 1, 'unit_price' => 0, 'total_price' => 0];
    }

    /** Remove a product row */
    public function removeItem($index)
    {
        unset($this->sale_items[$index]);
        $this->sale_items = array_values($this->sale_items);
        $this->calculateTotals();
    }

    /** Update totals when sale items change */
    public function updateProductPrice($index)
    {
        if (!empty($this->sale_items[$index]['product_id'])) {
            $product = $this->products->firstWhere('id', $this->sale_items[$index]['product_id']);
            if ($product) {
                $unitPrice = (float) $product->price;
                $quantity = (int) ($this->sale_items[$index]['quantity'] ?? 1);
    
                // Always reset quantity to at least 1
                $this->sale_items[$index]['quantity'] = $quantity > 0 ? $quantity : 1;
                $this->sale_items[$index]['unit_price'] = $unitPrice;
                $this->sale_items[$index]['total_price'] = $unitPrice * $this->sale_items[$index]['quantity'];
    
                $this->calculateTotals();
            }
        }
    }
    
public function updateQuantity($index)
{
    if (!empty($this->sale_items[$index]['product_id'])) {
        $product = $this->products->firstWhere('id', $this->sale_items[$index]['product_id']);
        if ($product) {
            $unitPrice = (float) $product->price;
            $quantity = max((int) $this->sale_items[$index]['quantity'], 1); // Prevent 0 or negative values

            $this->sale_items[$index]['unit_price'] = $unitPrice;
            $this->sale_items[$index]['total_price'] = $unitPrice * $quantity;

            $this->calculateTotals();
        }
    }
}

    /** Calculate subtotal, tax, discount, and total */
    public function calculateTotals()
{
    $this->subtotal = collect($this->sale_items)->sum(function ($item) {
        return (float) ($item['total_price'] ?? 0);
    });

    // Cast discount & tax to float to avoid type errors
    $discount = (float) ($this->discount ?? 0);
    $tax = (float) ($this->tax ?? 0);

    $this->total = ($this->subtotal - $discount) + $tax;
}


    /** Save or update sale */
    public function save()
    {
        $this->validate();
        
        DB::beginTransaction();
        try {
            $sale = Sale::updateOrCreate(
                ['id' => $this->sale_id],
                [
                    'user_id' => auth()->id(),
                    'customer_id' => $this->customer_mode === 'existing' ? $this->customer_id : null,
                    'customer_name' => $this->customer_mode === 'manual' ? $this->customer_name : null,
                    'customer_email' => $this->customer_mode === 'manual' ? $this->customer_email : null,
                    'customer_phone' => $this->customer_mode === 'manual' ? $this->customer_phone : null,
                    'customer_address' => $this->customer_mode === 'manual' ? $this->customer_address : null,
                    'subtotal' => $this->subtotal,
                    'discount' => $this->discount,
                    'tax' => $this->tax,
                    'total' => $this->total,
                    'payment_status' => $this->payment_status,
                ]
            );

            // Delete old items if updating
            $sale->items()->delete();
            
            // Add items
            foreach ($this->sale_items as $item) {
                try {
                    $saleItem = $sale->items()->create([
                        'product_id'  => $item['product_id'],
                        'quantity'    => $item['quantity'],
                        'unit_price'  => $item['unit_price'],
                        'total_price' => $item['total_price'],
                    ]);
                
                    // Fire hook so inventory plugin can adjust stock
                    \Modules\Core\Helpers\Hook::run('items.sale.created', $saleItem);
                } catch (\Exception $e) {
                    session()->flash('error', 'Something went wrong: ' . $e->getMessage());
                }
            }

            DB::commit();

            session()->flash('success', $this->sale_id ? 'Sale updated successfully.' : 'Sale created successfully.');
            return redirect()->route('sales.index');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('sales::livewire.sales.sales-form', [
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }
}
