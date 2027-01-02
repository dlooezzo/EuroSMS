<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsEvent extends Model
{
    protected $fillable = ['path', 'kind', 'subject_type', 'subject_id', 'occurred_on'];

    protected function casts(): array
    {
        return ['occurred_on' => 'date'];
    }
}
