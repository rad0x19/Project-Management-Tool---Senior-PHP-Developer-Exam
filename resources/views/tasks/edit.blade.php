<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Edit Task</h2>
                <p class="text-slate-600 mt-1">Update task details</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="card">
            <div class="p-6">
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-6">
                        <x-input-label for="title" value="Title" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $task->title)" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <!-- Project (Read Only) -->
                    <div class="mb-6">
                        <x-input-label for="project" value="Project" />
                        <input type="text" value="{{ $task->project->title }}" readonly
                               class="mt-1 block w-full rounded-lg border-slate-300 bg-slate-100 shadow-sm">
                        <p class="mt-1 text-sm text-slate-600">Project cannot be changed when editing a task.</p>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <x-input-label for="status" value="Status" />
                        <select name="status" id="status" required
                                class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="todo" {{ old('status', $task->status) === 'todo' ? 'selected' : '' }}>Todo</option>
                            <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done" {{ old('status', $task->status) === 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <!-- Assigned To -->
                    <div class="mb-6">
                        <x-input-label for="assigned_to" value="Assign To (Optional)" />
                        <select name="assigned_to" id="assigned_to"
                                class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select a user</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
                    </div>

                    <!-- Due Date -->
                    <div class="mb-6">
                        <x-input-label for="due_date" value="Due Date (Optional)" />
                        <x-text-input id="due_date" class="block mt-1 w-full" type="datetime-local" name="due_date" :value="old('due_date', $task->due_date?->format('Y-m-d\TH:i'))" />
                        <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex items-center justify-end space-x-3">
                        <a href="{{ route('tasks.show', $task) }}" 
                           class="btn-secondary">
                            Cancel
                        </a>
                        <x-primary-button>
                            Update Task
                        </x-primary-button>
                    </div>
                </form>

                <!-- Delete Task -->
                <div class="mt-8 pt-6 border-t border-slate-200">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-red-800 mb-2">Danger Zone</h3>
                        <p class="text-sm text-red-600 mb-4">Once you delete a task, there is no going back. Please be certain.</p>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200">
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
</x-app-layout>