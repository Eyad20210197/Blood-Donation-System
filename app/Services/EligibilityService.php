<?php

namespace App\Services;

use App\Models\DonationType;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;

/**
 * Checks whether a donor is eligible to book or complete a donation based on
 * the minimum gap days of the selected donation type (FR-08).
 */
class EligibilityService
{
    /**
     * Calculate the donor's next eligible date for a donation type,
     * or return null if the donor has no previous completed donation of that type.
     */
    public function getNextEligibleDate(User $donor, DonationType $donationType): ?Carbon
    {
        $latestCompleted = $this->findLatestCompletedReservation($donor, $donationType);

        if (! $latestCompleted || ! $latestCompleted->completed_at) {
            return null;
        }

        return $latestCompleted->completed_at
            ->copy()
            ->startOfDay()
            ->addDays($donationType->minimum_gap_days);
    }

    /**
     * Check whether the selected scheduled date is valid and satisfies the minimum gap.
     *
     * @return array<string, mixed>
     */
    public function checkEligibility(User $donor, DonationType $donationType, $scheduledDate): array
    {
        $selectedDate = Carbon::parse($scheduledDate)->startOfDay();
        $today = Carbon::today();

        // 1. Reject past appointment dates
        if ($selectedDate->lt($today)) {
            return [
                'eligible' => false,
                'next_eligible_date' => null,
                'last_completed_at' => null,
                'message' => 'The selected appointment date cannot be in the past.',
            ];
        }

        // 2. Find latest completed reservation of the same donation type (ignores pending & cancelled)
        $latestCompleted = $this->findLatestCompletedReservation($donor, $donationType);

        if (! $latestCompleted || ! $latestCompleted->completed_at) {
            return [
                'eligible' => true,
                'next_eligible_date' => null,
                'last_completed_at' => null,
                'message' => 'You are eligible to book this donation appointment.',
            ];
        }

        // 3. Calculate next eligible date = completion date + minimum_gap_days
        $completionDate = $latestCompleted->completed_at->copy()->startOfDay();
        $nextEligibleDate = $completionDate->copy()->addDays($donationType->minimum_gap_days);

        if ($selectedDate->lt($nextEligibleDate)) {
            return [
                'eligible' => false,
                'next_eligible_date' => $nextEligibleDate->toDateString(),
                'last_completed_at' => $completionDate->toDateString(),
                'message' => 'You are not yet eligible for ' . $donationType->name
                    . '. Your last completed donation was on ' . $completionDate->toDateString()
                    . ', so your next eligible date is ' . $nextEligibleDate->toDateString() . '.',
            ];
        }

        return [
            'eligible' => true,
            'next_eligible_date' => $nextEligibleDate->toDateString(),
            'last_completed_at' => $completionDate->toDateString(),
            'message' => 'You are eligible to book this donation appointment.',
        ];
    }

    /**
     * Query the most recent completed reservation for this donor and donation type.
     */
    private function findLatestCompletedReservation(User $donor, DonationType $donationType): ?Reservation
    {
        return Reservation::where('donor_id', $donor->id)
            ->where('donation_type_id', $donationType->id)
            ->where('status', Reservation::STATUS_COMPLETED)
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->first();
    }
}
