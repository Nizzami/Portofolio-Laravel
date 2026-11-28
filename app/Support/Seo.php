<?php

namespace App\Support;

/**
 * Builds the meta tags rendered server-side in resources/views/app.blade.php,
 * so crawlers see the right title and description without running JavaScript.
 */
class Seo
{
    public static function make(?string $title = null, ?string $description = null, ?string $path = null): array
    {
        $site = config('site');
        $base = rtrim($site['url'], '/');

        return [
            'title' => $title ? "{$title} | {$site['name']}" : $site['title'],
            'description' => $description ?? $site['description'],
            'url' => $base.'/'.ltrim($path ?? request()->path(), '/'),
            'image' => $base.$site['og_image'],
        ];
    }
}
