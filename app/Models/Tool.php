<?php

namespace App\Models;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tool extends Model
{
    use SoftDeletes;

    protected $casts = [
        'attachment' => 'array',
    ];

    // protected static function booted(): void
    // {
    //     $tenant = Filament::getTenant();
    //     static::addGlobalScope('team', function (Builder $query) use ($tenant) {
    //         $query->where('team_id', $tenant->id);
    //     });
    // }

    /**
     * Get the team that owns the Tool
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
