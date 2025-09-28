<?php

namespace Modules\Inventory\Providers;

use Livewire\Livewire;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Modules\Core\helpers\Hook;
use Modules\Inventory\Http\Livewire\StockManager;
use Modules\Inventory\Models\ItemStock;
use Modules\Items\Models\Item;
use Nwidart\Modules\Traits\PathNamespace;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class InventoryServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Inventory';

    protected string $nameLower = 'inventory';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        Livewire::component('inventory::stock-manager', StockManager::class);
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
        
        Item::resolveRelationUsing('stock', function ($itemModel) {
            return $itemModel->hasOne(ItemStock::class, 'item_id');
        });

        // Register extra form fields
        Hook::add('items.form.register_fields', function () {
            return [
                'quantity' => 0,
                'min_stock_level' => 0,
            ];
        });
        
         // Add quantity + min_stock fields in the form
         Hook::add('items.form.fields', function () {
            return view('inventory::partials.item-fields')->render();
        });

        // Save quantity and min_stock when an item is created
        Hook::add('items.form.save', function ($item, $data) {
            ItemStock::updateOrCreate(
                ['item_id' => $item->id],
                [
                    'quantity' => $data['quantity'] ?? 0,
                    'min_stock_level' => $data['min_stock_level'] ?? 0
                ]
            );
        });

        // Save quantity and min_stock when an item is updated
        Hook::add('items.form.update', function ($item) {
            $stock = ItemStock::where('item_id', $item->id)->first();
            if ($stock && $stock->quantity <= $stock->min_stock_level) {
                // Send email alert here
                \Mail::raw(
                    "Stock Alert: {$item->name} has reached minimum stock level!",
                    function ($message) {
                        $message->to(auth()->user()->email)
                                ->subject('Low Stock Alert');
                    }
                );
            }
        });

        // update quantity when a sale is made
        Hook::add('items.sale.created', function ($saleItem) {
            $stock = ItemStock::firstOrCreate([
                'item_id' => $saleItem->product_id,
            ]);
        
            // 🔹 Reduce stock by quantity sold
            if ($stock->quantity >= $saleItem->quantity) {
                $stock->decrement('quantity', $saleItem->quantity);
                $stock->refresh(); // reload updated quantity
            } else {
                throw new \Exception("Not enough stock for product ID {$saleItem->product_id}");
            }

            // 🔹 Check if stock is below minimum
            if ($stock->quantity <= $stock->min_stock_level) {
                 // Send email alert here
                 \Mail::raw(
                    "Stock Alert: {$saleItem->name} has reached minimum stock level!",
                    function ($message) {
                        $message->to(auth()->user()->email)
                                ->subject('Low Stock Alert');
                    }
                );
            }
        });
        

        // Add quantity column in the items table
        Hook::add('items.table.columns', function () {
            return [
                '<th class="px-4 py-2 text-left">Quantity</th>',
                '<th class="px-4 py-2 text-left">Min_stock_level</th>'
            ];
        });

        // Show quantity data in the table
        Hook::add('items.table.data', function ($item) {
            $stock = ItemStock::where('item_id', $item->id)->first();
            return [
                '<td class="px-4 py-2">' . ($stock->quantity ?? 0) . '</td>',
                '<td class="px-4 py-2">' . ($stock->min_stock_level ?? 0) . '</td>'
            ];
        });

        // Add Increase/Decrease buttons in actions
        Hook::add('items.table.actions', function ($item) {
            return view('inventory::partials.item-actions', compact('item'))->render();
        });
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        // $this->commands([]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->nameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->nameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->name, 'lang'), $this->nameLower);
            $this->loadJsonTranslationsFrom(module_path($this->name, 'lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $configPath = module_path($this->name, config('modules.paths.generator.config.path'));

        if (is_dir($configPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($configPath));

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $config = str_replace($configPath.DIRECTORY_SEPARATOR, '', $file->getPathname());
                    $config_key = str_replace([DIRECTORY_SEPARATOR, '.php'], ['.', ''], $config);
                    $segments = explode('.', $this->nameLower.'.'.$config_key);

                    // Remove duplicated adjacent segments
                    $normalized = [];
                    foreach ($segments as $segment) {
                        if (end($normalized) !== $segment) {
                            $normalized[] = $segment;
                        }
                    }

                    $key = ($config === 'config.php') ? $this->nameLower : implode('.', $normalized);

                    $this->publishes([$file->getPathname() => config_path($config)], 'config');
                    $this->merge_config_from($file->getPathname(), $key);
                }
            }
        }
    }

    /**
     * Merge config from the given path recursively.
     */
    protected function merge_config_from(string $path, string $key): void
    {
        $existing = config($key, []);
        $module_config = require $path;

        config([$key => array_replace_recursive($existing, $module_config)]);
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->nameLower);
        $sourcePath = module_path($this->name, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->nameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->nameLower);

        Blade::componentNamespace(config('modules.namespace').'\\' . $this->name . '\\View\\Components', $this->nameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->nameLower)) {
                $paths[] = $path.'/modules/'.$this->nameLower;
            }
        }

        return $paths;
    }
}
