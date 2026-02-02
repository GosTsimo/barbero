<?php

namespace App\Http\Requests\API\V1\SalonOwner;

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
     * @return array
     */
    public function rules()
    {
        return [
            'image' => 'required|file|image|mimes:jpeg,png,gif,webp|max:10240',
            'image_type' => 'nullable|in:cover,gallery',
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
            'image.required' => 'Une image est requise',
            'image.file' => 'L\'image doit être un fichier',
            'image.image' => 'Le fichier doit être une image',
            'image.mimes' => 'L\'image doit être au format: jpeg, png, gif, ou webp',
            'image.max' => 'L\'image ne doit pas dépasser 10 MB',
            'image_type.in' => 'Le type d\'image doit être: cover ou gallery'
        ];
    }
}
