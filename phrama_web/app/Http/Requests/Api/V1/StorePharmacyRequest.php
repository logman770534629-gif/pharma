<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Pharmacy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePharmacyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_phone' => ['required', 'string', 'max:255'],
            'owner_qualification' => ['nullable', 'string', 'max:255'],
            'practice_status' => ['nullable', Rule::in(['exist', 'none'])],
            'license_status' => [
                'required',
                'string',
                Rule::in([
                    Pharmacy::LICENSE_STATUS_ACTIVE,
                    Pharmacy::LICENSE_STATUS_PENDING,
                    Pharmacy::LICENSE_STATUS_NEW,
                    Pharmacy::LICENSE_STATUS_EXPIRED,
                    'مرخص',
                    'قيد المعاملة',
                    'جديد',
                    'منتهي',
                    'غير مرخص',
                ]),
            ],
            'license_number' => ['nullable', 'string', 'max:255'],
            'issue_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
