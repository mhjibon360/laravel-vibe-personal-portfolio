<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteCaptionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'portfolio_title' => ['nullable', 'string', 'max:255'],
            'portfolio_desc' => ['nullable', 'string'],
            'skill_title' => ['nullable', 'string', 'max:255'],
            'skill_desc' => ['nullable', 'string'],
            'skill_img' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'client_title' => ['nullable', 'string', 'max:255'],
            'client_desc' => ['nullable', 'string'],
            'blog_title' => ['nullable', 'string', 'max:255'],
            'blog_desc' => ['nullable', 'string'],
            'contact_title' => ['nullable', 'string', 'max:255'],
            'contact_desc' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}
