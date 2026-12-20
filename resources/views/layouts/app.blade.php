<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>

<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand__logo">&#128218;</span> Library System
            </a>

            <nav class="site-nav" aria-label="Main">
                @auth
                    <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
                @endauth
                <a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')])>Books</a>
                @auth
                    <a href="{{ route('borrowings.index') }}" @class(['active' => request()->routeIs('borrowings.*')])>
                        {{ auth()->user()->isAdmin() ? 'All Loans' : 'My Loans' }}
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('categories.index') }}" @class(['active' => request()->routeIs('categories.*')])>Categories</a>
                    @endif
                @endauth
            </nav>

            <div class="site-user">
                @auth
                    <span class="site-user__name">
                        {{ auth()->user()->name }}
                        <small class="role-tag">{{ auth()->user()->role }}</small>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="outline secondary btn-sm">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" role="button" class="outline btn-sm">Sign in</a>
                    <a href="{{ route('register') }}" role="button" class="btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container page">
        @if (session('success'))
            <article role="alert" class="flash flash--success">{{ session('success') }}</article>
        @endif
        @if (session('error'))
            <article role="alert" class="flash flash--error">{{ session('error') }}</article>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer container">
        <small>Library System &middot; 3A IT 373</small>
    </footer>
</body>

</html>
