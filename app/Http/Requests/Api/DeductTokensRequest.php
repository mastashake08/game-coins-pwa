<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class DeductTokensRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
            'merchant_id' => ['nullable', 'string', 'exists:users,stripe_id'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->filled('merchant_id') && $this->merchant_id === $this->user()->stripe_id) {
                $validator->errors()->add('merchant_id', 'You cannot transfer tokens to yourself');
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'Token amount is required',
            'amount.integer' => 'Token amount must be a valid integer',
            'amount.min' => 'Token amount must be at least 1',
            'merchant_id.exists' => 'The selected merchant does not exist',
            'merchant_id.different' => 'You cannot transfer tokens to yourself',
        ];
    }
}
