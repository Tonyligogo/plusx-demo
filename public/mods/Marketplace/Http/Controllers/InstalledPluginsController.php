<?php

namespace Modules\Marketplace\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Marketplace\Models\PluginInstallation;

class InstalledPluginsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = auth()->id();

        $plugins = PluginInstallation::with('plugin')
            ->where('installed_by', $userId)
            ->where('status', 'installed')
            ->get();

        return view('marketplace::my-apps.index', compact('plugins'));
    }

    /**
     * Show a specific approved plugin.
     */
    public function show($id)
    {
        $plugin = PluginInstallation::with('plugin')
        ->where('installed_by', auth()->id())
        ->findOrFail($id);

        return view('marketplace::my-apps.show', compact('plugin'));
    }

}
