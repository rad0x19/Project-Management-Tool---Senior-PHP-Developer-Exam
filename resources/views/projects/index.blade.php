<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Projects</h2>
                <p class="text-slate-600 mt-1">Manage and track your projects</p>
            </div>
            <a href="{{ route('projects.create') }}" class="btn-primary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create Project
            </a>
        </div>
    </x-slot>

    <!-- Search and Filters -->
    <div class="mb-8">
        <div class="card p-6">
            <form method="GET" action="{{ route('projects.index') }}" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search projects..." 
                           class="form-input">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search
                    </button>
                    @if(request('search'))
                        <a href="{{ route('projects.index') }}" class="btn-secondary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if($projects->count() > 0)
        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($projects as $project)
                <div class="card group">
                    <div class="p-6">
                        <!-- Project Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-slate-900 group-hover:text-blue-600 transition-colors duration-200">
                                    <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                                </h3>
                                <p class="text-slate-600 text-sm mt-1">Created {{ $project->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="ml-4">
                                <div class="flex items-center space-x-1">
                                    @can('update', $project)
                                        <a href="{{ route('projects.edit', $project) }}" 
                                           class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                    @endcan
                                    @can('delete', $project)
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    onclick="return confirm('Are you sure you want to delete this project?')"
                                                    class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>

                        <!-- Project Description -->
                        <p class="text-slate-600 text-sm mb-4 line-clamp-2">{{ Str::limit($project->description, 100) }}</p>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-slate-700">Progress</span>
                                <span class="text-sm text-slate-600">{{ $project->completion_percentage }}%</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-2 rounded-full transition-all duration-300"
                                     style="width: {{ $project->completion_percentage }}%"></div>
                            </div>
                        </div>

                        <!-- Project Stats -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="text-center p-3 bg-slate-50 rounded-lg">
                                <div class="text-lg font-semibold text-slate-900">{{ $project->tasks->count() }}</div>
                                <div class="text-xs text-slate-600">Total Tasks</div>
                            </div>
                            <div class="text-center p-3 bg-slate-50 rounded-lg">
                                <div class="text-lg font-semibold text-green-600">{{ $project->tasks->where('status', 'done')->count() }}</div>
                                <div class="text-xs text-slate-600">Completed</div>
                            </div>
                        </div>

                        <!-- Deadline -->
                        @if($project->deadline)
                            <div class="flex items-center text-sm {{ $project->deadline->isPast() ? 'text-red-600' : 'text-slate-600' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v14a2 2 0 002 2z"></path>
                                </svg>
                                Due {{ $project->deadline->format('M j, Y') }}
                                @if($project->deadline->isPast())
                                    <span class="ml-1 text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Overdue</span>
                                @endif
                            </div>
                        @else
                            <div class="flex items-center text-sm text-slate-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v14a2 2 0 002 2z"></path>
                                </svg>
                                No deadline set
                            </div>
                        @endif
                    </div>

                    <!-- Project Footer -->
                    <div class="px-6 py-3 bg-slate-50 border-t border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="text-xs text-slate-500">
                                Owner: {{ $project->user->name }}
                            </div>
                            <a href="{{ route('projects.show', $project) }}" 
                               class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                View Details
                                <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($projects->hasPages())
            <div class="card p-4">
                {{ $projects->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="card">
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                @if(request('search'))
                    <h3 class="text-lg font-medium text-slate-900 mb-2">No projects found</h3>
                    <p class="text-slate-600 mb-4">No projects match your search criteria.</p>
                    <a href="{{ route('projects.index') }}" class="btn-secondary">Clear Search</a>
                @else
                    <h3 class="text-lg font-medium text-slate-900 mb-2">No projects yet</h3>
                    <p class="text-slate-600 mb-4">Create your first project to get started with managing your work.</p>
                    <a href="{{ route('projects.create') }}" class="btn-primary">Create Your First Project</a>
                @endif
            </div>
        </div>
    @endif
</x-app-layout>