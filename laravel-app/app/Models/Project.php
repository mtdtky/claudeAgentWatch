<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name',
        'root_path',
        'github_repo',
        'current_branch',
        'status',
        'last_activity_at',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function latestEvents(): HasMany
    {
        return $this->hasMany(Event::class)->latest('occurred_at')->limit(20);
    }

    public function refreshStatus(): void
    {
        if (!$this->last_activity_at) {
            $this->status = 'idle';
            return;
        }

        $lastError = $this->events()
            ->where('type', 'error')
            ->latest('occurred_at')
            ->first();

        $minutesSince = $this->last_activity_at->diffInMinutes(now());

        if ($lastError && $lastError->occurred_at->gt($this->last_activity_at->subMinutes(5))) {
            $this->status = 'error';
        } elseif ($minutesSince <= 5) {
            $this->status = 'active';
        } else {
            $this->status = 'idle';
        }
    }
}
