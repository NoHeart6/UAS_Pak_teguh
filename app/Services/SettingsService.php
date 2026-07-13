<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    private const CACHE_KEY = 'settings.all';
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Get a single setting by key, cached.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();

        if (!array_key_exists($key, $settings)) {
            return $default;
        }

        return $settings[$key];
    }

    /**
     * Get all settings as a keyed array, cached.
     */
    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $out = [];
            foreach (Setting::all() as $row) {
                $value = match ($row->type) {
                    'number'  => $row->value === null ? null : (float) $row->value,
                    'integer' => $row->value === null ? null : (int) $row->value,
                    'boolean' => in_array(strtolower((string) $row->value), ['1', 'true', 'yes', 'on'], true),
                    'json'    => $row->value === null ? null : json_decode($row->value, true),
                    default   => $row->value,
                };
                $out[$row->key] = $value;
            }
            return $out;
        });
    }

    /**
     * Get all settings grouped by 'group', with row metadata for admin UI.
     */
    public function grouped(): array
    {
        $groups = [];
        foreach (Setting::orderBy('group')->orderBy('sort_order')->get() as $row) {
            $value = match ($row->type) {
                'number'  => $row->value === null ? null : (float) $row->value,
                'integer' => $row->value === null ? null : (int) $row->value,
                'boolean' => in_array(strtolower((string) $row->value), ['1', 'true', 'yes', 'on'], true),
                'json'    => $row->value === null ? null : json_decode($row->value, true),
                default   => $row->value,
            };
            $groups[$row->group][] = [
                'id'          => $row->id,
                'key'         => $row->key,
                'value'       => $value,
                'raw_value'   => $row->value,
                'type'        => $row->type,
                'label'       => $row->label,
                'unit'        => $row->unit,
                'description' => $row->description,
                'sort_order'  => $row->sort_order,
            ];
        }
        return $groups;
    }

    /**
     * Invalidate the cache. Call this after updating settings.
     */
    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
