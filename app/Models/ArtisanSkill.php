<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArtisanSkill extends Model
{
    protected $fillable = [
        'artisan_id',
        'skill_id',
        'price_per_service',
        'experience_years',
        'description',
        'is_active',
    ];

    protected $casts = [
        'price_per_service' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the artisan that owns the skill.
     */
    public function artisan(): BelongsTo
    {
        return $this->belongsTo(Artisan::class);
    }

    /**
     * Get the skill that belongs to the artisan.
     */
    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }
}
