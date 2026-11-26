<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\DonorRegistrationRequest;
use App\Models\City;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Handles donor self-registration (FR-02, FR-06).
 */
class RegisterController extends Controller
{
    /**
     * Show the donor registration form.
     */
    public function create(): View
    {
        $cities = City::orderBy('name')->get();

        return view('auth.register', [
            'cities' => $cities,
        ]);
    }

    /**
     * Register a new donor account, hash the password, assign the 'donor' role
     * server-side, and log the donor in.
     */
    public function store(DonorRegistrationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $donorRole = Role::where('name', Role::NAME_DONOR)->firstOrFail();

        $donor = new User([
            'city_id' => $validated['city_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'national_id' => $validated['national_id'],
        ]);

        // Assign role_id explicitly server-side to prevent privilege escalation
        $donor->role_id = $donorRole->id;
        $donor->save();

        Auth::login($donor);
        $request->session()->regenerate();

        return redirect()
            ->route('donor.dashboard')
            ->with('success', 'Your donor account has been created successfully.');
    }
}
