<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class HomepageMaintenance
{
    public static function enabled(): bool
    {
        $path = self::path();

        return is_file($path) && file_get_contents($path) === 'enabled';
    }

    public static function set(bool $enabled): void
    {
        // Replace the file atomically so concurrent requests only see a complete state.
        File::replace(self::path(), $enabled ? 'enabled' : 'disabled');
    }

    private static function path(): string
    {
        return storage_path('framework/homepage-maintenance.txt');
    }
}
