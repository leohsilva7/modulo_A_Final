<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AnimalRequest extends FormRequest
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
            'name' => ['required', 'string', 'unique:animals,name'],
            'scientific_name' => ['required', 'string', 'unique:animals,scientific_name'],
            'description' => ['required', 'string', 'max:250'],
            'size' => ['required', 'decimal:0,2'],
            'weight' => ['required', 'decimal:0,2'],
            'feed_class_id' => ['required', 'integer', 'exists:feed_classes,id'],
            'extinction_risk_id' => ['required', 'integer', 'exists:extinction_risks,id'],
            'status_id' => ['required', 'integer', 'exists:status,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'images' => ['required', 'array', 'max:5'],
        ];
    }
}
