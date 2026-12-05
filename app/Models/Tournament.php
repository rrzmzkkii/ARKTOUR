<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    protected $fillable = [
        'created_by',
        'name',
        'game',
        'description',
        'format',
        'max_teams',
        'min_teams',
        'prize_pool',
        'registration_fee',
        'registration_start',
        'registration_end',
        'registration_deadline_at',
        'start_date',
        'schedule_announced_at',
        'cancelled_at',
        'status',
    ];

    protected $casts = [
        'registration_start' => 'date',
        'registration_end' => 'date',
        'start_date' => 'date',
        'registration_deadline_at' => 'datetime',
        'schedule_announced_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'prize_pool' => 'decimal:2',
        'registration_fee' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(MatchGame::class);
    }
}
