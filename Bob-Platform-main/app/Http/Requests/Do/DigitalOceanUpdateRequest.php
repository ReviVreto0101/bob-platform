<?php

namespace App\Http\Requests\Do;

use Illuminate\Foundation\Http\FormRequest;

class DigitalOceanUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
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
            'doctorProfileImageFile' => 'required|image',
            'doctorProfileImageFileName' => 'required|string',
        ];
    }
}
