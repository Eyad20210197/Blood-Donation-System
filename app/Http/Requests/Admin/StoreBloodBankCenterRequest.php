<?php

namespace App\Http\Requests\Admin;

use App\Models\BloodBankCenter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates Blood Bank Center + linked BBC user account creation (FR-04).
 */
class StoreBloodBankCenterRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:255'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'address' => ['required', 'string', 'max:1000'],
            'contact_number' => ['required', 'string', 'max:20'],
            'type' => [
                'required',
                'string',
                Rule::in([BloodBankCenter::TYPE_GOVERNMENT, BloodBankCenter::TYPE_PRIVATE]),
            ],
            'bbc_email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'bbc_password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
