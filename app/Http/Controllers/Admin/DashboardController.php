<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodBankCenter;
use App\Models\City;
use App\Models\DonationType;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;

/**
 * Displays the Administrator overview dashboard.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $donorRoleId = Role::where('name', Role::NAME_DONOR)->value('id');

        return view('admin.dashboard', [
            'citiesCount' => City::count(),
            'centersCount' => BloodBankCenter::count(),
            'donationTypesCount' => DonationType::count(),
            'donorsCount' => $donorRoleId ? User::where('role_id', $donorRoleId)->count() : 0,
            'reservationsCount' => Reservation::count(),
        ]);
    }
}
