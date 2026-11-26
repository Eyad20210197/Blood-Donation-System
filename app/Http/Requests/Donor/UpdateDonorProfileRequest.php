<?php

namespace App\Http\Requests\Donor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates donor profile updates (FR-06.3).
 */
class UpdateDonorProfileRequest extends FormRequest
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
        $donorId = $this->user()?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($donorId),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'national_id' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'national_id')->ignore($donorId),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }
}
