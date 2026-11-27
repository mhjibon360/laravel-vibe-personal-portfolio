<?php

namespace App\Http\Requests;

use App\Models\HeroTypewriter;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHeroTypewriterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var HeroTypewriter $heroTypewriter */
        $heroTypewriter = $this->route('hero_typewriter');

        return [
            'text' => ['required', 'string'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('hero_typewriters', 'slug')->ignore($heroTypewriter->id),
            ],
            'status' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            /** @var HeroTypewriter $heroTypewriter */
            $heroTypewriter = $this->route('hero_typewriter');

            $this->merge([
                'slug' => $heroTypewriter->slug,
            ]);
        }
    }
}
