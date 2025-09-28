<?php

namespace Modules\Marketplace\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Marketplace\Models\PluginMetadata;
use Modules\Marketplace\Models\PluginInstallation;
use Modules\Marketplace\Services\PluginInstaller;


class PluginInstallController extends Controller
{
    public function install($id)
    {
        $plugin = PluginMetadata::findOrFail($id);

        
        // Only approved / installable plugins allowed
        if ($plugin->status !== 'approved' || !$plugin->installable) {
            return back()->with('error', 'Plugin is not installable.');
        }
        
        // Prevent duplicate install per user
        $already = PluginInstallation::where('plugin_id', $plugin->id)
        ->where('installed_by', Auth::id())
        ->exists();
        
        if ($already) {
            return back()->with('info', 'Plugin already installed.');
        }

        $installer = app(PluginInstaller::class);

        try {
            $installer->installFromMetadata($plugin, Auth::user());
            return redirect()->route('my-apps.index')
                     ->with('success', "{$plugin->name} installed successfully!");
        } catch (\Throwable $e) {
            \Log::error("Plugin install failed: ".$e->getMessage(), ['plugin_id' => $plugin->id]);
            return back()->with('error', 'Installation failed: '.$e->getMessage());
        }
    }
}
