<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

/**
 * Record-level authorization rules for Certificate downloads (FR-10, BR-11).
 */
class CertificatePolicy
{
    /**
     * Determine whether the user can download the certificate file.
     * Only the donor who owns the completed reservation may download its certificate.
     */
    public function download(User $user, Certificate $certificate): bool
    {
        if (! $user->isDonor()) {
            return false;
        }

        $reservation = $certificate->reservation;

        return $reservation !== null && (int) $reservation->donor_id === (int) $user->id;
    }
}
