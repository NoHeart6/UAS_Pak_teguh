<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key', 'value', 'type', 'group', 'label', 'unit', 'description', 'sort_order',
    ];

    /**
     * Get a typed value, falling back to the default if the key is missing.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $row = static::where('key', $key)->first();
        if (!$row) {
            return $default;
        }

        return match ($row->type) {
            'number'  => $row->value === null ? $default : (float) $row->value,
            'integer' => $row->value === null ? $default : (int) $row->value,
            'boolean' => in_array(strtolower((string) $row->value), ['1', 'true', 'yes', 'on'], true),
            'json'    => $row->value === null ? $default : json_decode($row->value, true),
            default   => $row->value ?? $default,
        };
    }

    /**
     * Set a value, creating or updating the row.
     */
    public static function set(string $key, mixed $value, array $attrs = []): void
    {
        $payload = array_merge([
            'value' => is_array($value) ? json_encode($value) : (string) $value,
        ], $attrs);

        static::updateOrCreate(['key' => $key], $payload);
    }
}
