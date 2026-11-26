<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Lightweight health-check endpoint verifying the Laravel application boots cleanly.
 */
class HealthCheckController extends Controller
{
    /**
     * Return application runtime health status.
     *
     * @return JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'service' => config('app.name'),
            'timezone' => config('app.timezone'),
        ]);
    }
}
