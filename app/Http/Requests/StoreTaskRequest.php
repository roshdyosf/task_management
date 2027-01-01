<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;
use App\Models\Project;

class StoreTaskRequest extends BaseRequest
{
    public function authorize(): bool
    {
        $projectId = $this->integer('project_id');

        if ($projectId === 0) {
            return true;
        }

        return $this->ownsProject(Project::query()->find($projectId));
    }
    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', ...$this->nameRules()],
            'project_id' => ['sometimes', 'integer', 'exists:projects,id']
        ];
    }
}
