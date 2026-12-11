<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ImportCollegesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('colleges.import_external');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if ($this->routeIs('admin.colleges-import.state-chunk')) {
            return [
                'state' => ['required', 'string', 'max:120'],
                'offset' => ['nullable', 'integer', 'min:0'],
                'chunk_size' => ['nullable', 'integer', 'min:1', 'max:100'],
                'skip_existing' => ['nullable', 'boolean'],
            ];
        }

        return [
            'state' => ['required', 'string', 'max:120'],
            'aicte_ids' => ['required', 'array', 'min:1', 'max:50'],
            'aicte_ids.*' => ['required', 'string', 'max:100'],
            'skip_existing' => ['nullable', 'boolean'],
            'items' => ['nullable', 'array'],
        ];
    }
}
