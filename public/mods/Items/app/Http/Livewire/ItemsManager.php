<?php

namespace Modules\Items\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Core\Helpers\Hook;
use Modules\Items\Models\Item;

class ItemsManager extends Component
{
    use WithPagination;

    public $items = [];
    public $name, $price, $description, $is_active = true;
    public $itemId = null;
    public $isEditMode = false;

    // plugin fields stored here
    public $pluginFields = [];

    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'description' => 'nullable|string|max:1000',
        'is_active' => 'boolean',
    ];

    public function render()
    {
        // $items = Item::latest()->paginate(10);
        // return view('items::livewire.items-manager', compact('items'));
        // 🔹 Get dynamic fields from plugins
        $extraFields = Hook::run('items.form.register_fields');

        return view('items::livewire.items-manager', [
            'items' => $this->items,
            'extraFields' => $extraFields
        ]);
    }

    public function resetFields()
    {
        $this->name = '';
        $this->price = '';
        $this->description = '';
        $this->is_active = true;
        $this->itemId = null;
        $this->isEditMode = false;
    }
    public function mount()
    {
        // 🔹 Load items
        $this->items = Item::all();

        // 🔹 Ask plugins to register extra fields
        $extraFields = Hook::run('items.form.register_fields') ?? [];

        // 🔹 Merge into pluginFields for Livewire tracking
        if (is_array($extraFields) && !empty($extraFields)) {
            // 🔹 Merge into pluginFields for Livewire tracking
            foreach ($extraFields as $field => $default) {
                $this->pluginFields[$field] = $default;
            }
        }
    }

    public function store()
    {
        $this->validate();

        $item = Item::create([
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

         // 🔹 Allow plugins to handle custom save actions
        Hook::run('items.form.save', $item, $this->pluginFields );

        session()->flash('success', 'Item created successfully.');
        // reset 
        $this->pluginFields = [];
        $this->resetFields();
        // Remount to let plugin register its fields
        $this->mount();
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $this->itemId = $item->id;
        $this->name = $item->name;
        $this->price = $item->price;
        $this->description = $item->description;
        $this->is_active = $item->is_active;
        $this->isEditMode = true;
    }

    public function update()
    {
        $this->validate();

        $item = Item::findOrFail($this->itemId);

        $item->update([
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        // 🔹 Allow plugins to handle custom update actions
        Hook::run('items.form.update', $item);

        session()->flash('success', 'Item updated successfully.');
        $this->resetFields();
    }

    public function delete($id)
    {
        Item::findOrFail($id)->delete();
        session()->flash('success', 'Item deleted successfully.');
    }
}
