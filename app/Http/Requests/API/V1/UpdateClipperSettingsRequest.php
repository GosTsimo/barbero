<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClipperSettingsRequest extends FormRequest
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
            'preferred_clipper_size' => 'nullable|string|max:50',
            'clipper_fade_style' => 'nullable|in:low_fade,mid_fade,high_fade,skin_fade,drop_fade,temple_fade',
            'beard_style' => 'nullable|in:full_beard,goatee,mutton_chops,ducktail,shaped,trimmed,shaved',
            'beard_length' => 'nullable|in:stubble,short,medium,long,extra_long',
            'preferred_edge_style' => 'nullable|in:clean,natural,sharp,faded',
            'line_up_preference' => 'nullable|in:yes,no,sometimes',
            'sensitive_areas' => 'nullable|string|max:255',
            'special_instructions' => 'nullable|string|max:500',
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
            'clipper_fade_style.in' => 'Le style de dégradé doit être: low_fade, mid_fade, high_fade, skin_fade, drop_fade ou temple_fade',
            'beard_style.in' => 'Le style de barbe doit être: full_beard, goatee, mutton_chops, ducktail, shaped, trimmed ou shaved',
            'beard_length.in' => 'La longueur de la barbe doit être: stubble, short, medium, long ou extra_long',
            'preferred_edge_style.in' => 'Le style de contour doit être: clean, natural, sharp ou faded',
            'line_up_preference.in' => 'La préférence de dégradé doit être: yes, no ou sometimes',
        ];
    }
}
