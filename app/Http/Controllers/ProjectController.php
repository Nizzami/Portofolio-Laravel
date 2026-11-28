<?php

namespace App\Http\Controllers;

use App\Support\ProjectRepository;
use App\Support\Seo;
use Illuminate\Support\Str;
use Inertia\Response;

class ProjectController extends Controller
{
    public function __construct(private ProjectRepository $projects) {}

    public function index(): Response
    {
        return $this->page('Projects/Index', Seo::make(
            'Projects',
            'Selected projects spanning web development, AI/ML, and more.',
        ), [
            'projects' => $this->projects->visible(),
        ]);
    }

    public function archive(): Response
    {
        return $this->page('Projects/Archive', Seo::make(
            'Archive',
            'Every project I have built, including older and smaller ones.',
        ), [
            'projects' => $this->projects->all(),
        ]);
    }

    public function show(string $slug): Response
    {
        $project = $this->projects->findBySlug($slug);

        abort_if($project === null, 404);

        return $this->page('Projects/Show', Seo::make(
            $project['title'],
            Str::limit($project['desc'][0] ?? '', 157),
        ), [
            'project' => $project,
        ]);
    }
}
