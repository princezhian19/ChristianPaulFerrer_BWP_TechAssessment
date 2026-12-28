<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Property CRUD. Writes delegate validation to form requests; this class only queries Eloquent.
 */
class PropertyController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        // Unknown project_id must 422 (exists rule), not silently return [].
        $validated = $request->validate([
            'project_id' => ['sometimes', 'integer', 'exists:projects,id'],
        ]);

        $properties = Property::query()
            ->with('project')
            ->when(
                array_key_exists('project_id', $validated),
                fn ($query) => $query->where('project_id', $validated['project_id'])
            )
            ->orderBy('id')
            ->get();

        return PropertyResource::collection($properties);
    }

    /** {property} is injected by route binding; 404 is handled before this runs. */
    public function show(Property $property): PropertyResource
    {
        $property->load('project');

        return PropertyResource::make($property);
    }

    public function store(StorePropertyRequest $request): JsonResponse
    {
        $property = Property::query()->create($request->validated());
        $property->load('project');

        return PropertyResource::make($property)
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdatePropertyRequest $request, Property $property): PropertyResource
    {
        $property->update($request->validated());
        $property->load('project');

        return PropertyResource::make($property);
    }

    public function destroy(Property $property): JsonResponse
    {
        $id = $property->id;
        $property->delete();

        return response()->json([
            'data' => [
                'id' => $id,
                'deleted' => true,
            ],
        ]);
    }
}
