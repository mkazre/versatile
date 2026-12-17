<?php

namespace App\Libraries;

use Throwable;

/** Key/value store settings, editable from Admin › Settings. Cached per request. */
class Settings
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            try {
                $rows        = db_connect()->table('settings')->get()->getResultArray();
                self::$cache = array_column($rows, 'value', 'name');
            } catch (Throwable $e) {
                self::$cache = [];
            }
        }
        return self::$cache;
    }

    public static function get(string $key, $default = null)
    {
        $all = self::all();
        return (array_key_exists($key, $all) && $all[$key] !== '') ? $all[$key] : $default;
    }

    public static function json(string $key, array $default = []): array
    {
        $v = json_decode((string) self::get($key, ''), true);
        return is_array($v) ? $v : $default;
    }

    public static function set(string $key, $value): void
    {
        $t = db_connect()->table('settings');
        if ($t->where('name', $key)->countAllResults() > 0) {
            db_connect()->table('settings')->where('name', $key)->update(['value' => $value]);
        } else {
            db_connect()->table('settings')->insert(['name' => $key, 'value' => $value]);
        }
        self::$cache = null;
    }

    public static function flush(): void
    {
        self::$cache = null;
    }
}
