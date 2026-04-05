<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'school_name' => ['nullable', 'string', 'max:190'],
            'school_photo' => ['nullable', 'image', 'max:8192'],
            'school_photo_alt' => ['nullable', 'string', 'max:120'],
            'headmaster_teacher_id' => ['nullable', 'integer', 'exists:teachers,id'],
            'footer_description' => ['nullable', 'string', 'max:4000'],
            'footer_badge_text' => ['nullable', 'string', 'max:120'],
            'footer_motto' => ['nullable', 'string', 'max:160'],
            'address' => ['nullable', 'string', 'max:4000'],
            'operational_hours' => ['nullable', 'string', 'max:120'],
            'phone_display' => ['nullable', 'string', 'max:50'],
            'whatsapp_number' => ['nullable', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'email' => ['nullable', 'email', 'max:190'],
            'map_embed_url' => ['nullable', 'url', 'max:2000'],
            'instagram_url' => ['nullable', 'url', 'max:2000'],
            'youtube_url' => ['nullable', 'url', 'max:2000'],
            'facebook_url' => ['nullable', 'url', 'max:2000'],
        ];
    }
}
