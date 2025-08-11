<?php

namespace App\Http\Requests\Site\Business;

use Illuminate\Foundation\Http\FormRequest;

class CreateBusinessApplicationRequest extends FormRequest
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

        $type = $this->input('type');


        if ($type === 'phone') {
            return [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
            ];
        } elseif ($type === 'form') {
            return [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:business_applications,email',
                'phone' => 'required|string|max:20',
                'business_name' => 'required|string|max:255',
                'business_location' => 'required|string|max:255',
            ];
        }


        return [];
    }
}
