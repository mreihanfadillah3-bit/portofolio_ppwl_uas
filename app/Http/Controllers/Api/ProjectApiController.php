<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $projects = Project::query()
            ->with(['category', 'tags', 'images'])
            ->where('status', 'published')
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', function ($categoryQuery) use ($request) {
                    $categoryQuery->where('slug', $request->input('category'));
                });
            })
            ->when($request->boolean('featured'), function ($query) {
                $query->where('is_featured', true);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function show(string $slug): ProjectResource
    {
        $project = Project::query()
            ->with(['category', 'tags', 'images'])
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProjectResource($project);
    }
}
