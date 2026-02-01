<?php

namespace App\Http\Requests\API\V1\Barber;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSpecializationsRequest extends FormRequest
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
            'specializations' => 'required|array|min:1',
            'specializations.*.name' => 'required|string|max:255',
            'specializations.*.description' => 'nullable|string|max:1000',
            'specializations.*.experience_years' => 'nullable|integer|min:0|max:100',
            'specializations.*.is_certified' => 'nullable|boolean',
            'specializations.*.certification_number' => 'nullable|string|max:255',
            'specializations.*.certification_date' => 'nullable|date_format:Y-m-d',
            'specializations.*.is_featured' => 'nullable|boolean',
            'specializations.*.display_order' => 'nullable|integer|min:0',
            'specializations.*.is_active' => 'nullable|boolean',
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
            'specializations.required' => 'Au moins une spécialisation est requise',
            'specializations.array' => 'Les spécialisations doivent être un tableau',
            'specializations.min' => 'Au moins une spécialisation est requise',
            'specializations.*.name.required' => 'Le nom de la spécialisation est requis',
            'specializations.*.name.string' => 'Le nom de la spécialisation doit être une chaîne de caractères',
            'specializations.*.name.max' => 'Le nom de la spécialisation ne peut pas dépasser 255 caractères',
            'specializations.*.description.string' => 'La description doit être une chaîne de caractères',
            'specializations.*.description.max' => 'La description ne peut pas dépasser 1000 caractères',
            'specializations.*.experience_years.integer' => 'Les années d\'expérience doivent être un nombre entier',
            'specializations.*.experience_years.min' => 'Les années d\'expérience ne peuvent pas être négatives',
            'specializations.*.is_certified.boolean' => 'La certification doit être un booléen',
            'specializations.*.certification_number.string' => 'Le numéro de certification doit être une chaîne de caractères',
            'specializations.*.certification_number.max' => 'Le numéro de certification ne peut pas dépasser 255 caractères',
            'specializations.*.certification_date.date_format' => 'La date de certification doit être au format YYYY-MM-DD',
            'specializations.*.is_featured.boolean' => 'L\'affichage en évidence doit être un booléen',
            'specializations.*.display_order.integer' => 'L\'ordre d\'affichage doit être un nombre entier',
            'specializations.*.is_active.boolean' => 'L\'état actif doit être un booléen',
        ];
    }
}
