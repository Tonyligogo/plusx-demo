<?php

namespace Modules\Journals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JournalEntry extends Model
{
    protected $table = 'journal_entries';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'tenant_id', 'user_id', 'journal_id', 'account_id',
        'debit', 'credit', 'currency', 'exchange_rate'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id = $model->id ?? (string) Str::uuid();
        });
    }

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }
}
