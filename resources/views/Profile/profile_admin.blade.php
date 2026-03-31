@extends('layouts.store')

@section('title', 'Admin Profile | GameStore')

@section('content')
    <div class="mx-auto max-w-lg">
        <div class="card p-8">
            <h2 class="text-2xl font-semibold text-white">My Profile</h2>
            <p class="text-sm text-slate-400">Update your account information.</p>

            <form action="{{ route('profile_update', ['id' => $profile->id]) }}" method="POST" class="mt-6 space-y-4">
                @method('patch')
                @csrf

                <div>
                    <label class="text-xs text-slate-400">Name</label>
                    <input type="text" name="name" value="{{ old('name', $profile->name) }}" class="input mt-2 @error('name') border-rose-500/60 @enderror">
                    @error('name')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-xs text-slate-400">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="input mt-2 @error('email') border-rose-500/60 @enderror">
                    @error('email')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-xs text-slate-400">Gender</label>
                        <input type="text" value="{{ $profile->gender }}" class="input mt-2" readonly>
                    </div>
                    <div>
                        <label class="text-xs text-slate-400">Date of birth</label>
                        <input type="text" value="{{ $profile->date_of_birth }}" class="input mt-2" readonly>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full">Save profile</button>
            </form>
        </div>
    </div>
@endsection
