<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array available()
 * @method static array|null get(string $name)
 * @method static bool exists(string $name)
 * @method static string previewImage(string $name)
 * @method static array pages(string $name)
 * @method static string defaultColor(string $name)
 * @method static array names()
 * @method static string viewPath(string $themeName, string $page)
 *
 * @see \App\Services\GuestThemeRegistry
 */
class GuestTheme extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \App\Services\GuestThemeRegistry::class;
    }
}
