<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a donation category (e.g., Whole Blood, Platelets, Plasma)
 * with its configured minimum interval in days and medical precautions.
 */
class DonationType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'minimum_gap_days',
        'medical_precautions',
    ];

    protected $casts = [
        'minimum_gap_days' => 'integer',
    ];

    /**
     * Reservations booked under this donation type.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'donation_type_id');
    }
}
