<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\DonationType;
use App\Services\EligibilityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Displays donation types, minimum intervals, medical precautions, and the donor's
 * calculated next eligible date per type (FR-07.1, FR-08).
 */
class DonationTypeController extends Controller
{
    public function index(Request $request, EligibilityService $eligibilityService): View
    {
        $donor = $request->user();
        $donationTypes = DonationType::orderBy('name')->get();

        $nextEligibleDates = [];
        foreach ($donationTypes as $type) {
            $nextEligibleDates[$type->id] = $eligibilityService->getNextEligibleDate($donor, $type);
        }

        return view('donor.donation-types.index', [
            'donationTypes' => $donationTypes,
            'nextEligibleDates' => $nextEligibleDates,
            'today' => now(config('app.timezone', 'UTC'))->startOfDay(),
        ]);
    }
}
