<?php

namespace App\Http\Resources;

use App\Enums\PropertyStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shapes one property for JSON. Laravel wraps collections in { "data": [ ... ] }.
 *
 * @mixin \App\Models\Property
 */
class PropertyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Enum cast → string in JSON; plain string kept for safety if cast is bypassed.
        $status = $this->status instanceof PropertyStatus
            ? $this->status->value
            : $this->status;

        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'label' => $this->label,
            'status' => $status,
            'price' => $this->price,
            'project' => ProjectResource::make($this->whenLoaded('project')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
