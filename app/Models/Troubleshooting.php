<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Troubleshooting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'zone',
        'zone_slug',
        'urgency_level',
        'symptoms',
        'causes',
        'emergency_fix',
        'permanent_fix',
        'article_slug',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    protected $appends = [
        'severity',
        'root_cause',
        'quick_action',
        'permanent_solution',
    ];

    public function getSeverityAttribute(): string
    {
        return $this->urgency_level ?? 'Sedang';
    }

    public function getRootCauseAttribute(): string
    {
        return $this->causes ?? '';
    }

    public function getQuickActionAttribute(): string
    {
        return $this->emergency_fix ?? '';
    }

    public function getPermanentSolutionAttribute(): string
    {
        return $this->permanent_fix ?? '';
    }
}
