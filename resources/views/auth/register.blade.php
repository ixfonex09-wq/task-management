@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="flex min-h-screen items-center justify-center">
    <div class="card w-96 bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title text-2xl font-bold text-center mb-6">Register</h2>
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Name -->
                <div class="form-control w-full mb-4">
                    <label class="label" for="name">
                        <span class="label-text">Name</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           placeholder="Enter your name"
                           value="{{ old('name') }}"
                           class="input input-bordered w-full @error('name') input-error @enderror" 
                           required 
                           autofocus />
                    @error('name')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                <!-- Email -->
                <div class="form-control w-full mb-4">
                    <label class="label" for="email">
                        <span class="label-text">Email</span>
                    </label>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           placeholder="Enter your email"
                           value="{{ old('email') }}"
                           class="input input-bordered w-full @error('email') input-error @enderror" 
                           required />
                    @error('email')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-control w-full mb-4">
                    <label class="label" for="password">
                        <span class="label-text">Password</span>
                    </label>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           placeholder="Enter your password"
                           class="input input-bordered w-full @error('password') input-error @enderror" 
                           required />
                    @error('password')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-control w-full mb-6">
                    <label class="label" for="password_confirmation">
                        <span class="label-text">Confirm Password</span>
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation" 
                           placeholder="Confirm your password"
                           class="input input-bordered w-full" 
                           required />
                </div>

                <!-- Submit Button -->
                <div class="form-control mt-6">
                    <button type="submit" class="btn btn-primary w-full">
                        Register
                    </button>
                </div>
            </form>

            <div class="divider">or simply</div>

            <p class="text-center text-sm">
                already have an account? click on Login. 
                <a href="{{ route('login') }}" class="link link-primary">
                    Login
                </a>
            </p>
        </div>
    </div>
</div>
@endsection