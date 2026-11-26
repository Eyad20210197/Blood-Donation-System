<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

/**
 * Record-level authorization rules for Reservation models (BR-08, BR-09, BR-11).
 */
class ReservationPolicy
{
    /**
     * Determine whether the user can view a specific reservation.
     * - Donors may only view their own reservations.
     * - BBC users may only view reservations belonging to their linked center.
     */
    public function view(User $user, Reservation $reservation): bool
    {
        if ($user->isDonor()) {
            return (int) $reservation->donor_id === (int) $user->id;
        }

        if ($user->isBbc()) {
            $centerId = $user->bloodBankCenter?->id;

            return $centerId !== null && (int) $reservation->center_id === (int) $centerId;
        }

        return false;
    }

    /**
     * Determine whether the user can cancel a reservation.
     * Only the owning donor may request cancellation (state check enforced in ReservationService).
     */
    public function cancel(User $user, Reservation $reservation): bool
    {
        return $user->isDonor() && (int) $reservation->donor_id === (int) $user->id;
    }

    /**
     * Determine whether the BBC user can confirm completion of a reservation.
     * Only the BBC linked to the reservation's center may confirm completion.
     */
    public function complete(User $user, Reservation $reservation): bool
    {
        if (! $user->isBbc()) {
            return false;
        }

        $centerId = $user->bloodBankCenter?->id;

        return $centerId !== null && (int) $reservation->center_id === (int) $centerId;
    }

    /**
     * Determine whether the BBC user can upload a certificate for a reservation.
     * Only the BBC linked to the reservation's center may upload its certificate.
     */
    public function uploadCertificate(User $user, Reservation $reservation): bool
    {
        return $this->complete($user, $reservation);
    }
}
