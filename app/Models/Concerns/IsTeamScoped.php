<?php

namespace App\Models\Concerns;

use App\Models\Team;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait IsTeamScoped
{
    protected static function booted(): void
    {
        // 1. GLOBAL SCOPE: Ensures all SELECT queries are filtered by the current team_id.
        static::addGlobalScope('team', function (Builder $builder) {
            // Only apply the scope if a user is authenticated and has a current team selected.
            if (Auth::check() && Auth::user()->currentTeam) {
                // Get the table name dynamically
                $tableName = (new static)->getTable();
                
                $builder->where("{$tableName}.team_id", Auth::user()->currentTeam->id);
            }
        });

        // 2. CREATING EVENT: Automatically sets the team_id when a new record is created.
        static::creating(function ($model) {
            if (Auth::check() && Auth::user()->currentTeam) {
                $model->team_id = Auth::user()->currentTeam->id;
            } else {
                throw new \Exception('Cannot create a model without an active team context.');
            }
        });
    }

    /**
     * Eloquent relationship to the Team model.
     */
    public function team()
    {
        return $this->belongsTo(Team::class); 
    }
}