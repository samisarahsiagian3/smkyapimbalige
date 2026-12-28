<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Media
{
    /** URL file upload, atau null bila path kosong / file fisiknya tidak ada. */
    public static function url(?string $path): ?string
    {
        if (blank($path) || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        // asset() mengikuti host, port, dan subfolder yang sedang diakses.
        return asset('storage/' . ltrim($path, '/'));
    }

    public static function placeholder(): string
    {
        return asset('images/placeholder.svg');
    }

    public static function image(?string $path): string
    {
        return self::url($path) ?? self::placeholder();
    }
}
