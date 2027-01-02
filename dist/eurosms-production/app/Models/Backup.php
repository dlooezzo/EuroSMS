<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    protected $fillable = ['name', 'path', 'size', 'status'];

    protected function casts(): array
    {
        return ['size' => 'integer'];
    }
}
