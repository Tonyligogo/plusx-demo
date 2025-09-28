<?php

namespace Modules\Marketplace\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Modules\Marketplace\Models\PluginMetadata;

class PluginReviewController extends Controller
{
    public function index()
    {
        $plugins = PluginMetadata::latest()->paginate(15);
        return view('marketplace::admin.plugins.index', compact('plugins'));
    }

    public function show(PluginMetadata $plugin)
    {
        return view('marketplace::admin.plugins.show', compact('plugin'));
    }

    public function approve(PluginMetadata $plugin)
    {
        $plugin->update([
            'status' => 'approved',
            'installable' => true,
        ]);

        return redirect()->route('plugins.index')->with('success', 'Plugin approved successfully.');
    }

    public function reject(Plugin $plugin)
    {
        $plugin->update([
            'status' => 'rejected',
            'installable' => false,
        ]);

        return redirect()->route('plugins.index')->with('success', 'Plugin rejected successfully.');
    }
}
