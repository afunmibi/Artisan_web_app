<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
    ];

    /**
     * Get the artisan skills for the skill.
     */
    public function artisanSkills(): HasMany
    {
        return $this->hasMany(ArtisanSkill::class);
    }

    /**
     * Get the artisans that offer this skill.
     */
    public function artisans(): BelongsToMany
    {
        return $this->belongsToMany(Artisan::class, 'artisan_skills')
            ->withPivot(['price_per_service', 'experience_years', 'description', 'is_active'])
            ->withTimestamps();
    }

    /**
     * Get the bookings for this skill.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
