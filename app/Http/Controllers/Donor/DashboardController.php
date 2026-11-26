<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Displays the Donor portal overview dashboard.
 */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $donor = $request->user()->load('city');

        $pendingCount = $donor->reservations()->where('status', Reservation::STATUS_PENDING)->count();
        $completedCount = $donor->reservations()->where('status', Reservation::STATUS_COMPLETED)->count();
        $certificatesCount = Certificate::whereHas('reservation', function ($query) use ($donor) {
            $query->where('donor_id', $donor->id);
        })->count();

        return view('donor.dashboard', [
            'donor' => $donor,
            'pendingCount' => $pendingCount,
            'completedCount' => $completedCount,
            'certificatesCount' => $certificatesCount,
        ]);
    }
}
