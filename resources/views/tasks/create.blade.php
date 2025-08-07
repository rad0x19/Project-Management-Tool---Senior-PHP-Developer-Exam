<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Create Task</h2>
                <p class="text-slate-600 mt-1">Add a new task to your project</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="card">
            <div class="p-6">
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf

                    <!-- Title -->
                    <div class="mb-6">
                        <x-input-label for="title" value="Title" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <!-- Project -->
                    <div class="mb-6">
                        <x-input-label for="project_id" value="Project" />
                        <select name="project_id" id="project_id" required
                                class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select a project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" 
                                        {{ (old('project_id', $selectedProject) == $project->id) ? 'selected' : '' }}>
                                    {{ $project->title }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('project_id')" class="mt-2" />
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <x-input-label for="status" value="Status" />
                        <select name="status" id="status" required
                                class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="todo" {{ old('status', 'todo') === 'todo' ? 'selected' : '' }}>Todo</option>
                            <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done" {{ old('status') === 'done' ? 'selected' : '' }}>Done</option>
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
                                <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
                    </div>

                    <!-- Due Date -->
                    <div class="mb-6">
                        <x-input-label for="due_date" value="Due Date (Optional)" />
                        <x-text-input id="due_date" class="block mt-1 w-full" type="datetime-local" name="due_date" :value="old('due_date')" />
                        <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex items-center justify-end space-x-3">
                        <a href="{{ route('tasks.index') }}" 
                           class="btn-secondary">
                            Cancel
                        </a>
                        <x-primary-button>
                            Create Task
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>