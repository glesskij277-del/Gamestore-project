@extends('layouts.store')

@section('title', 'Login | GameStore')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="card p-8">
            <h2 class="text-2xl font-semibold text-white">Welcome back</h2>
            <p class="text-sm text-slate-400">Log in to continue.</p>

            <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-xs text-slate-400">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input mt-2 @error('email') border-rose-500/60 @enderror" placeholder="name@example.com">
                    @error('email')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-xs text-slate-400">Password</label>
                    <input type="password" name="password" class="input mt-2 @error('password') border-rose-500/60 @enderror" placeholder="••••••••">
                    @error('password')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-400">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-700 bg-slate-900">
                    Remember me
                </label>
                <button class="btn btn-primary w-full" type="submit">Log in</button>
            </form>

            <div class="mt-6 text-center text-xs text-slate-400">
                Need an account?
                <a href="{{ route('register_page') }}" class="text-brand-400 hover:text-brand-300">Register here</a>
            </div>
        </div>
    </div>
@endsection
