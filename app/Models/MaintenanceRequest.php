<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceRequest extends Model
{
    protected $fillable = [
        'property_id',
        'requester_id',
        'title',
        'description',
        'priority',
        'status',
        'first_response_at',
        'resolved_at',
        'closed_at',
        'requester_confirmed_at',
        'resolution_rejected_at',
        'resolution_feedback',
    ];

    protected function casts(): array
    {
        return [
            'first_response_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'requester_confirmed_at' => 'datetime',
            'resolution_rejected_at' => 'datetime', 
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(RequestUpdate::class)
            ->latest();
    }
}