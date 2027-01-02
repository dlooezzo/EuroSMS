<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdPlacement extends Model
{
    protected $fillable = ['name', 'location', 'code', 'is_enabled', 'desktop', 'mobile'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'desktop' => 'boolean',
            'mobile' => 'boolean',
        ];
    }
}
