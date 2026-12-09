@extends('layouts.app')
@section('title', 'News Blog - Latest News & Updates')
@section('body-class', 'travel-home')
@section('content')
@php($featured = $posts->take(4))
@php($spotlight = $posts->skip(4)->take(2))
@php($regular = $posts->skip(6))

<div class="wander-shell">
    {{-- 1. ROUNDED HERO BANNER --}}
    <section class="wander-hero">
        <div class="wander-hero-media">
            <img src="{{ asset('images/original-background.jpg') }}" alt="News Blog editorial backdrop">
            <div class="wander-hero-overlay"></div>
        </div>
        <div class="wander-hero-content">
            <h1 class="wander-hero-title">NEWS<span>.BLOG</span></h1>
            <p class="wander-hero-subtitle">
                Discover breaking stories, in-depth analysis, and curated perspectives from around the world in one modern newsroom.
            </p>
            <div class="wander-hero-actions">
                <a href="#latest-news" class="wander-btn-white">Explore Stories</a>
                <a href="{{ route('posts.index') }}" class="wander-btn-outline">Browse Archive</a>
            </div>
        </div>
    </section>

    {{-- 2. WHY CHOOSE + 3 SLATE-BLUE FEATURE CARDS + STATS --}}
    <section class="wander-intro-section">
        <div class="wander-intro-left">
            <h2>Why Thousands of Readers Choose News Blog for Daily Insights</h2>
            <p>
                From breaking world headlines to technology, health, and culture deep-dives, we make staying informed faster, clearer, and more engaging every day.
            </p>
            <div class="wander-intro-socials">
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            </div>

            <div class="wander-stats-row">
                <div class="wander-stat-item">
                    <span class="wander-stat-icon"><i class="far fa-face-smile"></i></span>
                    <strong>12k+</strong>
                    <small>Active Daily<br>Readers</small>
                </div>
                <div class="wander-stat-item">
                    <span class="wander-stat-icon"><i class="fas fa-award"></i></span>
                    <strong>10yrs</strong>
                    <small>Trusted Editorial<br>Experience</small>
                </div>
                <div class="wander-stat-item">
                    <span class="wander-stat-icon"><i class="fas fa-layer-group"></i></span>
                    <strong>{{ $categories->count() ?: 8 }}+</strong>
                    <small>Curated News<br>Categories</small>
                </div>
            </div>
        </div>

        <div class="wander-intro-cards">
            <article class="wander-feature-card">
                <div class="wander-feature-icon"><i class="far fa-newspaper"></i></div>
                <div>
                    <h3>Independent Reporting</h3>
                    <p>Our editorial team crafts verified stories with context and clarity you won't find in noisy feeds.</p>
                </div>
            </article>
            <article class="wander-feature-card">
                <div class="wander-feature-icon"><i class="far fa-calendar-check"></i></div>
                <div>
                    <h3>All-in-One Newsroom</h3>
                    <p>Read breaking updates, explore categories, and join reader discussions in one fast platform.</p>
                </div>
            </article>
            <article class="wander-feature-card">
                <div class="wander-feature-icon"><i class="fas fa-headset"></i></div>
                <div>
                    <h3>24/7 Live Updates</h3>
                    <p>Stay ahead anytime, anywhere with real-time coverage across technology, business, health, and travel.</p>
                </div>
            </article>
        </div>
    </section>

    {{-- 3. TOP STORIES (4 PORTRAIT CARDS IN SOFT ROUNDED PANEL) --}}
    <section class="wander-panel-section" id="featured-stories">
        <div class="wander-panel-header">
            <h2>Top Stories</h2>
            <p>From breaking headlines to weekend deep-dives, discover what our readers are following right now.</p>
        </div>

        <div class="wander-portrait-grid" id="topStoriesTrack">
            @forelse($featured as $post)
                <article class="wander-portrait-card">
                    <a href="{{ route('posts.show', $post->_id) }}" class="wander-portrait-link">
                        <img src="{{ App\Support\PostImage::url($post->image) }}" alt="{{ $post->title }}">
                        <div class="wander-portrait-shade"></div>
                        <span class="wander-price-pill">{{ $post->category?->category_name ?? 'News' }}</span>
                        <div class="wander-portrait-body">
                            <h3>{{ Str::limit($post->title, 48) }}</h3>
                            <p class="wander-portrait-meta">
                                {{ $post->author?->name ?? 'News Blog' }} · <i class="far fa-eye"></i> {{ number_format($post->views ?? 0) }}
                            </p>
                            <span class="wander-portrait-loc">
                                <i class="far fa-clock"></i> {{ $post->published_at?->diffForHumans() ?? 'Recently' }}
                            </span>
                        </div>
                    </a>
                </article>
            @empty
                <div class="wander-empty-box">No featured stories available yet.</div>
            @endforelse
        </div>

        <div class="wander-panel-footer">
            <a href="{{ route('posts.index') }}" class="wander-dark-pill">View more</a>
            <div class="wander-circle-arrows">
                <button type="button" aria-label="Scroll left" onclick="document.getElementById('topStoriesTrack').scrollBy({left:-300,behavior:'smooth'})"><i class="fas fa-chevron-left"></i></button>
                <button type="button" aria-label="Scroll right" onclick="document.getElementById('topStoriesTrack').scrollBy({left:300,behavior:'smooth'})"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    {{-- 4. SPOTLIGHT / CURATED SECTIONS (LEFT SLATE CARD + RIGHT PHOTO CARDS) --}}
    <section class="wander-packages-section" id="latest-news">
        <div class="wander-slate-lead">
            <div>
                <h2>Latest Stories</h2>
                <p>Timely reporting, thoughtful analysis, and curated reads across every topic.</p>
            </div>
            <a href="{{ route('posts.index') }}" class="wander-dark-pill">Browse all stories</a>
        </div>

        @foreach($spotlight as $post)
            <article class="wander-spotlight-card">
                <a href="{{ route('posts.show', $post->_id) }}">
                    <img src="{{ App\Support\PostImage::url($post->image) }}" alt="{{ $post->title }}">
                    <div class="wander-portrait-shade"></div>
                    <span class="wander-round-badge"><i class="fas fa-bolt"></i></span>
                    <div class="wander-spotlight-body">
                        <h3>{{ Str::limit($post->title, 52) }}</h3>
                        <p>{{ Str::limit(App\Support\ArticleText::clean($post->content), 115) }}</p>
                    </div>
                </a>
            </article>
        @endforeach
    </section>

    {{-- 5. MORE STORIES + SIDEBAR (POPULAR, CATEGORIES, NEWSLETTER, TAGS) --}}
    <section class="wander-editorial-grid">
        <div class="wander-articles-col">
            <div class="wander-subhead">
                <h3>More From The Newsroom</h3>
                @if(request('q') || request('category'))
                    <a href="{{ route('home') }}" class="wander-clear-link">Clear filter</a>
                @endif
            </div>

            <div class="wander-cards-grid">
                @forelse($regular as $post)
                    <article class="wander-news-card">
                        <a href="{{ route('posts.show', $post->_id) }}" class="wander-news-img">
                            <img src="{{ App\Support\PostImage::url($post->image) }}" alt="{{ $post->title }}">
                            <span>{{ $post->category?->category_name ?? 'News' }}</span>
                        </a>
                        <div class="wander-news-body">
                            <div class="wander-news-meta">
                                <span><i class="far fa-user"></i> {{ $post->author?->name ?? 'News Blog' }}</span>
                                <span><i class="far fa-calendar"></i> {{ $post->published_at?->diffForHumans() }}</span>
                            </div>
                            <h4><a href="{{ route('posts.show', $post->_id) }}">{{ $post->title }}</a></h4>
                            <p>{{ Str::limit(App\Support\ArticleText::clean($post->content), 105) }}</p>
                            <div class="wander-news-foot">
                                <a href="{{ route('posts.show', $post->_id) }}">Read More <i class="fas fa-arrow-right"></i></a>
                                <span><i class="far fa-eye"></i> {{ $post->views ?? 0 }}</span>
                            </div>
                        </div>
                    </article>
                @empty
                    @if($posts->count() <= 6)
                        @foreach($posts->take(4) as $post)
                            <article class="wander-news-card">
                                <a href="{{ route('posts.show', $post->_id) }}" class="wander-news-img">
                                    <img src="{{ App\Support\PostImage::url($post->image) }}" alt="{{ $post->title }}">
                                    <span>{{ $post->category?->category_name ?? 'News' }}</span>
                                </a>
                                <div class="wander-news-body">
                                    <div class="wander-news-meta">
                                        <span><i class="far fa-user"></i> {{ $post->author?->name ?? 'News Blog' }}</span>
                                        <span><i class="far fa-calendar"></i> {{ $post->published_at?->diffForHumans() }}</span>
                                    </div>
                                    <h4><a href="{{ route('posts.show', $post->_id) }}">{{ $post->title }}</a></h4>
                                    <p>{{ Str::limit(App\Support\ArticleText::clean($post->content), 105) }}</p>
                                    <div class="wander-news-foot">
                                        <a href="{{ route('posts.show', $post->_id) }}">Read More <i class="fas fa-arrow-right"></i></a>
                                        <span><i class="far fa-eye"></i> {{ $post->views ?? 0 }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    @endif
                @endforelse
            </div>

            @if(method_exists($posts, 'links'))
                <div class="wander-pagination">{{ $posts->links() }}</div>
            @endif
        </div>

        <aside class="wander-sidebar">
            <section class="wander-widget">
                <h3><i class="fas fa-fire"></i> Popular News</h3>
                @foreach($popular as $post)
                    <a class="wander-pop-row" href="{{ route('posts.show', $post->_id) }}">
                        <span class="wander-pop-rank">{{ $loop->iteration }}</span>
                        <div>
                            <strong>{{ Str::limit($post->title, 58) }}</strong>
                            <small>{{ $post->category?->category_name ?? 'News' }} · {{ $post->published_at?->diffForHumans() }}</small>
                        </div>
                    </a>
                @endforeach
            </section>

            <section class="wander-widget">
                <h3><i class="fas fa-folder-open"></i> Categories</h3>
                <div class="wander-cat-list">
                    @foreach($categories as $category)
                        <a class="wander-cat-pill {{ request('category') == (string) $category->_id ? 'active' : '' }}" href="{{ route('home', ['category' => $category->_id]) }}">
                            <span>{{ $category->category_name }}</span>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="wander-widget wander-newsletter">
                <h3><i class="fas fa-envelope"></i> Daily Newsletter</h3>
                <p>Get our top curated stories delivered directly to your inbox every morning.</p>
                <form method="post" action="{{ route('subscribe') }}">
                    @csrf
                    <input type="email" name="email" placeholder="Your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </section>

            <section class="wander-widget">
                <h3><i class="fas fa-tags"></i> Trending Tags</h3>
                <div class="wander-tags">
                    @foreach(['Breaking News', 'Technology', 'Politics', 'Sports', 'Entertainment', 'Health', 'Business', 'World News'] as $tag)
                        <a href="{{ route('home', ['q' => $tag]) }}">{{ $tag }}</a>
                    @endforeach
                </div>
            </section>
        </aside>
    </section>

    {{-- 6. READING MADE AS EASY AS 1-2-3 --}}
    <section class="wander-steps-section">
        <h2>Staying informed made as easy as 1-2-3.</h2>
        <div class="wander-steps-grid">
            <div class="wander-step-item">
                <span class="wander-step-icon"><i class="far fa-compass"></i></span>
                <div>
                    <strong>Pick Your Category</strong>
                    <p>Browse technology, world news, health, business, and more.</p>
                </div>
            </div>
            <div class="wander-step-item">
                <span class="wander-step-icon"><i class="far fa-newspaper"></i></span>
                <div>
                    <strong>Read Verified Stories</strong>
                    <p>Clear, distraction-free articles written by our newsroom.</p>
                </div>
            </div>
            <div class="wander-step-item">
                <span class="wander-step-icon"><i class="far fa-comments"></i></span>
                <div>
                    <strong>Join & Subscribe</strong>
                    <p>Comment on stories and get daily briefings in your inbox.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
