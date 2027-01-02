<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'iso_code',
        'dialing_code',
        'flag',
        'description',
        'is_active',
        'display_order',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function phoneNumbers(): HasMany
    {
        return $this->hasMany(PhoneNumber::class);
    }
}
