<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Http\Requests\ReorderTasksRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Support\ApiResponse;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService) {}

    public function index(Request $request): View
    {
        $projects = Project::query()->orderBy('name')->get();

        if ($request->user() !== null) {
            $projects = $projects->where('user_id', $request->user()->id)->values();
        }

        $selectedProjectId = $request->integer('project_id') ?: ($projects->first()?->id);

        $tasks = $selectedProjectId
            ? Task::query()
            ->where('project_id', $selectedProjectId)
            ->orderBy('priority')
            ->orderBy('id')
            ->get()
            : collect();

        return view('tasks.index', [
            'projects' => $projects,
            'selectedProjectId' => $selectedProjectId,
            'tasks' => $tasks,
        ]);
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $this->taskService->create($request->validated());

        return ApiResponse::success($task, 'Task created.', 201);
    }

    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $task = $this->taskService->update($task, $request->validated());

        return ApiResponse::success($task, 'Task updated.');
    }

    public function destroy(Task $task): JsonResponse
    {
        Gate::authorize('manage', $task->project);
        $this->taskService->delete($task);

        return ApiResponse::success(message: 'Task deleted.');
    }

    public function reorder(ReorderTasksRequest $request): JsonResponse
    {
        $this->taskService->reorder($request->validated('ordered_ids'));

        return ApiResponse::success(message: 'Priorities updated.');
    }
}
