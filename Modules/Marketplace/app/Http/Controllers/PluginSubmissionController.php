<?php

namespace Modules\Marketplace\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Modules\Marketplace\Models\PluginMetadata;
use Modules\Marketplace\Http\Requests\StorePluginRequest;

class PluginSubmissionController extends Controller
{
    public function create()
    {
        return view('marketplace::submit');
    }

    public function store(StorePluginRequest $request)
    {
        $data = $request->validated();

        // Generate slug if not provided
        $slug = $data['slug'] ?? Str::slug($data['name']);
        $originalSlug = $slug;
        $i = 1;
        while (PluginMetadata::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $i++;
        }
        $data['slug'] = $slug;

        // Handle icon upload (public disk). Run `php artisan storage:link` if not done.
        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('marketplace/icons', 'public');
        }

        // Handle zip upload (stored in public so admin can access and download)
        if ($request->hasFile('source_zip')) {
            $data['zip_path'] = $request->file('source_zip')->store('marketplace/archives', 'public');
        }

        // Force default status: pending
        $data['status'] = 'pending';
        $data['installable'] = false;

        // Save plugin metadata
        $plugin = PluginMetadata::create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'version' => $data['version'] ?? '1.0.0',
            'author_name' => $data['author_name'],
            'author_email' => $data['author_email'],
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'] ?? null,
            'source_url' => $data['source_url'] ?? ($data['zip_path'] ?? null),
            'status' => 'pending',
            'installable' => false,
            'pricing_type' => $data['pricing_type'],
            'price' => $data['price'] ?? null,
            'currency' => $data['currency'] ?? 'KSH',
            'billing_interval' => $data['billing_interval'] ?? null,
        ]);

        return redirect()->route('marketplace.submit')
            ->with('success', 'Plugin submitted successfully. It will be reviewed by admins.');
    }
}
