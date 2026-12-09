<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#182538">
    <title>@yield('title', 'News Blog')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pro.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}">
    <link rel="stylesheet" href="{{ asset('css/travel-home.css') }}">
    @stack('page-styles')
</head>
<body class="wander-theme @yield('body-class')">
<header class="wander-nav-wrap">
    <nav class="wander-nav" aria-label="Primary navigation">
        <div class="wander-nav-left">
            <a class="wander-brand" href="{{ route('home') }}" aria-label="News Blog home">
                <span class="wander-brand-mark">NEWS</span>
                <span class="wander-brand-sub">BLOG</span>
            </a>

            <button class="wander-mobile-toggle" type="button" aria-label="Toggle navigation" onclick="document.querySelector('.wander-nav-links').classList.toggle('open')">
                <i class="fas fa-bars"></i>
            </button>

            <ul class="wander-nav-links">
                <li><a class="wander-link {{ request()->routeIs('home') && !request('category') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li><a class="wander-link {{ request()->routeIs('posts.index') ? 'active' : '' }}" href="{{ route('posts.index') }}">Stories</a></li>
                <li class="wander-dropdown-parent">
                    <a class="wander-link {{ request()->filled('category') ? 'active' : '' }}" href="{{ route('posts.index') }}">
                        Categories <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="wander-dropdown">
                        @foreach(($categories ?? collect())->take(8) as $cat)
                            <li><a href="{{ route('home', ['category' => (string) $cat->_id]) }}">{{ $cat->category_name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a class="wander-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                <li><a class="wander-link {{ request()->routeIs('contact*') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>

        <div class="wander-nav-right">
            <form class="wander-search" action="{{ route('home') }}" role="search">
                <input name="q" aria-label="Search stories" placeholder="Search for a topic, story, or tag..." value="{{ request('q') }}">
                <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
            </form>

            @auth
                <a class="wander-cta-btn" href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a class="wander-cta-btn" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </nav>
</header>

@if(session('success'))
    <div class="wander-flash"><i class="fas fa-circle-check"></i><span>{{ session('success') }}</span></div>
@endif
@if($errors->any())
    <div class="wander-flash error"><i class="fas fa-circle-exclamation"></i><span>{{ $errors->first() }}</span></div>
@endif

<main class="wander-main">@yield('content')</main>

<footer class="wander-footer">
    <div class="wander-footer-grid">
        <section class="wander-footer-brand">
            <div class="wander-brand">
                <span class="wander-brand-mark">NEWS</span>
                <span class="wander-brand-sub">BLOG</span>
            </div>
            <p>Your trusted source for timely reporting, in-depth perspectives, and stories that matter every day.</p>
            <div class="wander-socials">
                @foreach(['instagram', 'twitter', 'facebook-f', 'linkedin-in'] as $icon)
                    <a href="#" aria-label="{{ $icon }}"><i class="fab fa-{{ $icon }}"></i></a>
                @endforeach
            </div>
        </section>
        <section>
            <h3>Quick Links</h3>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('posts.index') }}">All Stories</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </section>
        <section>
            <h3>Top Categories</h3>
            <ul>
                @foreach(($categories ?? collect())->take(6) as $cat)
                    <li><a href="{{ route('home', ['category' => (string) $cat->_id]) }}">{{ $cat->category_name }}</a></li>
                @endforeach
            </ul>
        </section>
        <section>
            <h3>Newsroom</h3>
            <ul>
                <li>2/83, Kirimetiyawe, Ambanpola, Sri Lanka</li>
                <li>+94 74 315 3951</li>
                <li>newsblog@gmail.com</li>
            </ul>
        </section>
    </div>
    <div class="wander-footer-bottom">
        <span>© {{ date('Y') }} News Blog. All rights reserved.</span>
        <span>Independent stories. Clear perspectives.</span>
    </div>
</footer>

<button class="back-top" type="button" aria-label="Back to top" onclick="scrollTo({top:0, behavior:'smooth'})"><i class="fas fa-arrow-up"></i></button>
@stack('scripts')
</body>
</html>
