<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class ListSalonsRequest extends FormRequest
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
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'sort_by' => 'nullable|in:name,rating,newest,distance',
            'order' => 'nullable|in:asc,desc',
            'city' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'radius_km' => 'nullable|numeric|min:0.1|max:100',
            'min_rating' => 'nullable|numeric|min:0|max:5',
            'price_range' => 'nullable|in:budget,moderate,premium,luxury',
            'is_active' => 'nullable|boolean',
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
            'page.integer' => 'Le numéro de page doit être un entier',
            'per_page.integer' => 'Le nombre d\'éléments par page doit être un entier',
            'per_page.max' => 'Le nombre d\'éléments par page ne peut pas dépasser 100',
            'sort_by.in' => 'Le tri doit être: name, rating, newest ou distance',
            'order.in' => 'L\'ordre doit être: asc ou desc',
            'latitude.between' => 'La latitude doit être entre -90 et 90',
            'longitude.between' => 'La longitude doit être entre -180 et 180',
            'radius_km.min' => 'Le rayon doit être supérieur à 0.1 km',
            'radius_km.max' => 'Le rayon ne peut pas dépasser 100 km',
            'min_rating.between' => 'La note minimale doit être entre 0 et 5',
            'price_range.in' => 'La gamme de prix doit être: budget, moderate, premium ou luxury',
        ];
    }
}
