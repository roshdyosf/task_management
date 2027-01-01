<?php

namespace App\services;

use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class ProjectService
{
    public function list(?int $userId = null)
    {
        return Project::query()
            ->withCount('tasks')
            ->orderBy('name')
            ->get();
    }
    public function show(Project $project): Project
    {
        return $project
            ->loadCount('tasks')
            ->load([
                'tasks' => fn($query) => $query->orderBy('priority')->orderBy('id'),
            ]);
    }
    public function create(array $data): Project
    {
        $data['user_id'] ??= Auth::id();

        return Project::query()->create($data);
    }
    public function update(Project $project, array $data): Project
    {
        $project->update([
            'name' => $data['name'] ?? $project->name,
        ]);

        return $project->refresh();
    }
    public function delete(Project $project): void
    {
        $project->delete();
    }
}
