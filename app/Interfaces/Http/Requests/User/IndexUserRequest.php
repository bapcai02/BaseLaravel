<?php

namespace App\Interfaces\Http\Requests\User;

use App\Constants\Pagination;
use App\Interfaces\Http\Requests\BaseFormRequest;

class IndexUserRequest extends BaseFormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'searchFields' => ['sometimes', 'nullable', 'string', 'max:500'],
            'orderBy' => ['sometimes', 'nullable', 'string', 'max:64'],
            'sortedBy' => ['sometimes', 'nullable', 'string', 'in:asc,desc'],
            'per_page' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:'.Pagination::MAX_PER_PAGE],
            'page' => ['sometimes', 'nullable', 'integer', 'min:1'],
        ];
    }
}
