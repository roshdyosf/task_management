<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class UpdateProjectRequest extends BaseRequest
{

    public function authorize(): bool
    {
        return $this->ownsProject($this->route('project'));
    }
    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            "name" => ["sometimes", ...$this->nameRules()],
        ];
    }
}
