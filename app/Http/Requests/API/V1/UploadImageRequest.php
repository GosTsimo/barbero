<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class UploadImageRequest extends FormRequest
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
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240', // 10MB max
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
            'profile_picture.required' => 'L\'image de profil est requise',
            'profile_picture.image' => 'Le fichier doit être une image valide',
            'profile_picture.mimes' => 'L\'image doit être au format JPEG, PNG, JPG, GIF ou WebP',
            'profile_picture.max' => 'L\'image ne peut pas dépasser 10 MB',
        ];
    }
}
