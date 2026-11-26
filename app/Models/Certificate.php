<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Stores metadata for a completion certificate uploaded by a BBC user
 * for a completed reservation. The file itself lives in private storage.
 */
class Certificate extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'reservation_id',
        'uploaded_by',
        'file_path',
        'original_filename',
        'uploaded_at',
    ];

    /**
     * Hide internal private disk paths if serialized to array/JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'file_path',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
    ];

    /**
     * Completed reservation associated with this certificate.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    /**
     * BBC user account that uploaded this certificate.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
