<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_phone' => preg_replace('/[^0-9+]/', '', (string) $this->input('customer_phone')),
            'fulfillment_method' => $this->input('fulfillment_method', 'pickup'),
        ]);
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:25'],
            'customer_note' => ['nullable', 'string', 'max:500'],
            'fulfillment_method' => ['required', Rule::in(['pickup', 'delivery'])],
            'payment_method' => ['required', Rule::in(['cash_outlet', 'qris_pakasir'])],
            // Delivery fields — only required when fulfillment_method = delivery
            'delivery_address' => ['required_if:fulfillment_method,delivery', 'nullable', 'string', 'max:500'],
            'delivery_notes' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'delivery_address.required_if' => 'Alamat lengkap wajib diisi untuk pengiriman.',
        ];
    }
}
