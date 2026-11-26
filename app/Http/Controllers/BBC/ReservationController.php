<?php

namespace App\Http\Controllers\BBC;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\EligibilityService;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Handles BBC daily schedule viewing, reservation-number search, detail inspection,
 * and donation completion confirmation (FR-09).
 */
class ReservationController extends Controller
{
    private ReservationService $reservationService;

    private EligibilityService $eligibilityService;

    public function __construct(
        ReservationService $reservationService,
        EligibilityService $eligibilityService
    ) {
        $this->reservationService = $reservationService;
        $this->eligibilityService = $eligibilityService;
    }

    /**
     * Display today's scheduled reservations for the BBC's linked center,
     * or search within this center by reservation number.
     */
    public function index(Request $request): View
    {
        $center = $request->user()->bloodBankCenter;

        if (! $center) {
            abort(403, 'No Blood Bank Center is linked to your account.');
        }

        $today = now()->toDateString();
        $reservationNumber = trim((string) $request->query('reservation_number', ''));

        $query = Reservation::where('center_id', $center->id)
            ->with(['donor.city', 'donationType', 'certificate']);

        if ($reservationNumber !== '') {
            $query->where('reservation_number', $reservationNumber);
        } else {
            $query->whereDate('scheduled_date', $today);
        }

        $reservations = $query
            ->orderBy('scheduled_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('bbc.reservations.index', [
            'center' => $center,
            'today' => $today,
            'reservationNumber' => $reservationNumber,
            'reservations' => $reservations,
        ]);
    }

    /**
     * Display donor and reservation details for a reservation belonging to this BBC's center.
     */
    public function show(Reservation $reservation): View
    {
        $this->authorize('view', $reservation);

        $reservation->load(['donor.city', 'donationType', 'certificate', 'center.city']);

        $completionEligibility = $this->eligibilityService->checkEligibility(
            $reservation->donor,
            $reservation->donationType,
            now()
        );

        $isBlockedByGap = $reservation->status === Reservation::STATUS_PENDING
            && ! $completionEligibility['eligible'];

        return view('bbc.reservations.show', [
            'reservation' => $reservation,
            'completionEligibility' => $completionEligibility,
            'isBlockedByGap' => $isBlockedByGap,
        ]);
    }

    /**
     * Confirm a pending reservation as completed.
     */
    public function complete(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorize('complete', $reservation);

        $this->reservationService->completeReservation($reservation, $request->user());

        return redirect()
            ->route('bbc.reservations.show', $reservation)
            ->with('success', 'Donation confirmed as completed. You may now upload the completion certificate.');
    }
}
