<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Project;

class BaseRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<int, string>
     */
    protected function nameRules(): array
    {
        return ['required', 'string', 'max:255'];
    }
    protected function ownsProject(?Project $project): bool
    {
        return $project !== null
            && $this->user() !== null
            && $this->user()->can('manage', $project);
    }
}
