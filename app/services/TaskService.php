<?php

namespace App\services;

use App\Models\Task;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function create(array $data): Task
    {
        return DB::transaction(function () use ($data): Task {
            $projectId = (int) $data['project_id'];
            $nextPriority = ((int) Task::query()
                ->where('project_id', $projectId)
                ->max('priority')) + 1;

            return Task::query()->create([
                'name' => $data['name'],
                'project_id' => $projectId,
                'priority' => $nextPriority,
            ]);
        });
    }
    public function update(Task $task, array $data): Task
    {
        return DB::transaction(function () use ($task, $data): Task {
            $oldProjectId = (int) $task->project_id;
            $newProjectId = isset($data['project_id']) ? (int) $data['project_id'] : $oldProjectId;

            $payload = [];
            if (array_key_exists('name', $data)) {
                $payload['name'] = $data['name'];
            }

            if ($newProjectId !== $oldProjectId) {
                $payload['project_id'] = $newProjectId;
                $payload['priority'] = ((int) Task::query()
                    ->where('project_id', $newProjectId)
                    ->max('priority')) + 1;
            }

            if ($payload !== []) {
                $task->update($payload);
            }

            if ($newProjectId !== $oldProjectId) {
                $this->normalizeProject($oldProjectId);
            }

            return $task->refresh();
        });
    }

    public function delete(Task $task): void
    {
        DB::transaction(function () use ($task): void {
            $projectId = (int) $task->project_id;
            $task->delete();
            $this->normalizeProject($projectId);
        });
    }
    public function reorder(array $orderedIds): void
    {
        DB::transaction(function () use ($orderedIds): void {
            foreach (array_values($orderedIds) as $index => $taskId) {
                Task::query()
                    ->whereKey($taskId)
                    ->update(['priority' => $index + 1]);
            }
        });
    }

    public function normalizeProject(int $projectId): void
    {
        $ids = Task::query()
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        $this->reorder($ids);
    }
}
