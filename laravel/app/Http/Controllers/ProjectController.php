<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Read-only project list for the assessment (no project write endpoints).
 */
class ProjectController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        // withCount avoids N+1; ProjectResource exposes it as properties_count via whenCounted.
        $projects = Project::query()
            ->withCount('properties')
            ->orderBy('id')
            ->get();

        return ProjectResource::collection($projects);
    }
}
