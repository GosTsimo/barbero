<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class NearbyRequest extends FormRequest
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
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_km' => 'nullable|numeric|min:0.1|max:100',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'sort_by' => 'nullable|in:distance,rating,newest',
            'min_rating' => 'nullable|numeric|min:0|max:5',
            'price_range' => 'nullable|in:budget,moderate,premium,luxury',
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
            'latitude.required' => 'La latitude est obligatoire',
            'latitude.numeric' => 'La latitude doit être un nombre',
            'latitude.between' => 'La latitude doit être entre -90 et 90',
            'longitude.required' => 'La longitude est obligatoire',
            'longitude.numeric' => 'La longitude doit être un nombre',
            'longitude.between' => 'La longitude doit être entre -180 et 180',
            'radius_km.numeric' => 'Le rayon doit être un nombre',
            'radius_km.min' => 'Le rayon doit être supérieur à 0.1 km',
            'radius_km.max' => 'Le rayon ne peut pas dépasser 100 km',
            'page.integer' => 'Le numéro de page doit être un entier',
            'per_page.integer' => 'Le nombre de salons par page doit être un entier',
            'per_page.max' => 'Le nombre de salons par page ne peut pas dépasser 100',
            'sort_by.in' => 'Le tri doit être: distance, rating ou newest',
            'min_rating.between' => 'La note minimale doit être entre 0 et 5',
            'price_range.in' => 'La gamme de prix doit être: budget, moderate, premium ou luxury',
        ];
    }
}
