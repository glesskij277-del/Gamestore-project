@extends('layouts.store')

@section('title', 'Genre Detail | GameStore')

@section('content')
    <div class="mb-6">
        <a href="{{ route('manage_genre') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card p-8">
        <h2 class="text-2xl font-semibold text-white">Update Genre</h2>
        <form action="{{ route('manage_genre_update_name', ['id' => $genre->id]) }}" method="POST" class="mt-6 space-y-4">
            @method('patch')
            @csrf

            <div>
                <label class="text-xs text-slate-400">Genre Name</label>
                <input type="text" name="genre_name" value="{{ old('genre_name', $genre->genre_name) }}" class="input mt-2 @error('genre_name') border-rose-500/60 @enderror">
                @error('genre_name')
                    <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-full">Update Genre</button>
        </form>
    </div>
@endsection
