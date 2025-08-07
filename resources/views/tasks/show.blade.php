<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">{{ $task->title }}</h2>
                <p class="text-slate-600 mt-1">Task details and information</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('tasks.edit', $task) }}" 
                   class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Task
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="card">
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Task Details</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-slate-600">Status:</span>
                                <span class="ml-2 status-badge 
                                    @if($task->status === 'done') status-done
                                    @elseif($task->status === 'in_progress') status-in-progress
                                    @else status-todo @endif">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                                @if($task->isOverdue())
                                    <span class="ml-2 status-badge bg-red-100 text-red-800">
                                        Overdue
                                    </span>
                                @endif
                            </div>
                            
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-slate-600">Project:</span>
                                <a href="{{ route('projects.show', $task->project) }}" class="ml-2 text-blue-600 hover:text-blue-800">
                                    {{ $task->project->title }}
                                </a>
                            </div>
                            
                            @if($task->assignedUser)
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-slate-600">Assigned to:</span>
                                    <span class="ml-2 text-slate-900">{{ $task->assignedUser->name }}</span>
                                </div>
                            @endif
                            
                            @if($task->due_date)
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-slate-600">Due Date:</span>
                                    <span class="ml-2 text-slate-900 @if($task->isOverdue()) text-red-600 @endif">
                                        {{ $task->due_date->format('M j, Y \a\t g:i A') }}
                                        @if($task->isOverdue())
                                            ({{ $task->due_date->diffForHumans() }})
                                        @endif
                                    </span>
                                </div>
                            @endif
                            
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-slate-600">Created:</span>
                                <span class="ml-2 text-slate-900">{{ $task->created_at->format('M j, Y \a\t g:i A') }}</span>
                            </div>
                            
                            @if($task->created_at != $task->updated_at)
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-slate-600">Last Updated:</span>
                                    <span class="ml-2 text-slate-900">{{ $task->updated_at->format('M j, Y \a\t g:i A') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div>
                        <div class="bg-slate-50 rounded-lg p-4">
                            <h4 class="text-md font-medium text-slate-900 mb-3">Quick Actions</h4>
                            <div class="space-y-3">
                                <a href="{{ route('tasks.edit', $task) }}" 
                                   class="block w-full btn-primary text-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit Task
                                </a>
                                
                                <a href="{{ route('projects.show', $task->project) }}" 
                                   class="block w-full btn-secondary text-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    View Project
                                </a>
                                
                                <a href="{{ route('tasks.index') }}" 
                                   class="block w-full btn-secondary text-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                    All Tasks
                                </a>
                                
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" 
                                      onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="block w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Delete Task
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Task Details</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Status:</span>
                                    <span class="ml-2 px-2 py-1 text-xs rounded-full 
                                        @if($task->status === 'done') bg-green-100 text-green-800 
                                        @elseif($task->status === 'in_progress') bg-blue-100 text-blue-800 
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                    @if($task->isOverdue())
                                        <span class="ml-2 px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                            Overdue
                                        </span>
                                    @endif
                                </div>
                                
                                <div>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Project:</span>
                                    <a href="{{ route('projects.show', $task->project) }}" class="ml-2 text-blue-600 hover:text-blue-800">
                                        {{ $task->project->title }}
                                    </a>
                                </div>
                                
                                @if($task->assignedUser)
                                    <div>
                                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Assigned to:</span>
                                        <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $task->assignedUser->name }}</span>
                                    </div>
                                @endif
                                
                                @if($task->due_date)
                                    <div>
                                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Due Date:</span>
                                        <span class="ml-2 text-gray-900 dark:text-gray-100 @if($task->isOverdue()) text-red-600 @endif">
                                            {{ $task->due_date->format('M j, Y \a\t g:i A') }}
                                            @if($task->isOverdue())
                                                ({{ $task->due_date->diffForHumans() }})
                                            @endif
                                        </span>
                                    </div>
                                @endif
                                
                                <div>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Created:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $task->created_at->format('M j, Y \a\t g:i A') }}</span>
                                </div>
                                
                                @if($task->created_at != $task->updated_at)
                                    <div>
                                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Last Updated:</span>
                                        <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $task->updated_at->format('M j, Y \a\t g:i A') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-3">Quick Actions</h4>
                                <div class="space-y-2">
                                    <a href="{{ route('tasks.edit', $task) }}" 
                                       class="block w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center">
                                        Edit Task
                                    </a>
                                    
                                    <a href="{{ route('projects.show', $task->project) }}" 
                                       class="block w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-center">
                                        View Project
                                    </a>
                                    
                                    <a href="{{ route('tasks.index') }}" 
                                       class="block w-full bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-center">
                                        All Tasks
                                    </a>
                                    
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" 
                                          onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="block w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-center">
                                            Delete Task
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>