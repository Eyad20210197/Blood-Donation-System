<?php

namespace App\Services;

use App\Models\BloodBankCenter;
use App\Models\DonationType;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Handles creating, cancelling, and completing donation reservations (FR-07, FR-08, FR-09).
 */
class ReservationService
{
    private EligibilityService $eligibilityService;

    public function __construct(EligibilityService $eligibilityService)
    {
        $this->eligibilityService = $eligibilityService;
    }

    /**
     * Create a new pending reservation inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function createReservation(User $donor, array $data): Reservation
    {
        if (! $donor->isDonor()) {
            throw new AuthorizationException('Only registered donors can book appointments.');
        }

        return DB::transaction(function () use ($donor, $data) {
            $center = BloodBankCenter::findOrFail($data['center_id']);
            $donationType = DonationType::findOrFail($data['donation_type_id']);
            $scheduledDate = Carbon::parse($data['scheduled_date'])->startOfDay();

            $eligibility = $this->eligibilityService->checkEligibility(
                $donor,
                $donationType,
                $scheduledDate
            );

            if (! $eligibility['eligible']) {
                throw ValidationException::withMessages([
                    'scheduled_date' => $eligibility['message'],
                ]);
            }

            return Reservation::create([
                'donor_id' => $donor->id,
                'center_id' => $center->id,
                'donation_type_id' => $donationType->id,
                'reservation_number' => $this->generateUniqueReservationNumber(),
                'scheduled_date' => $scheduledDate->toDateString(),
                'status' => Reservation::STATUS_PENDING,
                'completed_at' => null,
            ]);
        });
    }

    /**
     * Cancel a pending reservation owned by the donor.
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function cancelReservation(Reservation $reservation, User $donor): Reservation
    {
        if (! $donor->isDonor() || $reservation->donor_id !== $donor->id) {
            throw new AuthorizationException('You are not authorized to cancel this reservation.');
        }

        if ($reservation->status !== Reservation::STATUS_PENDING) {
            throw ValidationException::withMessages([
                'status' => 'Only pending reservations can be cancelled.',
            ]);
        }

        $reservation->status = Reservation::STATUS_CANCELLED;
        $reservation->save();

        return $reservation;
    }

    /**
     * Confirm donation completion by the linked BBC user.
     * Also checks minimum-gap eligibility so a second pre-booked appointment
     * cannot be completed before the minimum gap days have passed.
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function completeReservation(Reservation $reservation, User $bbcUser): Reservation
    {
        $bbcCenterId = $bbcUser->bloodBankCenter?->id;

        if (! $bbcUser->isBbc() || $bbcCenterId === null || $reservation->center_id !== $bbcCenterId) {
            throw new AuthorizationException('You can only confirm reservations belonging to your own blood bank center.');
        }

        if ($reservation->status !== Reservation::STATUS_PENDING) {
            throw ValidationException::withMessages([
                'status' => 'Only pending reservations can be confirmed as completed.',
            ]);
        }

        $reservation->loadMissing(['donor', 'donationType']);

        $eligibility = $this->eligibilityService->checkEligibility(
            $reservation->donor,
            $reservation->donationType,
            now()
        );

        if (! $eligibility['eligible']) {
            throw ValidationException::withMessages([
                'status' => 'Cannot confirm completion: ' . $eligibility['message'],
            ]);
        }

        $reservation->status = Reservation::STATUS_COMPLETED;
        $reservation->completed_at = now();
        $reservation->save();

        return $reservation;
    }

    /**
     * Generate a unique reservation number (e.g. BD-20261127-A1B2C3D4).
     */
    private function generateUniqueReservationNumber(): string
    {
        do {
            $reservationNumber = 'BD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8));
        } while (Reservation::where('reservation_number', $reservationNumber)->exists());

        return $reservationNumber;
    }
}
