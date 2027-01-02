<?php

namespace App;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsRepository
{
    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("settings.{$key}", 3600, fn (): mixed => Setting::query()->where('key', $key)->value('value') ?? $default);
    }

    public function all(): array
    {
        return Cache::remember('settings.all', 3600, fn (): array => Setting::query()->pluck('value', 'key')->all());
    }
}
