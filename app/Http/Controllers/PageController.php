<?php

namespace App\Http\Controllers;

use App\Support\Seo;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        return $this->page('Home', Seo::make(path: '/'));
    }

    public function about(): Response
    {
        return $this->page('About', Seo::make(
            'About',
            'Product-Minded Software Engineer specializing in Next.js, Spring Boot, and AI Solutions.',
        ));
    }
}
