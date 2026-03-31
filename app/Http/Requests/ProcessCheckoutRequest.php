<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcessCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public route
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'city' => 'required',
            'phone' => 'required',
            'payment' => 'required|in:card,paypal,cod',
            'card_number' => 'required_if:payment,card|nullable|string',
            'card_expiry' => 'required_if:payment,card|nullable|string',
            'card_cvc' => 'required_if:payment,card|nullable|string',
        ];
    }
}
