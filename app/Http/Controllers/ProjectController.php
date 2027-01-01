<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Support\ApiResponse;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectService $projectService) {}



    public function index(Request $request): JsonResponse
    {
        $projects = $this->projectService->list();

        if ($request->user() !== null) {
            $projects = $projects->where('user_id', $request->user()->id)->values();
        }

        return ApiResponse::success($projects);
    }
    public function show(Project $project): JsonResponse
    {
        Gate::authorize('manage', $project);

        return ApiResponse::success($this->projectService->show($project));
    }
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = $this->projectService->create($request->validated());

        return ApiResponse::success($project, 'Project created.', 201);
    }

    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $project = $this->projectService->update($project, $request->validated());

        return ApiResponse::success($project, 'Project updated.');
    }

    public function destroy(Project $project): JsonResponse
    {
        Gate::authorize('manage', $project);
        $this->projectService->delete($project);

        return ApiResponse::success(message: 'Project deleted.');
    }
}
