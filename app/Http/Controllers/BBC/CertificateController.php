<?php

namespace App\Http\Controllers\BBC;

use App\Http\Controllers\Controller;
use App\Http\Requests\BBC\UploadCertificateRequest;
use App\Models\Reservation;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;

/**
 * Handles completion certificate uploads by the linked BBC user (FR-09.6, FR-10).
 */
class CertificateController extends Controller
{
    private CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    public function store(UploadCertificateRequest $request, Reservation $reservation): RedirectResponse
    {
        $this->authorize('uploadCertificate', $reservation);

        $this->certificateService->uploadCertificate(
            $reservation,
            $request->user(),
            $request->file('certificate')
        );

        return redirect()
            ->route('bbc.reservations.show', $reservation)
            ->with('success', 'Completion certificate uploaded successfully.');
    }
}
