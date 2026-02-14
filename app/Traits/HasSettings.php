<?php

namespace App\Traits;

use App\Models\Setting;

trait HasSettings
{
    public static function getSetting(string $key, mixed $default = null): mixed
    {
        $setting = Setting::query()->where('key', $key)->first();

        return $setting?->value ?? $default;
    }
}
