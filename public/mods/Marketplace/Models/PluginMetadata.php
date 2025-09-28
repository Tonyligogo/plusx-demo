<?php

namespace Modules\Marketplace\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PluginMetadata extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'plugins_metadata';

    protected $fillable = [
        'name',
        'slug',
        'version',
        'author_name',
        'author_email',
        'description',
        'icon',
        'source_url',
        'status',
        'installable',
        'pricing_type',
        'price',
        'currency',
        'billing_interval'
    ];

    protected $casts = [
        'installable' => 'boolean',
        'price' => 'decimal:2',
    ];

    /** 
     * Check if plugin is approved 
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if plugin is pending review
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if plugin is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /** 
     * Helpers 
     */
    public function isFree(): bool
    {
        return $this->pricing_type === 'free';
    }

    public function isOneTime(): bool
    {
        return $this->pricing_type === 'one_time';
    }

    public function isSubscription(): bool
    {
        return $this->pricing_type === 'subscription';
    }
}
