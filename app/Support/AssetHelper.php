<?php

namespace App\Support;

class AssetHelper
{
    /**
     * Encode each path segment so spaces and Unicode characters in filenames produce valid URIs.
     */
    public static function url(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $segments = array_map(
            static fn (string $segment): string => rawurlencode($segment),
            explode('/', ltrim($path, '/'))
        );

        return asset(implode('/', $segments));
    }
}
