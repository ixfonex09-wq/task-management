<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine if user can create tasks
     */
    public function create(User $user)
    {
        // Admin and Manager can create tasks
        return $user->hasAnyRole(['admin', 'manager']);
    }

    /**
     * Determine if user can view a task
     */
    public function view(User $user, Task $task)
    {
        // Admin can view all tasks
        if ($user->hasRole('admin')) {
            return true;
        }

        // Manager can view tasks they created or all tasks? Let's say all
        if ($user->hasRole('manager')) {
            return true;
        }

        // Employee can only view tasks assigned to them
        if ($user->hasRole('employee')) {
            return $task->assigned_to === $user->id;
        }

        return false;
    }

    /**
     * Determine if user can update a task
     */
    public function update(User $user, Task $task)
    {
        // Admin can update any task
        if ($user->hasRole('admin')) {
            return true;
        }

        // Manager can update any task
        if ($user->hasRole('manager')) {
            return true;
        }

        // Employee cannot update tasks (only change status via separate action)
        return false;
    }

    /**
     * Determine if user can delete a task
     */
    public function delete(User $user, Task $task)
    {
        // Only Admin can delete tasks
        return $user->hasRole('admin');
    }

    /**
     * Determine if user can change task status
     * (Special method for employees to update only status)
     */
    public function changeStatus(User $user, Task $task)
    {
        // Admin and Manager can always change status
        if ($user->hasAnyRole(['admin', 'manager'])) {
            return true;
        }

        // Employee can only change status of tasks assigned to them
        return $user->hasRole('employee') && $task->assigned_to === $user->id;
    }
}