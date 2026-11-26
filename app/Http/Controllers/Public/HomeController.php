<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BloodBankCenter;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Handles public guest pages for browsing registered blood bank centers (FR-01).
 */
class HomeController extends Controller
{
    /**
     * Display registered blood bank centers with optional city filtering.
     */
    public function index(Request $request): View
    {
        $cities = City::orderBy('name')->get();
        $selectedCityId = $request->filled('city_id') ? (int) $request->query('city_id') : null;

        $centersQuery = BloodBankCenter::with('city')->orderBy('name');

        if ($selectedCityId !== null) {
            $centersQuery->where('city_id', $selectedCityId);
        }

        $centers = $centersQuery->paginate(10)->withQueryString();

        return view('public.home', [
            'cities' => $cities,
            'centers' => $centers,
            'selectedCityId' => $selectedCityId,
        ]);
    }
}
