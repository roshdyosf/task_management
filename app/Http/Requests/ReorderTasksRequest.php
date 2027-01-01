<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;
use App\Models\Project;
use App\Models\Task;

class ReorderTasksRequest extends BaseRequest
{
    public function authorize(): bool
    {
        $ids = $this->input('ordered_ids', []);

        if (! is_array($ids) || $ids === [] || $this->user() === null) {
            return true;
        }

        $projectIds = Task::query()->whereIn('id', $ids)->pluck('project_id')->unique();

        return $projectIds->isNotEmpty()
            && $projectIds->every(fn(int $id): bool => $this->ownsProject(Project::query()->find($id)));
    }
    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['required', 'integer', 'distinct', 'exists:tasks,id'],
        ];
    }
}
