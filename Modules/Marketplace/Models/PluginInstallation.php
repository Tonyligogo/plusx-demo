<?php

namespace Modules\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class PluginInstallation extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'plugin_installations';

    protected $fillable = [
        'plugin_id',
        'plugin_name',
        'installed_by',
        'version',
        'status',
        'payment_status',
        'transaction_id',
        'subscription_id',
        'next_billing_date',
    ];

    protected $casts = [
        'next_billing_date' => 'datetime',
    ];

    // Relationships
    public function plugin()
    {
        return $this->belongsTo(PluginMetadata::class, 'plugin_id');
    }

    public function installer()
    {
        return $this->belongsTo(\App\Models\User::class, 'installed_by');
    }
}
