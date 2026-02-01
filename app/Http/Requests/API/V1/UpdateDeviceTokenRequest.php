<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDeviceTokenRequest extends FormRequest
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
            'device_id' => 'required|integer|exists:user_devices,id_device',
            'device_token' => 'required|string|max:500',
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
            'device_id.required' => 'L\'ID de l\'appareil est requis',
            'device_id.exists' => 'Cet appareil n\'existe pas',
            'device_token.required' => 'Le token d\'appareil est requis',
            'device_token.max' => 'Le token d\'appareil ne peut pas dépasser 500 caractères',
            'device_name.max' => 'Le nom d\'appareil ne peut pas dépasser 255 caractères',
        ];
    }
}
