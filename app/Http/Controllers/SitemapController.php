<?php

namespace App\Http\Controllers;

use App\Support\ProjectRepository;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(ProjectRepository $projects): Response
    {
        $base = rtrim(config('site.url'), '/');
        $lastmod = now()->toAtomString();

        $pages = collect([
            ['path' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['path' => '/about', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/projects', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/projects/archive', 'priority' => '0.7', 'changefreq' => 'monthly'],
        ])->concat($projects->all()->map(fn (array $project) => [
            'path' => '/projects/'.$project['slug'],
            'priority' => $project['show'] ? '0.8' : '0.5',
            'changefreq' => $project['show'] ? 'weekly' : 'monthly',
        ]));

        $xml = view('sitemap', compact('pages', 'base', 'lastmod'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
