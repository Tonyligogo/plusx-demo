<?php

namespace Modules\Journals\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Models\Tenant;
use App\Models\User;

class JournalApiToken extends Model
{
    use HasFactory;

    protected $table = 'journal_api_tokens';
    protected $keyType = 'string'; // UUID
    public $incrementing = false;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'name',
        'token',
        'abilities',
        'last_used_at',
        'expires_at',
    ];

    protected $casts = [
        'abilities'   => 'array',
        'last_used_at'=> 'datetime',
        'expires_at'  => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }

            if (empty($model->token)) {
                $model->token = hash('sha256', Str::random(60));
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function hasAbility(string $ability): bool
    {
        if ($this->abilities === ['*']) {
            return true; // super token
        }

        return in_array($ability, $this->abilities ?? []);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
