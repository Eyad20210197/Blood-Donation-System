<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Allows authenticated donors to list and securely download certificates
 * belonging exclusively to their own completed reservations (FR-10.4, FR-10.5).
 */
class CertificateController extends Controller
{
    private CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    /**
     * List all completion certificates belonging to the authenticated donor.
     */
    public function index(Request $request): View
    {
        $donor = $request->user();

        $certificates = Certificate::query()
            ->whereHas('reservation', function ($query) use ($donor) {
                $query->where('donor_id', $donor->id);
            })
            ->with(['reservation.center.city', 'reservation.donationType'])
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('donor.certificates.index', [
            'certificates' => $certificates,
        ]);
    }

    /**
     * Authorize ownership and stream the private certificate file download.
     */
    public function download(Request $request, Certificate $certificate): StreamedResponse
    {
        $certificate->loadMissing('reservation');

        $this->authorize('download', $certificate);

        return $this->certificateService->downloadCertificate($certificate, $request->user());
    }
}
