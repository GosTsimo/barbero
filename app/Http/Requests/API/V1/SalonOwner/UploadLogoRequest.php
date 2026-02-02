<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UploadLogoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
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
            'logo' => 'required|file|image|mimes:jpeg,png,gif,webp|max:5120',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'logo.required' => 'Une image de logo est requise',
            'logo.file' => 'Le logo doit être un fichier',
            'logo.image' => 'Le logo doit être une image',
            'logo.mimes' => 'Le logo doit être au format: jpeg, png, gif, ou webp',
            'logo.max' => 'Le logo ne doit pas dépasser 5 MB'
        ];
    }
}
