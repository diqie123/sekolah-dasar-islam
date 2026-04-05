<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    /** @use HasFactory<\Database\Factories\SiteSettingFactory> */
    use HasFactory;

    protected $fillable = [
        'school_name',
        'school_photo',
        'school_photo_alt',
        'school_logo',
        'headmaster_teacher_id',
        'footer_description',
        'footer_badge_text',
        'footer_motto',
        'address',
        'operational_hours',
        'phone_display',
        'whatsapp_number',
        'email',
        'map_embed_url',
        'instagram_url',
        'youtube_url',
        'facebook_url',
    ];
}
