<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePreferencesRequest extends FormRequest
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
            'notifications' => 'nullable|boolean',
            'email_updates' => 'nullable|boolean',
            'sms_reminders' => 'nullable|boolean',
            'promotional_offers' => 'nullable|boolean',
            'theme_mode' => 'nullable|in:light,dark,auto',
            'timezone' => 'nullable|string|timezone',
            'color_scheme' => 'nullable|in:blue,green,purple,orange,red',
            'date_format' => 'nullable|in:DD/MM/YYYY,MM/DD/YYYY,YYYY-MM-DD',
            'time_format' => 'nullable|in:12H,24H',
            'auto_booking_confirmation' => 'nullable|boolean',
            'profile_visibility' => 'nullable|in:public,private,friends_only',
            'show_online_status' => 'nullable|boolean',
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
            'theme_mode.in' => 'Le mode thème doit être light, dark ou auto',
            'timezone.timezone' => 'Le fuseau horaire fourni n\'est pas valide',
            'color_scheme.in' => 'Le schéma de couleur doit être blue, green, purple, orange ou red',
            'date_format.in' => 'Le format de date doit être DD/MM/YYYY, MM/DD/YYYY ou YYYY-MM-DD',
            'time_format.in' => 'Le format d\'heure doit être 12H ou 24H',
            'profile_visibility.in' => 'La visibilité du profil doit être public, private ou friends_only',
        ];
    }
}
