<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Artisan extends Model
{
    protected $fillable = [
        'user_id',
        'business_name',
        'nin_number',
        'nin_verified',
        'phone_verified',
        'profile_image',
        'bio',
        'location',
        'status',
        'average_rating',
        'reviews_count',
        'hourly_rate',
        'years_of_experience',
        'rejection_reason',
    ];

    protected $casts = [
        'nin_verified' => 'boolean',
        'phone_verified' => 'boolean',
        'average_rating' => 'float',
        'hourly_rate' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the artisan profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the skills for the artisan.
     */
    public function artisanSkills(): HasMany
    {
        return $this->hasMany(ArtisanSkill::class);
    }

    /**
     * Get the skills for the artisan.
     */
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'artisan_skills')
            ->withPivot(['price_per_service', 'experience_years', 'description', 'is_active'])
            ->withTimestamps();
    }

    /**
     * Get the bookings for the artisan.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the reviews for the artisan.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Check if artisan is verified.
     */
    public function isVerified(): bool
    {
        return $this->nin_verified && $this->phone_verified && $this->status === 'approved';
    }
}
