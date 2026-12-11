<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class LandingSetting extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'landing_settings_all';

    protected $fillable = [
        'key',
        'value',
    ];

    public $timestamps = false;

    /**
     * Decode JSON array/object strings transparently.
     */
    public static function decodeValue(mixed $value): mixed
    {
        if (is_string($value) && (str_starts_with($value, '[') || str_starts_with($value, '{'))) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return $value;
    }

    /**
     * Load all landing settings in a single cached map to prevent N+1 queries.
     */
    public static function getAllCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return self::query()
                ->pluck('value', 'key')
                ->map(fn ($value) => self::decodeValue($value))
                ->all();
        });
    }

    /**
     * Get a setting value by key. Auto-decodes JSON arrays/objects.
     */
    public static function getValue($key, $default = null)
    {
        $all = self::getAllCached();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    /**
     * Set a setting value by key. Auto-encodes arrays/objects to JSON.
     */
    public static function setValue($key, $value)
    {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $record = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'updated_at' => now()]
        );

        Cache::forget(self::CACHE_KEY);

        return $record;
    }
}
