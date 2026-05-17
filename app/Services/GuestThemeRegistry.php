<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

/**
 * GuestThemeRegistry
 *
 * Central registry for all available guest-facing hotel themes.
 * Each theme lives under resources/views/guest-themes/{name}/ with a theme.json descriptor.
 */
class GuestThemeRegistry
{
    protected array $themes = [];

    public function __construct()
    {
        $this->loadThemes();
    }

    // ── Public API ─────────────────────────────────────────────────

    /** Returns all registered themes as array of metadata */
    public function available(): array
    {
        return $this->themes;
    }

    /** Returns metadata for a single theme by name, or null if not found */
    public function get(string $name): ?array
    {
        return $this->themes[$name] ?? null;
    }

    /** Returns whether a theme name exists */
    public function exists(string $name): bool
    {
        return isset($this->themes[$name]);
    }

    /** Returns the preview image URL for a theme */
    public function previewImage(string $name): string
    {
        if (isset($this->themes[$name]['preview_image'])) {
            return asset("guest-themes/{$name}/" . $this->themes[$name]['preview_image']);
        }

        return asset("guest-themes/default-preview.jpg");
    }

    /** Returns list of pages supported by a theme */
    public function pages(string $name): array
    {
        return $this->themes[$name]['pages'] ?? ['home', 'rooms', 'room-details', 'checkout', 'about', 'contact'];
    }

    /** Returns default primary color for a theme */
    public function defaultColor(string $name): string
    {
        return $this->themes[$name]['default_color'] ?? '#C9A961';
    }

    /** Returns all available theme names */
    public function names(): array
    {
        return array_keys($this->themes);
    }

    /** Returns the Blade view path for a given theme page */
    public function viewPath(string $themeName, string $page): string
    {
        return "guest-themes.{$themeName}.{$page}";
    }

    // ── Private ────────────────────────────────────────────────────

    protected function loadThemes(): void
    {
        $basePath = resource_path('views/guest-themes');

        if (! File::isDirectory($basePath)) {
            // Fallback: register built-in themes manually
            $this->registerBuiltins();
            return;
        }

        foreach (File::directories($basePath) as $dir) {
            $name     = basename($dir);
            $jsonFile = $dir . '/theme.json';

            if (File::exists($jsonFile)) {
                $meta = json_decode(File::get($jsonFile), true) ?? [];
                $this->themes[$name] = array_merge($this->defaults($name), $meta);
            } else {
                // Auto-detect from directory name
                $this->themes[$name] = $this->defaults($name);
            }
        }

        // Always ensure built-in themes exist
        $this->registerBuiltins();
    }

    /** Built-in theme definitions (used as fallback when theme.json missing) */
    protected function registerBuiltins(): void
    {
        $builtins = [
            'luxury'   => [
                'name'          => 'Luxury Resort',
                'description'   => 'Elegant beachfront resort aesthetic. Gold, ivory, and deep navy palette.',
                'default_color' => '#C9A961',
                'preview_image' => 'preview.jpg',
                'font_heading'  => 'Playfair Display',
                'font_body'     => 'Inter',
                'pages'         => ['home', 'rooms', 'room-details', 'checkout', 'about', 'contact'],
                'supports_rtl'  => true,
                'version'       => '1.0.0',
            ],
            'boutique' => [
                'name'          => 'Boutique Urban',
                'description'   => 'Bold and modern for city boutique hotels. Asymmetric grids, strong typography.',
                'default_color' => '#1A1A2E',
                'preview_image' => 'preview.jpg',
                'font_heading'  => 'Space Grotesk',
                'font_body'     => 'Inter',
                'pages'         => ['home', 'rooms', 'room-details', 'checkout', 'about', 'contact'],
                'supports_rtl'  => true,
                'version'       => '1.0.0',
            ],
            'heritage' => [
                'name'          => 'Heritage Classic',
                'description'   => 'Traditional and opulent for historic hotels and palaces. Arabic geometric patterns.',
                'default_color' => '#6B4E37',
                'preview_image' => 'preview.jpg',
                'font_heading'  => 'Cormorant Garamond',
                'font_body'     => 'Lora',
                'pages'         => ['home', 'rooms', 'room-details', 'checkout', 'about', 'contact'],
                'supports_rtl'  => true,
                'version'       => '1.0.0',
            ],
        ];

        foreach ($builtins as $key => $meta) {
            if (! isset($this->themes[$key])) {
                $this->themes[$key] = $meta;
            }
        }
    }

    protected function defaults(string $name): array
    {
        return [
            'name'          => ucfirst($name),
            'description'   => '',
            'default_color' => '#C9A961',
            'preview_image' => 'preview.jpg',
            'pages'         => ['home', 'rooms', 'room-details', 'checkout', 'about', 'contact'],
            'supports_rtl'  => true,
            'version'       => '1.0.0',
        ];
    }
}
