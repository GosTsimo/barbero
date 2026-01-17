<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePortfolioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization will be checked in the controller
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'category' => 'required|string|max:100',
            'style' => 'nullable|string|max:100',
            'hair_type' => 'nullable|string|max:100',
            'techniques' => 'nullable|array',
            'techniques.*' => 'string|max:255',
            'products' => 'nullable|array',
            'products.*' => 'string|max:255',
            'tools' => 'nullable|array',
            'tools.*' => 'string|max:255',
            'service_id' => 'nullable|integer|exists:services,id_service',
            'client_id' => 'nullable|integer|exists:clients,id_clients',
            'duration_minutes' => 'nullable|integer|min:1|max:480',
            'is_public' => 'boolean',
            'submit_to_lookbook' => 'boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:100',
            'images' => 'required|array|min:1',
            'images.*.url' => 'required|string',
            'images.*.order' => 'required|integer|min:1',
            'images.*.is_main' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre est requis',
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères',
            'description.required' => 'La description est requise',
            'description.max' => 'La description ne doit pas dépasser 5000 caractères',
            'category.required' => 'La catégorie est requise',
            'images.required' => 'Au moins une image est requise',
            'images.min' => 'Au moins une image est requise',
            'images.*.url.required' => 'L\'URL de l\'image est requise',
            'images.*.order.required' => 'L\'ordre de l\'image est requis',
            'service_id.exists' => 'Le service n\'existe pas',
            'client_id.exists' => 'Le client n\'existe pas',
        ];
    }
}
