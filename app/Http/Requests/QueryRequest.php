<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class QueryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'sort_by' => ['nullable', 'string', 'in:asc,desc'],
            'max_size' => ['nullable', 'decimal:0,2'],
            'min_size' => ['nullable', 'decimal:0,2'],
            'max_weight' => ['nullable', 'decimal:0,2'],
            'min_weight' => ['nullable', 'decimal:0,2'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'risk' => ['nullable', 'string'],
        ];
    }
}
