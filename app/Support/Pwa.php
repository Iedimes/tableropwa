<?php

namespace App\Support;

class Pwa
{
    public static function manifestConfig(): array
    {
        $manifest = config('laravelpwa.manifest', []);

        $icons = [];
        foreach ($manifest['icons'] ?? [] as $size => $path) {
            $icons[] = [
                'src' => is_array($path) ? ($path['path'] ?? '') : $path,
                'sizes' => $size,
                'purpose' => is_array($path) ? ($path['purpose'] ?? 'any') : 'any',
            ];
        }

        return [
            'name' => $manifest['name'] ?? config('app.name', 'Laravel'),
            'short_name' => $manifest['short_name'] ?? config('app.name', 'Laravel'),
            'start_url' => $manifest['start_url'] ?? '/',
            'display' => $manifest['display'] ?? 'standalone',
            'theme_color' => $manifest['theme_color'] ?? '#000000',
            'background_color' => $manifest['background_color'] ?? '#ffffff',
            'orientation' => $manifest['orientation'] ?? 'any',
            'icons' => $icons,
            'splash' => $manifest['splash'] ?? [],
            'custom' => $manifest['custom'] ?? [],
        ];
    }

    public static function manifestJson(): array
    {
        $config = self::manifestConfig();

        return [
            'name' => $config['name'],
            'short_name' => $config['short_name'],
            'start_url' => $config['start_url'],
            'display' => $config['display'],
            'theme_color' => $config['theme_color'],
            'background_color' => $config['background_color'],
            'orientation' => $config['orientation'],
            'icons' => array_map(static function (array $icon): array {
                return [
                    'src' => $icon['src'],
                    'type' => 'image/png',
                    'sizes' => $icon['sizes'],
                    'purpose' => $icon['purpose'],
                ];
            }, $config['icons']),
        ];
    }
}
