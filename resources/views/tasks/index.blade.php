@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div class="container mx-auto p-4">
    <!-- Header with title and create button -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Tasks</h1>
        @can('create', App\Models\Task::class)
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                Create New Task
            </a>
        @endcan
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Form -->
    <div class="card bg-base-100 shadow-xl mb-6">
        <div class="card-body">
            <h2 class="card-title">Filter Tasks</h2>
            <form method="GET" action="{{ route('tasks.index') }}" class="flex gap-4 items-end">
                <div class="form-control w-full max-w-xs">
                    <label class="label">
                        <span class="label-text">Status</span>
                    </label>
                    <select name="status" class="select select-bordered">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <div class="form-control w-full max-w-xs">
                    <label class="label">
                        <span class="label-text">Priority</span>
                    </label>
                    <select name="priority" class="select select-bordered">
                        <option value="">All Priority</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <div class="form-control">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                </div>

                @if(request('status') || request('priority'))
                    <div class="form-control">
                        <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Clear Filters</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Tasks Table -->
    <div class="overflow-x-auto">
        <table class="table table-zebra">
            <!-- head -->
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Assigned To</th>
                    <th>Created By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr>
                        <td class="font-bold">{{ $task->title }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'badge-warning',
                                    'in_progress' => 'badge-info',
                                    'completed' => 'badge-success'
                                ];
                            @endphp
                            <span class="badge {{ $statusColors[$task->status] }}">
                                {{ str_replace('_', ' ', ucfirst($task->status)) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $priorityColors = [
                                    'low' => 'badge-ghost',
                                    'medium' => 'badge-primary',
                                    'high' => 'badge-secondary'
                                ];
                            @endphp
                            <span class="badge {{ $priorityColors[$task->priority] }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>
                        <td>{{ $task->due_date->format('M d, Y') }}</td>
                        <td>{{ $task->assignedTo->name }}</td>
                        <td>{{ $task->createdBy->name }}</td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-info">View</a>
                                
                                @can('update', $task)
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-primary">Edit</a>
                                @endcan

                                @can('delete', $task)
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-error" onclick="return confirm('Are you sure you want to delete this task?')">Delete</button>
                                    </form>
                                @endcan

                                @can('changeStatus', $task)
                                    @if($task->status !== 'completed')
                                        <form method="POST" action="{{ route('tasks.update-status', $task) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-sm btn-success">Mark Complete</button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No tasks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $tasks->links() }}
    </div>
</div>
@endsection