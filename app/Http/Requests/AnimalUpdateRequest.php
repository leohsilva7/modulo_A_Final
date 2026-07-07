<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AnimalUpdateRequest extends FormRequest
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
            'remove_images' => ['nullable', 'array'],
            'description' => ['nullable', 'string', 'max:250'],
            'size' => ['nullable', 'decimal:0,2'],
            'weight' => ['nullable', 'decimal:0,2'],
            'status_id' => ['nullable', 'integer', 'exists:status,id'],
            'images' => ['nullable', 'array', 'max:5'],
        ];
    }
}
