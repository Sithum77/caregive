<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    public const STATUSES = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];

    protected $fillable = [
        'user_id',
        'caregiver_id',
        'name',
        'email',
        'phone',
        'district',
        'state',
        'patient_name',
        'gender',
        'age',
        'report_path',
        'preferred_date',
        'preferred_time',
        'message',
        'status',
    ];

    /**
     * Get the user who submitted this booking, if authenticated.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the selected caregiver for this booking.
     */
    public function caregiver(): BelongsTo
    {
        return $this->belongsTo(Caregiver::class);
    }

    /**
     * Return a Bootstrap badge class for the booking status.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Confirmed' => 'bg-primary',
            'Completed' => 'bg-success',
            'Cancelled' => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    }
}
