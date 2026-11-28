<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Reads portfolio projects from resources/data/projects.json.
 */
class ProjectRepository
{
    private ?Collection $projects = null;

    public function all(): Collection
    {
        if ($this->projects === null) {
            $data = json_decode(
                file_get_contents(resource_path('data/projects.json')),
                true,
                flags: JSON_THROW_ON_ERROR
            );

            $this->projects = collect($data['Projects'] ?? []);
        }

        return $this->projects;
    }

    public function visible(): Collection
    {
        return $this->all()->where('show', true)->values();
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->all()->firstWhere('slug', $slug);
    }
}
