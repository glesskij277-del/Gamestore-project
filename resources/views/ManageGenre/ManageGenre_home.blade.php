@extends('layouts.store')

@section('title', 'Manage Genres | GameStore')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-white">Manage Genres</h2>
            <p class="text-sm text-slate-400">Update catalog categories.</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($genres as $genre)
            <a href="{{ route('manage_genre_detail', ['id' => $genre->id]) }}" class="card p-6 transition hover:border-brand-500/60">
                <p class="text-xs text-slate-400">Genre</p>
                <p class="mt-2 text-lg font-semibold text-white">{{ $genre->genre_name }}</p>
            </a>
        @empty
            <div class="card p-6 text-slate-300">No genres found.</div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $genres->links() }}
    </div>
@endsection
