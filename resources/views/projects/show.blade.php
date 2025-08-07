<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-3xl font-bold text-slate-900">
                {{ $project->title }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" 
                   class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Task
                </a>
                <a href="{{ route('projects.edit', $project) }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-lg font-semibold text-sm text-slate-700 hover:bg-slate-50 transition-all duration-200 shadow-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Project
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto">
            <!-- Project Details -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 mb-8">
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2">
                            <h3 class="text-lg font-semibold text-slate-900 mb-2">Description</h3>
                            <p class="text-slate-600 mb-4">
                                {{ $project->description ?: 'No description provided.' }}
                            </p>
                            
                            <div class="mb-4">
                                <h4 class="text-md font-medium text-slate-900 mb-2">Progress</h4>
                                <div class="flex items-center space-x-4">
                                    <div class="flex-1">
                                        <div class="w-full bg-slate-200 rounded-full h-3">
                                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-3 rounded-full transition-all duration-300" style="width: {{ $project->completion_percentage }}%"></div>
                                        </div>
                                    </div>
                                    <span class="text-sm font-medium text-slate-600">{{ $project->completion_percentage }}%</span>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="bg-slate-50 rounded-lg p-4">
                                <h4 class="text-md font-medium text-slate-900 mb-3">Project Info</h4>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">Owner:</span>
                                        <span class="text-slate-900 font-medium">{{ $project->user->name }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">Total Tasks:</span>
                                        <span class="text-slate-900 font-medium">{{ $project->tasks->count() }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">Completed:</span>
                                        <span class="text-green-600 font-medium">{{ $project->tasks->where('status', 'done')->count() }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">In Progress:</span>
                                        <span class="text-blue-600 font-medium">{{ $project->tasks->where('status', 'in_progress')->count() }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">Todo:</span>
                                        <span class="text-slate-600 font-medium">{{ $project->tasks->where('status', 'todo')->count() }}</span>
                                    </div>
                                    @if($project->deadline)
                                        <div class="flex justify-between">
                                            <span class="text-slate-600">Deadline:</span>
                                            <span class="text-slate-900 font-medium @if($project->deadline->isPast()) text-red-600 @endif">
                                                {{ $project->deadline->format('M j, Y') }}
                                            </span>
                                        </div>
                                    @endif
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">Created:</span>
                                        <span class="text-slate-900 font-medium">{{ $project->created_at->format('M j, Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tasks -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-slate-900">Tasks</h3>
                        <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-md">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Task
                        </a>
                    </div>

                    @if($project->tasks->count() > 0)
                        <div class="space-y-6">
                            @foreach($project->tasks->groupBy('status') as $status => $tasks)
                                <div>
                                    <h4 class="text-md font-medium text-slate-900 mb-3 capitalize">
                                        {{ str_replace('_', ' ', $status) }} ({{ $tasks->count() }})
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($tasks as $task)
                                            <div class="bg-white border border-slate-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                                <div class="flex justify-between items-start mb-2">
                                                    <h5 class="font-medium text-slate-900">{{ $task->title }}</h5>
                                                    <div class="flex space-x-1">
                                                        <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:text-blue-800 p-1 rounded hover:bg-blue-50 transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                            </svg>
                                                        </a>
                                                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline" 
                                                              onsubmit="return confirm('Are you sure you want to delete this task?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50 transition-colors">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                                
                                                <div class="text-sm text-slate-600 space-y-1">
                                                    @if($task->assignedUser)
                                                        <div class="flex items-center">
                                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                            </svg>
                                                            {{ $task->assignedUser->name }}
                                                        </div>
                                                    @endif
                                                    @if($task->due_date)
                                                        <div class="flex items-center @if($task->isOverdue()) text-red-600 @endif">
                                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                            </svg>
                                                            {{ $task->due_date->format('M j, Y') }}
                                                            @if($task->isOverdue())
                                                                <span class="ml-1 text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">Overdue</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <p class="text-slate-600 mb-4">This project doesn't have any tasks yet.</p>
                            <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" 
                               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-md">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Create First Task
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>