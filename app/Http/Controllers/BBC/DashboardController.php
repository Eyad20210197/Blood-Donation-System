<?php

namespace App\Http\Controllers\BBC;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Displays the Blood Bank Center (BBC) daily operations dashboard.
 */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $center = $request->user()->bloodBankCenter?->load('city');
        $today = now()->toDateString();

        $todayPendingCount = 0;
        $todayCompletedCount = 0;

        if ($center) {
            $todayPendingCount = $center->reservations()
                ->whereDate('scheduled_date', $today)
                ->where('status', Reservation::STATUS_PENDING)
                ->count();

            $todayCompletedCount = $center->reservations()
                ->whereDate('scheduled_date', $today)
                ->where('status', Reservation::STATUS_COMPLETED)
                ->count();
        }

        return view('bbc.dashboard', [
            'center' => $center,
            'today' => $today,
            'todayPendingCount' => $todayPendingCount,
            'todayCompletedCount' => $todayCompletedCount,
        ]);
    }
}
