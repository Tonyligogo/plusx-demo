<?php

namespace Modules\Journals\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JournalEntryRevision extends Model
{
    use HasUuids;

    protected $table = 'journal_entry_revisions';

    protected $fillable = [
        'journal_entry_id',
        'tenant_id',
        'revised_by',
        'old_values',
        'new_values',
        'reason',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    public function revisedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'revised_by');
    }
}
