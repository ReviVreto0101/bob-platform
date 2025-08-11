<?php

namespace App\Http\Requests\Business\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'full_name' => 'required|max:60',
            'email' => 'required|email|unique:users,email,' . $this->route('id'),
            'phone' => 'required|numeric',
            'address' => 'required|max:100',
        ];
    }
}
