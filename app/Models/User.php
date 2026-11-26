<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Shared user account model for Administrators, Donors, and Blood Bank Centers (BBC).
 *
 * Security Note:
 * `role_id` is intentionally excluded from `$fillable` so user-submitted form
 * payloads cannot escalate privileges via mass assignment.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Disable remember_token column lookup because the approved schema stores
     * session state without a remember_token column.
     */
    protected $rememberTokenName = '';

    /**
     * Attributes permitted for mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'city_id',
        'name',
        'email',
        'password',
        'phone',
        'national_id',
    ];

    /**
     * Sensitive attributes hidden when serializing models to arrays or JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Role assigned to this user ('admin', 'donor', or 'bbc').
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * City associated with this donor profile (nullable for admin/BBC users).
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    /**
     * Linked Blood Bank Center record when this user is a BBC account.
     */
    public function bloodBankCenter(): HasOne
    {
        return $this->hasOne(BloodBankCenter::class, 'user_id');
    }

    /**
     * Donation reservations created by this donor.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'donor_id');
    }

    /**
     * Completion certificates uploaded by this BBC user.
     */
    public function uploadedCertificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'uploaded_by');
    }

    /**
     * Check whether this user has the given role name.
     */
    public function hasRole(string $roleName): bool
    {
        return $this->role?->name === $roleName;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::NAME_ADMIN);
    }

    public function isDonor(): bool
    {
        return $this->hasRole(Role::NAME_DONOR);
    }

    public function isBbc(): bool
    {
        return $this->hasRole(Role::NAME_BBC);
    }
}
