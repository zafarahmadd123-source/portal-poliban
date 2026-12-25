<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $program = $this->route('studyProgram');

        return $program ? $this->user()->can('update', $program) : $this->user()->can('create', StudyProgram::class);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        }
    }

    public function rules(): array
    {
        $program = $this->route('studyProgram');
        $ignoreId = $program instanceof StudyProgram ? $program->getKey() : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('study_programs', 'slug')->ignore($ignoreId)],
            'degree' => ['required', Rule::in(['D3', 'D4'])],
            'department' => ['required', 'string', 'max:255'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:100'],
            'credits' => ['nullable', 'integer', 'min:1', 'max:200'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'icon' => ['nullable', 'string', 'max:100'],
            'icon_tone' => ['nullable', Rule::in(['primary', 'secondary'])],
            'courses' => ['nullable', 'string'],
            'careers' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
