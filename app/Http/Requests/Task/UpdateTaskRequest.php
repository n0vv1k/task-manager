<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'min:2', 'max:160'],
            'description' => ['nullable', 'string', 'max:4000'],
            'status' => ['nullable', Rule::in(['todo', 'in_progress', 'done'])],
            'position' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'due_at' => ['nullable', 'date'],
        ];
    }
}
