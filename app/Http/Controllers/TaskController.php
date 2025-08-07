<?php

/**
 * Task Controller
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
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

        $projects = Project::forUser(auth()->user())->get();

        return view('tasks.index', compact('tasks', 'projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $projects = Project::forUser(auth()->user())->get();
        $users = User::all();
        $selectedProject = $request->project_id;

        return view('tasks.create', compact('projects', 'users', 'selectedProject'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $project = Project::findOrFail($request->project_id);
        $this->authorize('view', $project);

        $task = Task::create($request->validated());

        ActivityLog::createLog(
            'task_created',
            "Created task: {$task->title} in project: {$project->title}",
            $project,
            $task
        );

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        $task->load(['project', 'assignedUser']);

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task): View
    {
        $this->authorize('update', $task);

        $users = User::all();

        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $oldStatus = $task->status;
        $task->update($request->validated());

        $statusChange = $oldStatus !== $task->status ? " (status: {$oldStatus} → {$task->status})" : '';

        ActivityLog::createLog(
            'task_updated',
            "Updated task: {$task->title}{$statusChange}",
            $task->project,
            $task
        );

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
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

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}