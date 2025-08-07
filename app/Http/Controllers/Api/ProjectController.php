<?php

/**
 * API Project Controller
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Project::with(['user', 'tasks'])
            ->forUser(auth()->user());

        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $projects = $query->latest()->paginate(10);

        return response()->json([
            'data' => ProjectResource::collection($projects),
            'meta' => [
                'current_page' => $projects->currentPage(),
                'last_page' => $projects->lastPage(),
                'per_page' => $projects->perPage(),
                'total' => $projects->total(),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = Project::create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        $project->load(['user', 'tasks']);

        ActivityLog::createLog(
            'project_created',
            "Created project: {$project->title}",
            $project
        );

        return response()->json([
            'message' => 'Project created successfully.',
            'data' => new ProjectResource($project)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        $project->load(['user', 'tasks.assignedUser']);

        return response()->json([
            'data' => new ProjectResource($project)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $oldTitle = $project->title;
        $project->update($request->validated());
        $project->load(['user', 'tasks']);

        ActivityLog::createLog(
            'project_updated',
            "Updated project: {$oldTitle} → {$project->title}",
            $project
        );

        return response()->json([
            'message' => 'Project updated successfully.',
            'data' => new ProjectResource($project)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        $title = $project->title;
        $project->delete();

        ActivityLog::createLog(
            'project_deleted',
            "Deleted project: {$title}"
        );

        return response()->json([
            'message' => 'Project deleted successfully.'
        ]);
    }
}