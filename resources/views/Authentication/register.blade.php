@extends('layouts.store')

@section('title', 'Register | GameStore')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="card p-8">
            <h2 class="text-2xl font-semibold text-white">Create account</h2>
            <p class="text-sm text-slate-400">Join GameStore in minutes.</p>

            <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="text-xs text-slate-400">Full name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="input mt-2 @error('name') border-rose-500/60 @enderror">
                    @error('name')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-xs text-slate-400">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input mt-2 @error('email') border-rose-500/60 @enderror" placeholder="name@example.com">
                    @error('email')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-xs text-slate-400">Password</label>
                    <input type="password" name="password" class="input mt-2 @error('password') border-rose-500/60 @enderror" placeholder="Minimum 8 characters">
                    @error('password')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-xs text-slate-400">Confirm password</label>
                    <input type="password" name="password_confirmation" class="input mt-2" placeholder="Repeat password">
                </div>
                <div>
                    <p class="text-xs text-slate-400">Gender</p>
                    <div class="mt-2 flex gap-4 text-sm text-slate-300">
                        <label class="flex items-center gap-2">
                            <input type="radio" name="gender" value="Male" class="h-4 w-4" @if(old('gender') === 'Male') checked @endif>
                            Male
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="radio" name="gender" value="Female" class="h-4 w-4" @if(old('gender') === 'Female') checked @endif>
                            Female
                        </label>
                    </div>
                    @error('gender')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-xs text-slate-400">Date of birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="input mt-2 @error('date_of_birth') border-rose-500/60 @enderror">
                    @error('date_of_birth')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <button class="btn btn-primary w-full" type="submit">Create account</button>
            </form>

            <div class="mt-6 text-center text-xs text-slate-400">
                Already have an account?
                <a href="{{ route('login_page') }}" class="text-brand-400 hover:text-brand-300">Login here</a>
            </div>
        </div>
    </div>
@endsection
