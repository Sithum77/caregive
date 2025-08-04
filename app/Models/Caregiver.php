<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caregiver extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialty',
        'experience_years',
        'rate_per_day',
        'service_area',
        'image',
    ];

    /**
     * Get the image path with a default fallback.
     */
    public function imageUrl(): string
    {
        return asset($this->image ?: 'images/c1.jpg');
    }

    /**
     * Bookings assigned to this caregiver.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
