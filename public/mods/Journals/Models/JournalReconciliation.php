<?php

namespace Modules\Journals\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JournalReconciliation extends Model
{
    use HasUuids;

    protected $table = 'journal_reconciliations';

    protected $fillable = [
        'tenant_id',
        'journal_entry_id',
        'source_type',
        'source_id',
        'amount',
        'status',
        'metadata',
        'reconciled_at',
    ];

    protected $casts = [
        'amount' => 'decimal:4',
        'metadata' => 'array',
        'reconciled_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }
}
