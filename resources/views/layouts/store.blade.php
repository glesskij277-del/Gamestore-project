<!doctype html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GameStore')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full">
    <div class="min-h-screen bg-gradient-to-b from-slate-950 via-slate-950 to-slate-900">
        <header class="border-b border-slate-800/80 bg-slate-950/80 backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-4">
                <div class="flex items-center gap-3">
                    <a href="{{ route('home_guest') }}" class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-500 text-slate-950 font-bold">GS</div>
                        <div>
                            <p class="text-sm font-semibold text-slate-100">GameStore</p>
                            <p class="text-xs text-slate-400">Digital marketplace</p>
                        </div>
                    </a>
                </div>

                <nav class="hidden items-center gap-4 text-sm md:flex">
                    <a href="{{ route('home_guest') }}" class="text-slate-300 hover:text-white">Catalog</a>
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('manage_game') }}" class="text-slate-300 hover:text-white">Manage Games</a>
                            <a href="{{ route('manage_genre') }}" class="text-slate-300 hover:text-white">Manage Genres</a>
                        @else
                            <a href="{{ route('cart_view') }}" class="text-slate-300 hover:text-white">Cart</a>
                            <a href="{{ route('history_index') }}" class="text-slate-300 hover:text-white">History</a>
                        @endif
                    @endauth
                </nav>

                <div class="flex items-center gap-3">
                    @auth
                        <div class="hidden text-right text-xs text-slate-400 md:block">
                            <div class="text-slate-200">{{ Auth::user()->name }}</div>
                            <div>{{ Auth::user()->role }}</div>
                        </div>
                        <div class="group relative">
                            <button class="rounded-full border border-slate-700 px-4 py-2 text-xs text-slate-200">Account</button>
                            <div class="absolute right-0 mt-2 hidden w-48 flex-col gap-1 rounded-2xl border border-slate-800 bg-slate-950/95 p-2 text-xs text-slate-300 shadow-soft group-hover:flex">
                                <a class="rounded-xl px-3 py-2 hover:bg-slate-900" href="{{ Auth::user()->role === 'admin' ? route('profile_admin', ['id' => Auth::user()->id]) : route('profile_customer', ['id' => Auth::user()->id]) }}">Profile</a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="w-full rounded-xl px-3 py-2 text-left hover:bg-slate-900" type="submit">Sign out</button>
                                </form>
                            </div>
                        </div>
                    @endauth
                    @guest
                        <a href="{{ route('login_page') }}" class="btn btn-secondary">Login</a>
                        <a href="{{ route('register_page') }}" class="btn btn-primary">Register</a>
                    @endguest
                </div>
            </div>

            @hasSection('search')
                <div class="mx-auto w-full max-w-6xl px-4 pb-6">
                    @yield('search')
                </div>
            @endif

            <div class="mx-auto w-full max-w-6xl px-4 pb-4 md:hidden">
                <div class="flex flex-wrap gap-2 text-xs">
                    <a href="{{ route('home_guest') }}" class="rounded-full border border-slate-800 px-3 py-1 text-slate-300">Catalog</a>
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('manage_game') }}" class="rounded-full border border-slate-800 px-3 py-1 text-slate-300">Manage Games</a>
                            <a href="{{ route('manage_genre') }}" class="rounded-full border border-slate-800 px-3 py-1 text-slate-300">Manage Genres</a>
                        @else
                            <a href="{{ route('cart_view') }}" class="rounded-full border border-slate-800 px-3 py-1 text-slate-300">Cart</a>
                            <a href="{{ route('history_index') }}" class="rounded-full border border-slate-800 px-3 py-1 text-slate-300">History</a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl px-4 py-8">
            @if ($message = Session::get('success'))
                <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ $message }}
                </div>
            @endif
            @if ($message = Session::get('success2'))
                <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ $message }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-slate-800/80 bg-slate-950/80">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 px-4 py-8 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-100">GameStore</p>
                    <p class="text-xs text-slate-500">© 2026 GameStore. All rights reserved.</p>
                </div>
                <div class="flex flex-wrap gap-4 text-xs text-slate-400">
                    @foreach($footerPages ?? [] as $footerPage)
                        <a class="hover:text-white" href="{{ route('footer_page', ['slug' => $footerPage->slug]) }}">{{ $footerPage->title }}</a>
                    @endforeach
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
