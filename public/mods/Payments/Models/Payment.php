<?php

namespace Modules\Payments\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Payment extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'plugin_id',
        'pricing_type',
        'amount',
        'currency',
        'payment_provider',
        'transaction_id',
        'subscription_id',
        'next_billing_date',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function plugin()
    {
        return $this->belongsTo(\Modules\Marketplace\Models\PluginMetadata::class, 'plugin_id');
    }
}
