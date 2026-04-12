<?php

namespace App\Interfaces\Http\Requests;

use App\Support\ApiResponder;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;

abstract class BaseFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize validation failure to {@see ValidationException} so the global
     * API exception handler can return the standard JSON envelope.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new ValidationException($validator);
    }

    /**
     * Return the standard API JSON envelope for authorization failures.
     */
    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(
            ApiResponder::error(__('api.forbidden_action'), 403)
        );
    }
}
