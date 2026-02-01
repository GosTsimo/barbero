<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHairProfileRequest extends FormRequest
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
            'hair_type' => 'nullable|string|max:100',
            'hair_color' => 'nullable|string|max:100',
            'hair_texture' => 'nullable|in:straight,wavy,curly,very_curly,coily,coily_kinky',
            'hair_density' => 'nullable|in:thin,normal,thick,very_thick',
            'hair_length' => 'nullable|in:very_short,short,medium,long,very_long',
            'scalp_condition' => 'nullable|in:normal,dry,oily,sensitive,dandruff',
            'allergies' => 'nullable|string|max:255',
            'preferences' => 'nullable|string|max:500',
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
            'hair_texture.in' => 'La texture des cheveux doit être: straight, wavy, curly, very_curly, coily ou coily_kinky',
            'hair_density.in' => 'La densité des cheveux doit être: thin, normal, thick ou very_thick',
            'hair_length.in' => 'La longueur des cheveux doit être: very_short, short, medium, long ou very_long',
            'scalp_condition.in' => 'L\'état du cuir chevelu doit être: normal, dry, oily, sensitive ou dandruff',
        ];
    }
}
