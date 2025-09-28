<?php

namespace Modules\Accounts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Models\Tenant;
// use Modules\Accounts\Database\Factories\AccountsFactory;

class Account extends Model
{
    use HasFactory;
    protected $table = 'accounts';
    protected $keyType = 'string'; // because id is uuid
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'account_code',
        'account_name',
        'account_type',
        'account_subtype',
        'parent_account_id',
        'is_active',
        'is_system',
        'description',
        'opening_balance',
        'normal_balance',
        'tenant_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_system' => 'boolean',
        'opening_balance' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
    protected static function booted()
{
    static::creating(function ($account) {
        if (empty($account->tenant_id)) {
            $account->tenant_id = tenant()?->id ?? auth()->user()?->tenant_id;
        }
    });
}
public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function parent()
{
    return $this->belongsTo(Account::class, 'parent_account_id');
}

public function children()
{
    return $this->hasMany(Account::class, 'parent_account_id');
}

public function journalEntries()
{
    return $this->hasMany(\Modules\Journals\Models\JournalEntry::class, 'account_id');
}

}
