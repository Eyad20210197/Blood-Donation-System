<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Donor\UpdateDonorProfileRequest;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Allows the authenticated donor to view and update their own profile (FR-06.3).
 */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $cities = City::orderBy('name')->get();

        return view('donor.profile.edit', [
            'donor' => $request->user(),
            'cities' => $cities,
        ]);
    }

    public function update(UpdateDonorProfileRequest $request): RedirectResponse
    {
        $donor = $request->user();
        $validated = $request->validated();

        $donor->name = $validated['name'];
        $donor->city_id = $validated['city_id'];
        $donor->email = $validated['email'];
        $donor->phone = $validated['phone'];
        $donor->national_id = $validated['national_id'];

        if (! empty($validated['password'])) {
            $donor->password = Hash::make($validated['password']);
        }

        $donor->save();

        return redirect()
            ->route('donor.profile.edit')
            ->with('success', 'Your profile has been updated successfully.');
    }
}
