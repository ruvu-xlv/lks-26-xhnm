<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoanApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'umkm_id' => ['required', 'string', 'exists:umkms,id'],
            'amount' => ['required', 'numeric', 'min:1000000'],
            'interest_rate' => ['required', 'numeric', 'between:0,100'],
            'tenor_month' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', 'string'],
            'rejection_reason' => ['nullable', 'string'],
            'status' => ['nullable', 'in:pending,approved,rejected,disbursed'],
        ];
        return $rules;
    }

    public function attributes(): array
    {
        return [
            'umkm_id' => 'UMKM',
            'amount' => 'Amount',
            'interest_rate' => 'Interest Rate',
            'tenor_month' => 'Tenor Month',
            'purpose' => 'Purpose',
            'rejection_reason' => 'Rejection Reason',
            'status' => 'Status',
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        $errors = api_format(false, $validator->errors()->toArray(), [], [], []);
        throw new HttpResponseException(response()->json($errors));
    }
}
