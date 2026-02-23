<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of tasks
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Task::with(['assignedTo', 'createdBy']);

        // Filter based on user role
        if ($user->hasRole('employee')) {
            // Employee sees only tasks assigned to them
            $query->where('assigned_to', $user->id);
        }

        // Apply filters if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->latest()->paginate(10);
        
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show form to create new task
     */
    public function create()
    {
        $this->authorize('create', Task::class);
        
        $users = User::all();
        return view('tasks.create', compact('users'));
    }

    /**
     * Store a new task
     */
    public function store(Request $request)
    {
        $this->authorize('create', Task::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'required|date',
            'assigned_to' => 'required|exists:users,id',
        ]);

        $validated['created_by'] = Auth::id();

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display a specific task
     */
    public function show(Task $task)
    {
        $this->authorize('view', $task);
        
        return view('tasks.show', compact('task'));
    }

    /**
     * Show form to edit task
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        
        $users = User::all();
        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update a task
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'required|date',
            'assigned_to' => 'required|exists:users,id',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Delete a task
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    /**
     * Update only the status of a task (for employees)
     */
    public function updateStatus(Request $request, Task $task)
    {
        $this->authorize('changeStatus', $task);

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $task->update([
            'status' => $request->status
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task status updated successfully.');
    }
}