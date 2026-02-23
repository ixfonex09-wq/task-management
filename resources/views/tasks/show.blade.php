@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="container mx-auto p-4">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Task Details</h1>
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Back to List</a>
        </div>

        <div class="card bg-base-100 shadow-xl">
            <div class="card-body">
                <!-- Title -->
                <div class="mb-6">
                    <h2 class="card-title text-2xl">{{ $task->title }}</h2>
                </div>

                <!-- Status & Priority Badges -->
                <div class="flex gap-4 mb-6">
                    @php
                        $statusColors = [
                            'pending' => 'badge-warning',
                            'in_progress' => 'badge-info',
                            'completed' => 'badge-success'
                        ];
                        $priorityColors = [
                            'low' => 'badge-ghost',
                            'medium' => 'badge-primary',
                            'high' => 'badge-secondary'
                        ];
                    @endphp
                    <span class="badge {{ $statusColors[$task->status] }} badge-lg">
                        Status: {{ str_replace('_', ' ', ucfirst($task->status)) }}
                    </span>
                    <span class="badge {{ $priorityColors[$task->priority] }} badge-lg">
                        Priority: {{ ucfirst($task->priority) }}
                    </span>
                </div>

                <!-- Description -->
                @if($task->description)
                    <div class="mb-6">
                        <h3 class="font-bold text-lg mb-2">Description</h3>
                        <p class="text-base-content/70">{{ $task->description }}</p>
                    </div>
                @endif

                <!-- Task Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-bold text-lg mb-2">Due Date</h3>
                        <p class="text-base-content/70">{{ $task->due_date->format('F j, Y') }}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg mb-2">Assigned To</h3>
                        <p class="text-base-content/70">{{ $task->assignedTo->name }}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg mb-2">Created By</h3>
                        <p class="text-base-content/70">{{ $task->createdBy->name }}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg mb-2">Created At</h3>
                        <p class="text-base-content/70">{{ $task->created_at->format('F j, Y g:i A') }}</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end gap-2 border-t pt-6">
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">Edit Task</a>
                    @endcan

                    @can('changeStatus', $task)
                        @if($task->status !== 'completed')
                            <form method="POST" action="{{ route('tasks.update-status', $task) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-success">Mark Complete</button>
                            </form>
                        @endif
                    @endcan

                    @can('delete', $task)
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-error" onclick="return confirm('Are you sure you want to delete this task?')">Delete Task</button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection