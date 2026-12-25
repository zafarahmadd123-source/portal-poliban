<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VisionMissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'vision' => ['required', 'string'],
            'missions' => ['required', 'string'],
            'overview' => ['required', 'string'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
