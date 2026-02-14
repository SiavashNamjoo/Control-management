<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingService
{
    public function all(): Collection
    {
        return Setting::all()->pluck('value', 'key');
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return Setting::where('key', $key)->first()?->value ?? $default;
    }

    public function set(string $key, mixed $value, string $type = 'string'): Setting
    {
        return Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type]
        );
    }

    public function updateMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            $this->set($key, $value);
        }
    }
}
