<?php

namespace App\Http\Requests;

use App\Enums\PropertyStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/properties — runs before PropertyController@store; 422 stops the controller.
 */
class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Trim label so " Apt 101 " and "Apt 101" are validated and stored consistently. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('label'))) {
            $this->merge(['label' => trim($this->input('label'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'label' => [
                'required',
                'string',
                'max:255',
                // Scoped unique: same label on another project is OK (see migration composite index).
                Rule::unique('properties', 'label')->where(
                    fn ($query) => $query->where('project_id', $this->input('project_id'))
                ),
            ],
            'status' => ['required', Rule::enum(PropertyStatus::class)],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
        ];
    }
}
