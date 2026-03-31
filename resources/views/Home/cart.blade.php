@extends('layouts.store')

@section('title', 'Cart | GameStore')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-white">Your Cart</h2>
            <p class="text-sm text-slate-400">Review items before checkout.</p>
        </div>
        <a href="{{ route('home_customer') }}" class="btn btn-secondary">Continue shopping</a>
    </div>

    @if (count($carts) < 1)
        <div class="card mt-8 p-8 text-center text-slate-300">Your cart is empty.</div>
    @else
        <div class="mt-8 space-y-4">
            @foreach ($carts as $c)
                <div class="card flex flex-col gap-6 p-6 md:flex-row md:items-center">
                    <img src="{{ asset($c->game->game_image) }}" alt="{{ $c->game->game_name }}" class="h-24 w-24 rounded-2xl object-cover" onerror="this.onerror=null;this.src='{{ asset('images/game-placeholder.svg') }}';">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-white">{{ $c->game->game_name }}</h3>
                        <p class="text-sm text-slate-400">Qty: {{ $c->qty }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-400">Subtotal</p>
                        <p class="text-lg font-semibold text-brand-400">IDR {{ number_format($c->qty * $c->game->game_price) }}</p>
                    </div>
                    <form action="{{ route('delete_game_in_cart', ['id' => $c->id]) }}" method="POST">
                        @method('delete')
                        @csrf
                        <button type="submit" class="btn btn-secondary">Remove</button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-col items-center justify-between gap-4 rounded-3xl border border-slate-800 bg-slate-900/60 p-6 md:flex-row">
            <div>
                <p class="text-sm text-slate-400">Total</p>
                <p class="text-2xl font-semibold text-white">IDR {{ number_format($totalPrice) }}</p>
            </div>
            <form action="{{ route('purchase') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">Complete purchase</button>
            </form>
        </div>
    @endif
@endsection
