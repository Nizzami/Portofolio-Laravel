<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public function test_home_page_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title inertia>Nizam | Portofolio</title>', false)
            ->assertInertia(fn (Assert $page) => $page->component('Home', false));
    }

    public function test_about_page_renders(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('About', false)
                ->where('meta.title', 'About | Nizam'));
    }

    public function test_projects_page_lists_only_visible_projects(): void
    {
        $this->get('/projects')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Index', false)
                ->has('projects', 6)
                ->where('projects.0.slug', 'ai-arraudy-digital'));
    }

    public function test_archive_page_lists_all_projects(): void
    {
        $this->get('/projects/archive')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Archive', false)
                ->has('projects', 6));
    }

    public function test_project_detail_page_renders_with_meta(): void
    {
        $this->get('/projects/fintrack')
            ->assertOk()
            ->assertSee('<title inertia>FinTrack | Nizam</title>', false)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Show', false)
                ->where('project.title', 'FinTrack'));
    }

    public function test_unknown_project_returns_404_page(): void
    {
        $this->get('/projects/does-not-exist')
            ->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page->component('NotFound', false));
    }

    public function test_sitemap_lists_every_project(): void
    {
        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml');

        foreach (['ai-arraudy-digital', 'arraudy-ai-studio', 'my-office', 'fintrack', 'tasty-food', 'website-desa'] as $slug) {
            $response->assertSee("/projects/{$slug}</loc>", false);
        }
    }

    public function test_security_headers_are_set(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
