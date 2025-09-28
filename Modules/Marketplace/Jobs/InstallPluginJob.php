<?php

namespace Modules\Marketplace\Jobs;

use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\User;
use Modules\Marketplace\Models\PluginInstallation;
use Modules\Marketplace\Models\PluginMetadata;
use Modules\Marketplace\Services\PluginInstaller;
use Illuminate\Support\Facades\Log;
class InstallPluginJob
{
    use Dispatchable;

    protected $pluginId;
    protected $userId;

    public function __construct(string $pluginId, string $userId)
    {
        $this->pluginId = $pluginId;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void {
        $plugin = PluginMetadata::findOrFail($this->pluginId);
        $user = User::find($this->userId);
        
        if (!$plugin || !$user) {
            \Log::error("Job failed: Plugin or User not found.");
            return;
        }
        
        // Only approved / installable plugins allowed
        if ($plugin->status !== 'approved' || !$plugin->installable) {
            \Log::error("You cannot install this plugin!");
            return;
        }
        
        // Prevent duplicate install per user
        $already = PluginInstallation::where('plugin_id', $plugin->id)
        ->where('installed_by', $user->id)
        ->exists();
        
        if ($already) {
            return;
        }

        $installer = app(PluginInstaller::class);

        try {
            $installer->installFromMetadata($plugin, $user);
            \Log::info("Plugin '{$plugin->name}' installed successfully for user '{$user->email}'.");
        } catch (\Throwable $e) {
            \Log::error("Plugin install failed for user '{$user->email}': " . $e->getMessage(), ['plugin_id' => $plugin->id]);
        }
    }
}
