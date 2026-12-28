<?php

namespace App\Http\Requests;

use App\Enums\PropertyStatus;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * PUT/PATCH /api/properties/{id} — partial updates via "sometimes" rules (only sent fields).
 */
class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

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
        /** @var Property $property */
        $property = $this->route('property');
        // Uniqueness is evaluated in the target project (body project_id or current row).
        $projectId = $this->input('project_id', $property->project_id);

        return [
            'project_id' => ['sometimes', 'required', 'integer', 'exists:projects,id'],
            'label' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('properties', 'label')
                    ->where(fn ($query) => $query->where('project_id', $projectId))
                    ->ignore($property->id),
            ],
            'status' => ['sometimes', 'required', Rule::enum(PropertyStatus::class)],
            'price' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
        ];
    }
}
