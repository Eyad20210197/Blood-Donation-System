<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CityRequest;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administrator CRUD operations for Cities (FR-03).
 */
class CityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $citiesQuery = City::withCount(['users', 'bloodBankCenters'])->orderBy('name');

        if ($search !== '') {
            $citiesQuery->where('name', 'like', '%' . $search . '%');
        }

        $cities = $citiesQuery->paginate(10)->withQueryString();

        return view('admin.cities.index', [
            'cities' => $cities,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.cities.create');
    }

    public function store(CityRequest $request): RedirectResponse
    {
        City::create($request->validated());

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'City added successfully.');
    }

    public function edit(City $city): View
    {
        return view('admin.cities.edit', [
            'city' => $city,
        ]);
    }

    public function update(CityRequest $request, City $city): RedirectResponse
    {
        $city->update($request->validated());

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'City updated successfully.');
    }

    /**
     * Delete a city only when it is not referenced by any donor or blood bank center (FR-03.2).
     */
    public function destroy(City $city): RedirectResponse
    {
        if ($city->users()->exists() || $city->bloodBankCenters()->exists()) {
            return redirect()
                ->route('admin.cities.index')
                ->with('error', 'Cannot delete this city because it is referenced by existing donors or blood bank centers.');
        }

        $city->delete();

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'City deleted successfully.');
    }
}
