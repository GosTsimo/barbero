<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class RegisterDeviceRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'device_type' => 'required|in:ios,android,web',
            'device_id' => 'nullable|string|unique:user_devices,device_id|max:255',
            'device_token' => 'nullable|string|max:500',
            'device_name' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'device_type.required' => 'Le type d\'appareil est requis',
            'device_type.in' => 'Le type d\'appareil doit être ios, android ou web',
            'device_id.unique' => 'Cet appareil est déjà enregistré',
            'device_token.max' => 'Le token d\'appareil ne peut pas dépasser 500 caractères',
            'device_name.max' => 'Le nom d\'appareil ne peut pas dépasser 255 caractères',
        ];
    }
}
