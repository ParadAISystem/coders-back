<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class CacheHelper
{
    public static function remember(string $key, $ttl, callable $callback)
    {
        return Cache::remember($key, $ttl, $callback);
    }

    public static function forget(string $key): bool
    {
        return Cache::forget($key);
    }

    public static function forgetPattern(string $pattern): void
    {
        $keys = Cache::getRedis()->keys($pattern);
        
        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    public static function tags(array $tags)
    {
        return Cache::tags($tags);
    }

    public static function flush(): bool
    {
        return Cache::flush();
    }

    public static function generateKey(string $prefix, ...$parts): string
    {
        return $prefix . ':' . implode(':', $parts);
    }
}
