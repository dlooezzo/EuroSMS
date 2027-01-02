<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'meta_title', 'meta_description',
        'featured_image', 'is_published', 'show_in_navigation',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'show_in_navigation' => 'boolean'];
    }
}
