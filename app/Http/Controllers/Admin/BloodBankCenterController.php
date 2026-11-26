<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBloodBankCenterRequest;
use App\Http\Requests\Admin\UpdateBloodBankCenterRequest;
use App\Models\BloodBankCenter;
use App\Models\City;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Administrator CRUD operations for Blood Bank Centers and their linked BBC accounts (FR-04).
 */
class BloodBankCenterController extends Controller
{
    public function index(Request $request): View
    {
        $cities = City::orderBy('name')->get();
        $selectedCityId = $request->filled('city_id') ? (int) $request->query('city_id') : null;
        $search = trim((string) $request->query('search', ''));

        $centersQuery = BloodBankCenter::with(['city', 'user'])
            ->withCount('reservations')
            ->orderBy('name');

        if ($selectedCityId !== null) {
            $centersQuery->where('city_id', $selectedCityId);
        }

        if ($search !== '') {
            $centersQuery->where('name', 'like', '%' . $search . '%');
        }

        $centers = $centersQuery->paginate(10)->withQueryString();

        return view('admin.centers.index', [
            'centers' => $centers,
            'cities' => $cities,
            'selectedCityId' => $selectedCityId,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $cities = City::orderBy('name')->get();

        return view('admin.centers.create', [
            'cities' => $cities,
        ]);
    }

    /**
     * Create a new Blood Bank Center and its dedicated BBC login account inside one transaction.
     */
    public function store(StoreBloodBankCenterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $bbcRole = Role::where('name', Role::NAME_BBC)->firstOrFail();

        DB::transaction(function () use ($validated, $bbcRole) {
            $bbcUser = new User([
                'city_id' => null,
                'name' => $validated['name'],
                'email' => $validated['bbc_email'],
                'password' => Hash::make($validated['bbc_password']),
                'phone' => $validated['contact_number'],
                'national_id' => null,
            ]);
            $bbcUser->role_id = $bbcRole->id;
            $bbcUser->save();

            BloodBankCenter::create([
                'city_id' => $validated['city_id'],
                'user_id' => $bbcUser->id,
                'name' => $validated['name'],
                'address' => $validated['address'],
                'contact_number' => $validated['contact_number'],
                'type' => $validated['type'],
            ]);
        });

        return redirect()
            ->route('admin.centers.index')
            ->with('success', 'Blood Bank Center and its BBC account created successfully.');
    }

    public function show(BloodBankCenter $center): View
    {
        $center->load(['city', 'user'])->loadCount('reservations');

        return view('admin.centers.show', [
            'center' => $center,
        ]);
    }

    public function edit(BloodBankCenter $center): View
    {
        $center->load('user');
        $cities = City::orderBy('name')->get();

        return view('admin.centers.edit', [
            'center' => $center,
            'cities' => $cities,
        ]);
    }

    /**
     * Update center information and synchronize linked BBC account credentials.
     */
    public function update(UpdateBloodBankCenterRequest $request, BloodBankCenter $center): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $center) {
            $center->update([
                'city_id' => $validated['city_id'],
                'name' => $validated['name'],
                'address' => $validated['address'],
                'contact_number' => $validated['contact_number'],
                'type' => $validated['type'],
            ]);

            $bbcUser = $center->user;
            if ($bbcUser) {
                $bbcUser->name = $validated['name'];
                $bbcUser->email = $validated['bbc_email'];
                $bbcUser->phone = $validated['contact_number'];

                if (! empty($validated['bbc_password'])) {
                    $bbcUser->password = Hash::make($validated['bbc_password']);
                }

                $bbcUser->save();
            }
        });

        return redirect()
            ->route('admin.centers.index')
            ->with('success', 'Blood Bank Center updated successfully.');
    }

    /**
     * Prevent hard deletion when historical reservations exist (FR-04.7).
     */
    public function destroy(BloodBankCenter $center): RedirectResponse
    {
        if ($center->reservations()->exists()) {
            return redirect()
                ->route('admin.centers.index')
                ->with('error', 'Cannot delete this blood bank center because it has historical reservations.');
        }

        DB::transaction(function () use ($center) {
            $bbcUser = $center->user;
            $center->delete();

            if ($bbcUser && ! $bbcUser->uploadedCertificates()->exists()) {
                $bbcUser->delete();
            }
        });

        return redirect()
            ->route('admin.centers.index')
            ->with('success', 'Blood Bank Center deleted successfully.');
    }
}
