<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'excerpt',
        'content',
        'featured_image',
        'attachment_path',
        'external_url',
        'event_date',
        'location',
        'sort_order',
        'published_at',
        'status',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'event_date' => 'date',
    ];
}
