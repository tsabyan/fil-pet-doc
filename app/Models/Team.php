<?php

namespace App\Models;

use App\Observers\TeamObserver;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[ObservedBy(TeamObserver::class)]
class Team extends Model
{
    /**
     * The members that belong to the Team
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Get all of the owners for the Team
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function owners(): HasMany
    {
        return $this->hasMany(Owner::class);
    }

    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }

    public function tools(): HasMany
    {
        return $this->hasMany(Tool::class);
    }
}
