<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PaymentRequest extends FormRequest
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
            'payment_schedule_id' => ['required', 'string', 'exists:payment_schedules,id'],
            'amount_paid' => ['required', 'numeric'],
            'payment_date' => ['nullable', 'date'],
            'proof_payment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'payment_method' => ['nullable', 'string'],
            'reference_number' => ['nullable', 'string', 'unique:payments,reference_number'],
            'notes' => ['nullable', 'string'],
            'status' => ['nullable', 'in:pending,paid,failed'],
        ];
        return $rules;
    }

    public function attributes(): array
    {
        return [
            'payment_schedule_id' => 'Payment Schedule',
            'amount_paid' => 'Amount Paid',
            'payment_date' => 'Payment Date',
            'proof_payment' => 'Proof of Payment',
            'payment_method' => 'Payment Method',
            'reference_number' => 'Reference Number',
            'notes' => 'Notes',
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        $errors = api_format(false, $validator->errors()->toArray(), [], [], []);
        throw new HttpResponseException(response()->json($errors));
    }
}
