<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a system authorization role ('admin', 'donor', or 'bbc').
 */
class Role extends Model
{
    use HasFactory;

    public const NAME_ADMIN = 'admin';
    public const NAME_DONOR = 'donor';
    public const NAME_BBC = 'bbc';

    protected $fillable = [
        'name',
    ];

    /**
     * Users assigned to this role.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
