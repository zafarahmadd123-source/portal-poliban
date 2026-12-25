<?php

namespace App\Http\Requests\Admin;

use App\Models\Internship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InternshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        $internship = $this->route('internship');

        return $internship ? $this->user()->can('update', $internship) : $this->user()->can('create', Internship::class);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        }
    }

    public function rules(): array
    {
        $internship = $this->route('internship');
        $ignoreId = $internship instanceof Internship ? $internship->getKey() : null;

        return [
            'partner_id' => ['required', 'integer', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('internships', 'slug')->ignore($ignoreId)],
            'location' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:100'],
            'deadline' => ['required', 'date'],
            'quota' => ['required', 'integer', 'min:0', 'max:65535'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'apply_url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', Rule::in(['aktif', 'ditutup'])],
        ];
    }
}
