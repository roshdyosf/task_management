<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;
use App\Models\Project;

class UpdateTaskRequest extends BaseRequest
{


    public function authorize(): bool
    {
        $task = $this->route('task');

        if ($task === null) {
            return false;
        }

        if (! $this->ownsProject($task->project)) {
            return false;
        }

        if ($this->filled('project_id')) {
            return $this->ownsProject(Project::query()->find($this->integer('project_id')));
        }

        return true;
    }
    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            "name" => ["sometimes", ...$this->nameRules()],
        ];
    }
}
