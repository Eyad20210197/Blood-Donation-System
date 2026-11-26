<?php

namespace App\Http\Requests\Donor;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates donor appointment booking submission fields (FR-07).
 * Note: Past-date and donation-gap eligibility checks are enforced inside ReservationService.
 */
class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isDonor() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'center_id' => ['required', 'integer', 'exists:blood_bank_centers,id'],
            'donation_type_id' => ['required', 'integer', 'exists:donation_types,id'],
            'scheduled_date' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
