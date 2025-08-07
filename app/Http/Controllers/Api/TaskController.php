<?php

/**
 * API Task Controller
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Models\Project;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Task::with(['project', 'assignedUser'])
            ->forUser(auth()->user());

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('project_id') && $request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->latest()->paginate(15);

        return response()->json([
            'data' => TaskResource::collection($tasks),
            'meta' => [
                'current_page' => $tasks->currentPage(),
                'last_page' => $tasks->lastPage(),
                'per_page' => $tasks->perPage(),
                'total' => $tasks->total(),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $project = Project::findOrFail($request->project_id);
        $this->authorize('view', $project);

        $task = Task::create($request->validated());
        $task->load(['project', 'assignedUser']);

        ActivityLog::createLog(
            'task_created',
            "Created task: {$task->title} in project: {$project->title}",
            $project,
            $task
        );

        return response()->json([
            'message' => 'Task created successfully.',
            'data' => new TaskResource($task)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $task->load(['project', 'assignedUser']);

        return response()->json([
            'data' => new TaskResource($task)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $oldStatus = $task->status;
        $task->update($request->validated());
        $task->load(['project', 'assignedUser']);

        $statusChange = $oldStatus !== $task->status ? " (status: {$oldStatus} → {$task->status})" : '';

        ActivityLog::createLog(
            'task_updated',
            "Updated task: {$task->title}{$statusChange}",
            $task->project,
            $task
        );

        return response()->json([
            'message' => 'Task updated successfully.',
            'data' => new TaskResource($task)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $title = $task->title;
        $project = $task->project;
        $task->delete();

        ActivityLog::createLog(
            'task_deleted',
            "Deleted task: {$title}",
            $project
        );

        return response()->json([
            'message' => 'Task deleted successfully.'
        ]);
    }
}