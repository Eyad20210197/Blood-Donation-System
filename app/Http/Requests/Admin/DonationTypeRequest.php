<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates Donation Type creation and update requests (FR-05).
 */
class DonationTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $donationTypeId = $this->route('donation_type')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('donation_types', 'name')->ignore($donationTypeId),
            ],
            'minimum_gap_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'medical_precautions' => ['required', 'string', 'max:2000'],
        ];
    }
}
