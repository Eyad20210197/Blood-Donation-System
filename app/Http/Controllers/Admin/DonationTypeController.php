<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DonationTypeRequest;
use App\Models\DonationType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Administrator CRUD operations for Donation Types (FR-05).
 */
class DonationTypeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $typesQuery = DonationType::withCount('reservations')->orderBy('name');

        if ($search !== '') {
            $typesQuery->where('name', 'like', '%' . $search . '%');
        }

        $donationTypes = $typesQuery->paginate(10)->withQueryString();

        return view('admin.donation-types.index', [
            'donationTypes' => $donationTypes,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.donation-types.create');
    }

    public function store(DonationTypeRequest $request): RedirectResponse
    {
        DonationType::create($request->validated());

        return redirect()
            ->route('admin.donation-types.index')
            ->with('success', 'Donation type created successfully.');
    }

    public function edit(DonationType $donation_type): View
    {
        return view('admin.donation-types.edit', [
            'donationType' => $donation_type,
        ]);
    }

    public function update(DonationTypeRequest $request, DonationType $donation_type): RedirectResponse
    {
        $donation_type->update($request->validated());

        return redirect()
            ->route('admin.donation-types.index')
            ->with('success', 'Donation type updated successfully.');
    }

    /**
     * Prevent hard deletion when referenced by historical reservations (FR-05.4).
     */
    public function destroy(DonationType $donation_type): RedirectResponse
    {
        if ($donation_type->reservations()->exists()) {
            return redirect()
                ->route('admin.donation-types.index')
                ->with('error', 'Cannot delete this donation type because it is referenced by existing reservations.');
        }

        $donation_type->delete();

        return redirect()
            ->route('admin.donation-types.index')
            ->with('success', 'Donation type deleted successfully.');
    }
}
