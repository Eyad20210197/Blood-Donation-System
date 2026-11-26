<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administrator read-only directory and search for registered Donors (FR-06.4).
 */
class DonorController extends Controller
{
    public function index(Request $request): View
    {
        $cities = City::orderBy('name')->get();
        $selectedCityId = $request->filled('city_id') ? (int) $request->query('city_id') : null;
        $search = trim((string) $request->query('search', ''));

        $donorRoleId = Role::where('name', Role::NAME_DONOR)->value('id');

        $donorsQuery = User::query()
            ->select(['id', 'role_id', 'city_id', 'name', 'email', 'phone', 'national_id', 'created_at'])
            ->where('role_id', $donorRoleId)
            ->with('city')
            ->withCount('reservations')
            ->orderByDesc('created_at');

        if ($selectedCityId !== null) {
            $donorsQuery->where('city_id', $selectedCityId);
        }

        if ($search !== '') {
            $donorsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('national_id', 'like', '%' . $search . '%');
            });
        }

        $donors = $donorsQuery->paginate(12)->withQueryString();

        return view('admin.donors.index', [
            'donors' => $donors,
            'cities' => $cities,
            'selectedCityId' => $selectedCityId,
            'search' => $search,
        ]);
    }
}
