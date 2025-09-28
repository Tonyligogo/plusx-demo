<?php

namespace Modules\Marketplace\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Marketplace\Models\PluginMetadata;
use Nwidart\Modules\Facades\Module;
use Illuminate\Support\Facades\File;
use Modules\Marketplace\Models\PluginInstallation;


class MarketplaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plugins = PluginMetadata::where('status', 'approved')
        ->where('installable', true)
        ->get();
        return view('marketplace::index', compact('plugins'));
    }

    /**
     * Show a specific approved plugin.
     */
    public function show($id)
    {
        $plugin = PluginMetadata::where('status', 'approved')
        ->where('installable', true)
        ->findOrFail($id);
        return view('marketplace::show', compact('plugin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('marketplace::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('marketplace::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function uninstall($id)
{
    try {
        // Find installation record
        $installation = PluginInstallation::with('plugin')->findOrFail($id);

        $moduleName = $installation->plugin_name;

        $module = Module::find($moduleName);
        
        if (!$module) {
            return back()->with('error', "Plugin [{$moduleName}] not found.");
        }
        
        // Module::disable($moduleName);
        
        // Delete directory
        $modulePath = $module->getPath();
        if (File::exists($modulePath)) {
            File::deleteDirectory($modulePath);
        }

          // Delete installation record
        $installation->delete();

        return redirect()->route('my-apps.index')
                     ->with('success', "{$moduleName} uninstalled successfully!");
    } catch (\Exception $e) {
        return back()->with('error', "Uninstallation failed: " . $e->getMessage());
    }
}
}
