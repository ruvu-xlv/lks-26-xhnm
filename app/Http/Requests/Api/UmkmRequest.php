<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Exceptions\HttpResponseException;

class UmkmRequest extends FormRequest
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
            'user_id' => ['required', Rule::exists('users', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'max:65535'],
            'address' => ['required', 'max:255'],
            'phone' => ['required', 'max:50'],
        ];
        return $rules;
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'User',
            'name' => 'Name',
            'description' => 'Description',
            'address' => 'Address',
            'phone' => 'Phone Number',
        ];
    }

    public function failedValidation(Validator $validator): void
    {
        $errors = api_format(false, $validator->errors()->toArray(), [], [], []);
        throw new HttpResponseException(response()->json($errors));
    }
}
