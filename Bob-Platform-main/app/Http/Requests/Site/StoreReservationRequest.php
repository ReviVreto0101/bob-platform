<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // You can implement authorization logic here if needed.
        // For now, we will return true, meaning all users are authorized.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'phone' => 'required|string|max:10',
            'email' => 'required|email|max:255',
            // 'payment_method' => 'required'
            // 'arrive_time' => 'required|date',
            // 'promo_code' => 'nullable|string|max:50',
            // 'cashPay' => 'nullable|boolean',
            // 'creditCardPay' => 'nullable|boolean',
            // 'umbrellas' => 'required|array',
            // 'umbrellas.*.date_range' => 'required|string',
            // 'umbrellas.*.beach_id' => 'required|integer|exists:beaches,id',
            // 'umbrellas.*.umbrella_id' => 'required|integer|exists:umbrellas,id',
            // 'umbrellas.*.umbrella_number' => 'required|integer|min:1',
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'phone.required' => 'Please provide a phone number.',
            'email.required' => 'Please provide an email.',
            
            // Add custom messages for other fields as needed
        ];
    }
}
