<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class StoreProjectRequest extends BaseRequest
{
    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            "name" => $this->nameRules(),
        ];
    }
}
