<?php

namespace App\Models;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Owner extends Model
{
    // protected static function booted(): void
    // {
    //     $tenant = Filament::getTenant();
    //     static::addGlobalScope('team', function (Builder $query) use ($tenant) {
    //         $query->where('team_id', $tenant->id);
    //     });
    // }

    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }

    /**
     * Get the user that owns the Owner
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
