<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:255|unique:courses,code',
            'title' => 'required|string|max:255',
            'credits' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ];
    }
}