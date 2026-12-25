<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function disk(): Filesystem
    {
        return Storage::disk(config('filesystems.default'));
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $path = self::disk()->putFile($directory, $file);

        return $path ?: '';
    }

    public static function delete(?string $path): void
    {
        if (! self::isStoredPath($path)) {
            return;
        }

        self::disk()->delete($path);
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return self::disk()->url($path);
    }

    public static function isStoredPath(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        return ! Str::startsWith($path, ['http://', 'https://', 'images/']);
    }
}
