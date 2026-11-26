<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Handles uploading and downloading completion certificates (FR-10).
 */
class CertificateService
{
    /**
     * Store a certificate file privately for a completed reservation and save its record in MySQL.
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function uploadCertificate(
        Reservation $reservation,
        User $bbcUser,
        UploadedFile $file
    ): Certificate {
        $bbcCenterId = $bbcUser->bloodBankCenter?->id;

        if (! $bbcUser->isBbc() || $bbcCenterId === null || $reservation->center_id !== $bbcCenterId) {
            throw new AuthorizationException('You can only upload certificates for your own blood bank center.');
        }

        if ($reservation->status !== Reservation::STATUS_COMPLETED) {
            throw ValidationException::withMessages([
                'certificate' => 'A certificate can only be uploaded after the reservation is marked as completed.',
            ]);
        }

        if ($reservation->certificate()->exists()) {
            throw ValidationException::withMessages([
                'certificate' => 'A certificate has already been uploaded for this reservation.',
            ]);
        }

        // Store file inside storage/app/private/certificates with an auto-generated unique filename
        $storedPath = $file->store('certificates', 'private');

        return Certificate::create([
            'reservation_id' => $reservation->id,
            'uploaded_by' => $bbcUser->id,
            'file_path' => $storedPath,
            'original_filename' => $file->getClientOriginalName(),
            'uploaded_at' => now(),
        ]);
    }

    /**
     * Download a certificate file if it belongs to the logged-in donor.
     *
     * @throws AuthorizationException
     */
    public function downloadCertificate(Certificate $certificate, User $user): StreamedResponse
    {
        $reservation = $certificate->reservation;

        if (! $user->isDonor() || $reservation === null || $reservation->donor_id !== $user->id) {
            throw new AuthorizationException('You are not authorized to download this certificate.');
        }

        if (! Storage::disk('private')->exists($certificate->file_path)) {
            abort(404, 'Certificate file not found.');
        }

        return Storage::disk('private')->download(
            $certificate->file_path,
            $certificate->original_filename
        );
    }
}
