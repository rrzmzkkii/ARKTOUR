<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'created_by',
        'name',
        'tag',
        'logo',
        'captain_name',
        'contact_email',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function matchesAsTeamOne(): HasMany
    {
        return $this->hasMany(MatchGame::class, 'team_one_id');
    }

    public function matchesAsTeamTwo(): HasMany
    {
        return $this->hasMany(MatchGame::class, 'team_two_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(TeamMember::class);
    }
}