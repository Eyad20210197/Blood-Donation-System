<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Donor\StoreReservationRequest;
use App\Models\BloodBankCenter;
use App\Models\DonationType;
use App\Models\Reservation;
use App\Services\EligibilityService;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Handles donor reservation booking, history listing, detail viewing, and cancellation (FR-07, FR-08).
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
     * List only the authenticated donor's own reservations.
     */
    public function index(Request $request): View
    {
        $reservations = $request->user()
            ->reservations()
            ->with(['center.city', 'donationType', 'certificate'])
            ->orderByDesc('scheduled_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('donor.reservations.index', [
            'reservations' => $reservations,
        ]);
    }

    /**
     * Show the appointment booking form.
     */
    public function create(Request $request): View
    {
        $donor = $request->user();
        $centers = BloodBankCenter::with('city')->orderBy('name')->get();
        $donationTypes = DonationType::orderBy('name')->get();

        $nextEligibleDates = [];
        foreach ($donationTypes as $type) {
            $nextEligibleDates[$type->id] = $this->eligibilityService->getNextEligibleDate($donor, $type);
        }

        return view('donor.reservations.create', [
            'centers' => $centers,
            'donationTypes' => $donationTypes,
            'nextEligibleDates' => $nextEligibleDates,
            'minDate' => now(config('app.timezone', 'UTC'))->toDateString(),
            'preselectedCenterId' => $request->filled('center_id') ? (int) $request->query('center_id') : null,
            'preselectedTypeId' => $request->filled('donation_type_id') ? (int) $request->query('donation_type_id') : null,
        ]);
    }

    /**
     * Submit a new booking request (rechecked server-side inside ReservationService).
     */
    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $reservation = $this->reservationService->createReservation(
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('donor.reservations.show', $reservation)
            ->with(
                'success',
                'Appointment booked successfully. Your reservation number is ' . $reservation->reservation_number . '.'
            );
    }

    /**
     * View a single reservation owned by the authenticated donor (protected by ReservationPolicy).
     */
    public function show(Reservation $reservation): View
    {
        $this->authorize('view', $reservation);

        $reservation->load(['center.city', 'donationType', 'certificate']);

        return view('donor.reservations.show', [
            'reservation' => $reservation,
        ]);
    }

    /**
     * Cancel a pending reservation owned by the authenticated donor (protected by ReservationPolicy).
     */
    public function cancel(Request $request, Reservation $reservation): RedirectResponse
    {
        $this->authorize('cancel', $reservation);

        $this->reservationService->cancelReservation($reservation, $request->user());

        return redirect()
            ->route('donor.reservations.show', $reservation)
            ->with('success', 'Your pending reservation has been cancelled.');
    }
}
