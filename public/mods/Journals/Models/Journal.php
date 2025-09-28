<?php

namespace Modules\Journals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Journal extends Model
{
    protected $table = 'journals';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'tenant_id', 'user_id', 'journal_number', 'journal_date',
        'entry_type', 'module', 'source_type', 'source_id',
        'description', 'is_posted'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id = $model->id ?? (string) Str::uuid();
        });
    }

    public function entries()
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function logs()
    {
        return $this->hasMany(JournalLog::class);
    }
}
