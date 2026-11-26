<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\BloodBankCenter;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Allows authenticated donors to browse and filter Blood Bank Centers before booking (FR-07.1).
 */
class CenterController extends Controller
{
    public function index(Request $request): View
    {
        $cities = City::orderBy('name')->get();
        $selectedCityId = $request->filled('city_id') ? (int) $request->query('city_id') : null;

        $centersQuery = BloodBankCenter::with('city')->orderBy('name');

        if ($selectedCityId !== null) {
            $centersQuery->where('city_id', $selectedCityId);
        }

        $centers = $centersQuery->paginate(10)->withQueryString();

        return view('donor.centers.index', [
            'cities' => $cities,
            'centers' => $centers,
            'selectedCityId' => $selectedCityId,
        ]);
    }
}
