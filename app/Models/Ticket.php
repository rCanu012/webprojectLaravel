<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ticket extends Model
{
    use HasFactory;

    // On autorise le remplissage de ces champs
    protected $fillable = [
        'client_id',
        'project_id',
        'name',
        'description',
        'status',
        'priority',
        'type',
        'time_spent'
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function getFormattedTimeAttribute()
    {
        $hours = floor($this->time_spent);
        $minutes = ($this->time_spent - $hours) * 60;
        
        if ($hours == 0) {
            return "{$minutes}m";
        }
        
        return "{$hours}h " . ($minutes > 0 ? "{$minutes}m" : "");
    }
}