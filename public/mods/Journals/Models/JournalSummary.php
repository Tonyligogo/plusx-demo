<?php

namespace Modules\Journals\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JournalSummary extends Model
{
    use HasUuids;

    protected $table = 'journal_summaries';

    protected $fillable = [
        'tenant_id',
        'period_start',
        'period_end',
        'summary_type',
        'total_debits',
        'total_credits',
        'net_balance',
        'breakdown',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'total_debits' => 'decimal:4',
        'total_credits' => 'decimal:4',
        'net_balance' => 'decimal:4',
        'breakdown' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }
}
