<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Represents a single scheduled donation appointment session.
 *
 * States: 'pending' -> 'completed' | 'cancelled'
 */
class Reservation extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'donor_id',
        'center_id',
        'donation_type_id',
        'reservation_number',
        'scheduled_date',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'completed_at' => 'datetime',
    ];

    /**
     * Donor who booked this reservation.
     */
    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    /**
     * Blood bank center where this donation is scheduled.
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(BloodBankCenter::class, 'center_id');
    }

    /**
     * Donation type selected for this appointment.
     */
    public function donationType(): BelongsTo
    {
        return $this->belongsTo(DonationType::class, 'donation_type_id');
    }

    /**
     * Optional completion certificate uploaded after completion confirmation.
     */
    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class, 'reservation_id');
    }

    /**
     * Scope query to completed reservations only.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope query to pending reservations only.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }
}
