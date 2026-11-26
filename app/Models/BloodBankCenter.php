<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a registered government or private Blood Bank Center (BBC)
 * and links to exactly one BBC login account.
 */
class BloodBankCenter extends Model
{
    use HasFactory;

    public const TYPE_GOVERNMENT = 'government';
    public const TYPE_PRIVATE = 'private';

    protected $fillable = [
        'city_id',
        'user_id',
        'name',
        'address',
        'contact_number',
        'type',
    ];

    /**
     * City where this center operates.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    /**
     * Dedicated BBC user account linked to this center.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Donation reservations scheduled at this center.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'center_id');
    }
}
