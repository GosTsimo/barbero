<?php

namespace App\Http\Requests\API\V1\Barber;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExperienceRequest extends FormRequest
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
            'years_of_experience' => 'required|integer|min:0|max:100',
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
            'years_of_experience.required' => 'Les années d\'expérience sont requises',
            'years_of_experience.integer' => 'Les années d\'expérience doivent être un nombre entier',
            'years_of_experience.min' => 'Les années d\'expérience ne peuvent pas être négatives',
            'years_of_experience.max' => 'Les années d\'expérience ne peuvent pas dépasser 100',
        ];
    }
}
