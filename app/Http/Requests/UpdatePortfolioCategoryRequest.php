<?php

namespace App\Http\Requests;

use App\Models\PortfolioCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePortfolioCategoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var PortfolioCategory $portfolioCategory */
        $portfolioCategory = $this->route('portfolio_category');

        return [
            'category_name' => ['required', 'string', 'max:255'],
            'category_slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('portfolio_categories', 'category_slug')->ignore($portfolioCategory->id),
            ],
            'status' => ['nullable', 'boolean'],
        ];
    }
}
