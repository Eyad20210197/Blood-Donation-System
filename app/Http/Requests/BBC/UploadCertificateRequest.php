<?php

namespace App\Http\Requests\BBC;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates BBC certificate file uploads (PDF, JPG, JPEG, PNG up to 5 MB).
 */
class UploadCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isBbc() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }
}
