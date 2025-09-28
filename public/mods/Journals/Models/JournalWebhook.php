<?php

namespace Modules\Journals\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JournalWebhook extends Model
{
    use HasUuids;

    protected $table = 'journal_webhooks';

    protected $fillable = [
        'tenant_id',
        'url',
        'event',
        'secret',
        'active',
        'last_triggered_at',
        'failure_count',
    ];

    protected $casts = [
        'active' => 'boolean',
        'last_triggered_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }
}
