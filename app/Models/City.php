<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents an administrator-managed city used by donors and blood bank centers.
 */
class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Donors located in this city.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'city_id');
    }

    /**
     * Blood bank centers located in this city.
     */
    public function bloodBankCenters(): HasMany
    {
        return $this->hasMany(BloodBankCenter::class, 'city_id');
    }
}
