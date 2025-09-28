<?php

namespace Modules\Marketplace\Services;

use ZipArchive;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;
use Modules\Marketplace\Models\PluginInstallation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Nwidart\Modules\Facades\Module;


class PluginInstaller
{
    protected $modulesPath;

    public function __construct()
    {
        $this->modulesPath = base_path('Modules');
    }

    /**
     * $plugin: instance of modules_metadata (Plugin model)
     * $user: installer (App\Models\User)
     */
    public function installFromMetadata($plugin, $user)
    {
        // Lock to prevent concurrent installs
        $lockKey = "plugin_install_{$plugin->slug}";
        return Cache::lock($lockKey, 60)->block(10, function () use ($plugin, $user) {
            return $this->doInstall($plugin, $user);
        });
    }

    protected function doInstall($plugin, $user)
    {
        // Determine source: local zip or HTTP URL
        $source = $plugin->source_url; // could be a storage path or external URL
        if (!$source) {
            throw new \Exception("No source found for plugin.");
        }

        // Copy zip to temp working dir
        $tmpRoot = storage_path('app/marketplace_installs/' . Str::uuid());
        File::ensureDirectoryExists($tmpRoot, 0755, true);

        // local storage path? If it starts with 'marketplace/' it's a storage path
        if (Storage::disk('public')->exists($source)) {
            $zipPath = $tmpRoot . '/plugin.zip';
            File::put($zipPath, Storage::disk('public')->get($source));
        } else {
            throw new \Exception("Archive not found on public disk at {$source}");
        }

        // Extract safely into temp dir
        $extractDir = $tmpRoot . '/extracted';
        File::ensureDirectoryExists($extractDir, 0755, true);
        $this->extractZipSafely($zipPath, $extractDir);

        // Validate module package (must contain module.json)
        $moduleRoot = $this->locateModuleRoot($extractDir);
        $moduleJsonPath = $moduleRoot . '/module.json';
        if (!File::exists($moduleJsonPath)) {
            $this->cleanup($tmpRoot);
            throw new \Exception("module.json not found in plugin archive.");
        }

        $moduleMeta = json_decode(File::get($moduleJsonPath), true);
        if (empty($moduleMeta['alias'])) {
            $this->cleanup($tmpRoot);
            throw new \Exception("module.json missing 'alias' (module slug).");
        }

        $slug = $moduleMeta['alias'];
        $moduleName = $moduleMeta['name'];

        // Prevent overwrite of existing module
        $targetDir = $this->modulesPath . '/' . $moduleName;
        if (File::exists($targetDir)) {
            $this->cleanup($tmpRoot);
            throw new \Exception("Module directory already exists at Modules/{$moduleName}.");
        }

        // Move module folder into Modules/{slug}
        File::ensureDirectoryExists(dirname($targetDir), 0755, true);
        File::moveDirectory($moduleRoot, $targetDir);

        // Record installation in DB inside transaction
        DB::transaction(function () use ($plugin, $user, $moduleName) {
            PluginInstallation::create([
                'plugin_id' => $plugin->id,
                'plugin_name' => $moduleName,
                'installed_by' => $user->id,
                'version' => $plugin->version,
                'status' => 'installed',
            ]);
        });

        // Clean tmp files
        $this->cleanup($tmpRoot);

        return true;
    }

    protected function extractZipSafely(string $zipPath, string $dest)
    {
        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new \Exception("Unable to open ZIP archive.");
        }

        // Validate entries first
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            // Reject absolute paths and traversal
            if ($entry[0] === '/' || str_contains($entry, '..')) {
                $zip->close();
                throw new \Exception("ZIP contains unsafe entry: {$entry}");
            }
        }

        // Extract to dest
        if (!$zip->extractTo($dest)) {
            $zip->close();
            throw new \Exception("Failed to extract ZIP archive.");
        }

        $zip->close();
    }

    /**
     * Heuristic: find top-level module folder (contains module.json).
     * If module.json is at dest root, return dest; else find subfolder that has it.
     */
    protected function locateModuleRoot(string $extractedDir)
    {
        // check root
        if (File::exists($extractedDir . '/module.json')) {
            return $extractedDir;
        }

        // search first-level directories
        $entries = File::directories($extractedDir);
        foreach ($entries as $dir) {
            if (File::exists($dir . '/module.json')) {
                return $dir;
            }
        }

        // deeper search fallback
        $files = File::allFiles($extractedDir);
        foreach ($files as $file) {
            if ($file->getFilename() === 'module.json') {
                return dirname($file->getRealPath());
            }
        }

        throw new \Exception("module.json not found in the archive.");
    }

    protected function cleanup($tmpRoot)
    {
        if (File::exists($tmpRoot)) {
            File::deleteDirectory($tmpRoot);
        }
    }
}
