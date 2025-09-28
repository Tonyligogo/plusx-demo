<?php

namespace Modules\Sales\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Customer extends Model
{
    use HasFactory, HasUuids;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'customer_code',
    ];

    /**
     * Boot function for the model.
     *
     * Automatically generates a UUID when creating a new customer.
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            // Auto-generate customer_code if not provided
            if (empty($model->customer_code)) {
                $model->customer_code = self::generateCustomerCode();
            }
        });
    }

    /**
     * Generate a unique customer code.
     *
     * Format: CUST-XXXXXX (random alphanumeric)
     *
     * @return string
     */
    public static function generateCustomerCode()
    {
        do {
            $code = 'CUST-' . strtoupper(Str::random(6));
        } while (self::where('customer_code', $code)->exists());

        return $code;
    }
}
