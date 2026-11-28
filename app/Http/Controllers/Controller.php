<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

abstract class Controller
{
    /**
     * Render an Inertia page with its SEO meta, both for the first server
     * render (Blade) and for client-side navigation (the `meta` prop).
     */
    protected function page(string $component, array $meta, array $props = []): Response
    {
        return Inertia::render($component, [...$props, 'meta' => $meta])
            ->withViewData('meta', $meta);
    }
}
