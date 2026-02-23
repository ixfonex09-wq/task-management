@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex min-h-screen items-center justify-center">
    <div class="card w-96 bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title text-2xl font-bold text-center mb-6">Login</h2>
            
            <!-- Error message for invalid credentials -->
            @if ($errors->any())
                <div class="alert alert-error mb-4">
                    <span>{{ $errors->first('email') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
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
                           required 
                           autofocus />
                </div>

                <!-- Password -->
                <div class="form-control w-full mb-6">
                    <label class="label" for="password">
                        <span class="label-text">Password</span>
                    </label>
                    <input type="password" 
                           name="password" 
                           id="password" 
                           placeholder="Enter your password"
                           class="input input-bordered w-full" 
                           required />
                </div>

                <!-- Submit Button -->
                <div class="form-control mt-6">
                    <button type="submit" class="btn btn-primary w-full">
                        Login
                    </button>
                </div>
            </form>

            <div class="divider">OR</div>

            <p class="text-center text-sm">
                Don't have an account? 
                <a href="{{ route('register') }}" class="link link-primary">
                    Register here
                </a>
            </p>
        </div>
    </div>
</div>
@endsection