<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'group', 'type', 'label', 'description'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $row = static::where('key', $key)->first();
            if (! $row) return $default;
            return match ($row->type) {
                'boolean' => filter_var($row->value, FILTER_VALIDATE_BOOLEAN),
                'number'  => is_numeric($row->value) ? $row->value + 0 : $default,
                'json'    => json_decode($row->value, true) ?? $default,
                default   => $row->value,
            };
        });
    }

    public static function set(string $key, mixed $value, array $meta = []): self
    {
        $type = $meta['type'] ?? 'string';
        $storeValue = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json'    => is_string($value) ? $value : json_encode($value),
            default   => (string) $value,
        };
        $row = static::updateOrCreate(
            ['key' => $key],
            array_merge(['value' => $storeValue, 'type' => $type], $meta)
        );
        Cache::forget("setting.{$key}");
        return $row;
    }
}
