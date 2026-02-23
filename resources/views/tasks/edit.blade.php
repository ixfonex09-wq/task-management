@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="container mx-auto p-4">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Edit Task</h1>

        <div class="card bg-base-100 shadow-xl">
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="form-control w-full mb-4">
                        <label class="label" for="title">
                            <span class="label-text">Title</span>
                        </label>
                        <input type="text" 
                               name="title" 
                               id="title" 
                               value="{{ old('title', $task->title) }}"
                               class="input input-bordered w-full @error('title') input-error @enderror" 
                               required />
                        @error('title')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-control w-full mb-4">
                        <label class="label" for="description">
                            <span class="label-text">Description</span>
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4"
                                  class="textarea textarea-bordered w-full @error('description') textarea-error @enderror">{{ old('description', $task->description) }}</textarea>
                        @error('description')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Status -->
                        <div class="form-control w-full mb-4">
                            <label class="label" for="status">
                                <span class="label-text">Status</span>
                            </label>
                            <select name="status" 
                                    id="status" 
                                    class="select select-bordered w-full @error('status') select-error @enderror" 
                                    required>
                                <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('status')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>

                        <!-- Priority -->
                        <div class="form-control w-full mb-4">
                            <label class="label" for="priority">
                                <span class="label-text">Priority</span>
                            </label>
                            <select name="priority" 
                                    id="priority" 
                                    class="select select-bordered w-full @error('priority') select-error @enderror" 
                                    required>
                                <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                            @error('priority')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Due Date -->
                        <div class="form-control w-full mb-4">
                            <label class="label" for="due_date">
                                <span class="label-text">Due Date</span>
                            </label>
                            <input type="date" 
                                   name="due_date" 
                                   id="due_date" 
                                   value="{{ old('due_date', $task->due_date->format('Y-m-d')) }}"
                                   class="input input-bordered w-full @error('due_date') input-error @enderror" 
                                   required />
                            @error('due_date')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>

                        <!-- Assigned To -->
                        <div class="form-control w-full mb-4">
                            <label class="label" for="assigned_to">
                                <span class="label-text">Assign To</span>
                            </label>
                            <select name="assigned_to" 
                                    id="assigned_to" 
                                    class="select select-bordered w-full @error('assigned_to') select-error @enderror" 
                                    required>
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->roles->pluck('name')->join(', ') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                                <label class="label">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </label>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection