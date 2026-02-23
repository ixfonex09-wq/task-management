@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto p-4">
    <div class="navbar bg-base-100 rounded-box shadow-lg mb-6">
        <div class="flex-1">
            <a class="btn btn-ghost text-xl">Task Management System</a>
        </div>
        <div class="flex-none gap-2">
            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar placeholder">
                    <div class="bg-neutral text-neutral-content rounded-full w-10">
                        <span>{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                </div>
                <ul tabindex="0" class="mt-3 z-[1] p-2 shadow menu menu-sm dropdown-content bg-base-100 rounded-box w-52">
                    <li class="menu-title">
                        <span>{{ Auth::user()->name }}</span>
                    </li>
                    <li><a href="{{ route('tasks.index') }}">My Tasks</a></li>
                    <li><a>Profile</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="hero bg-base-100 rounded-box p-8 text-center">
        <div class="hero-content">
            <div>
                <h1 class="text-3xl font-bold">Welcome, {{ Auth::user()->name }}!</h1>
                <p class="py-4">You are logged in successfully.</p>
                
                <!-- Display User Role -->
                <div class="badge badge-lg badge-primary mb-4">
                    Role: {{ Auth::user()->roles->pluck('name')->first() }}
                </div>
                
                <!-- Role-specific message -->
                @role('admin')
                    <p class="text-sm opacity-75 mb-4">As an Admin, you can manage all tasks and users.</p>
                @endrole
                
                @role('manager')
                    <p class="text-sm opacity-75 mb-4">As a Manager, you can create, edit, and assign tasks.</p>
                @endrole
                
                @role('employee')
                    <p class="text-sm opacity-75 mb-4">As an Employee, you can view and update your assigned tasks.</p>
                @endrole
                
                <!-- Link to Tasks -->
                <a href="{{ route('tasks.index') }}" class="btn btn-primary mt-4">
                    Go to Tasks
                </a>
            </div>
        </div>
    </div>
</div>
@endsection