<!DOCTYPE html>
<html lang="en">
<head>
    @include('links')
    <title>ThePrayagraj — Best Local Business Directory in Prayagraj</title>
</head>
<body>

<!-- TOP STRIP -->
<div class="top-strip">
  <div class="inner">
    <span>🇮🇳 Prayagraj's #1 Local Business Discovery Platform</span>
    <div>
      <a href="{{ url('contact') }}">Advertise with us</a>
      <a href="{{ url('add-listing') }}">For Business Owners</a>
      <a href="{{ url('contact') }}">Help</a>
    </div>
  </div>
</div>

<!-- HEADER -->
<header class="findlocal-header">
  <div class="header-inner">
    <div class="logo">The<span>Prayagraj</span></div>
    <div class="header-search">
      <div class="hs-loc">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 1C5.24 1 3 3.24 3 6c0 3.75 5 9 5 9s5-5.25 5-9c0-2.76-2.24-5-5-5Zm0 6.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z" fill="currentColor"/></svg>
        Prayagraj
      </div>
      <form action="{{ url('search') }}" method="GET" style="display: flex; flex: 1; height: 100%;">
        <input class="hs-input" name="search" placeholder="Search businesses, services, products…" value="{{ request('search') }}" />
        <button class="hs-btn" type="submit">Search</button>
      </form>
    </div>
    <div class="header-actions">
      @auth
        <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('user.dashboard.index') }}" class="btn-ghost">Dashboard</a>
      @else
        <a href="{{url('login')}}" class="btn-ghost">Login</a>
      @endauth
      <a href="{{url('add-listing')}}" class="btn-red">+ List Business</a>
    </div>
  </div>
</header>

<!-- NAV TABS -->
<div class="nav-tabs">
  <div class="nav-tabs-inner">
    <div class="nav-tab active">Home</div>
    @foreach($categories->take(12) as $cat)
        <a href="{{ url('service-category/'.$cat->slug) }}" class="nav-tab">{{ $cat->name }}</a>
    @endforeach
    <div class="nav-tab">More ▾</div>
  </div>
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-tag">🔍 {{ $totalListings }}+ verified listings in Prayagraj</div>
  <h1>Find the <em>Best Local</em><br>Businesses Near You</h1>
  <p>From restaurants to repair shops — discover, compare, and connect with trusted local services instantly.</p>

  <div class="hero-search">
    <form action="{{ url('search') }}" method="GET" class="d-flex w-100 gap-0">
        <div class="hs-field" style="flex:1.5; border-radius: 9px 0 0 9px; border-right:none;">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="6.5" cy="6.5" r="4.5" stroke="currentColor" stroke-width="1.8"/><path d="M10 10L14 14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
          <input name="search" id="hero-query" placeholder="What are you looking for? (e.g. Pizza, Doctor, AC Repair)" style="border:none;" />
        </div>
        <div class="hs-field" style="flex:0.8; border-radius: 0; border-right:none;">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 1C5.24 1 3 3.24 3 6c0 3.75 5 9 5 9s5-5.25 5-9c0-2.76-2.24-5-5-5Zm0 6.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z" fill="currentColor"/></svg>
          <select name="location" class="hs-select" style="width:100%; border:none; background:transparent; outline:none; font-size:14px; font-weight:600; color:var(--ink); cursor:pointer;">
            <option value="">All Areas</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}">{{ $loc->name }}</option>
            @endforeach
          </select>
        </div>
        <button class="hero-search-btn" type="submit" style="border-radius: 0 9px 9px 0; margin-left:-1px;">
          Search
        </button>
    </form>
  </div>

  <div class="hero-quick">
    <span class="hq-tag" onclick="setQuery('Pizza')">🍕 Pizza</span>
    <span class="hq-tag" onclick="setQuery('Hospitals')">🏥 Hospitals</span>
    <span class="hq-tag" onclick="setQuery('Plumber')">🔧 Plumber</span>
    <span class="hq-tag" onclick="setQuery('Salons')">💇 Salons</span>
    <span class="hq-tag" onclick="setQuery('Hotel')">🏨 Hotels</span>
    <span class="hq-tag" onclick="setQuery('Dentist')">👨‍⚕️ Dentist</span>
  </div>

  <div class="hero-stats">
    <div class="stat"><div class="stat-num">{{ $totalListings }}+</div><div class="stat-label">Listings</div></div>
    <div class="stat"><div class="stat-num">50K+</div><div class="stat-label">Monthly Users</div></div>
    <div class="stat"><div class="stat-num">{{ $totalCategories }}+</div><div class="stat-label">Categories</div></div>
    <div class="stat"><div class="stat-num">4.9★</div><div class="stat-label">User Rating</div></div>
  </div>
</section>

<!-- CATEGORIES -->
<div class="section">
  <div class="sec-header">
    <div>
      <div class="sec-title">Browse by Category</div>
      <div class="sec-sub">Find services across every industry in the city</div>
    </div>
    <a href="{{ url('all-services') }}" class="see-all">View all categories →</a>
  </div>
  <div class="cat-grid">
    @php
        $catIcons = [
            'Hotels' => ['icon' => '🏨', 'bg' => '#eff6ff'],
            'Restaurants' => ['icon' => '🍽️', 'bg' => '#fff0f0'],
            'Hospitals' => ['icon' => '🏥', 'bg' => '#f0f9ff'],
            'Schools' => ['icon' => '📚', 'bg' => '#fff0f0'],
            'Gift Shops' => ['icon' => '🎁', 'bg' => '#fdf4ff'],
            'Beauty Parlours' => ['icon' => '💇', 'bg' => '#fdf4ff'],
            'Temples' => ['icon' => '🕉️', 'bg' => '#fff7ed'],
            'Automobile Showrooms' => ['icon' => '🚗', 'bg' => '#fff7ed'],
            'Shopping' => ['icon' => '🛍️', 'bg' => '#fff0f0'],
            'Finance' => ['icon' => '💰', 'bg' => '#f0f9ff'],
            'Travel' => ['icon' => '✈️', 'bg' => '#eff6ff'],
            'Fitness' => ['icon' => '💪', 'bg' => '#f0fdf4'],
            'Books' => ['icon' => '📖', 'bg' => '#fff0f0'],
            'Dental' => ['icon' => '🦷', 'bg' => '#f0f9ff'],
            'Electronics' => ['icon' => '⚡', 'bg' => '#eff6ff'],
            'Nursing' => ['icon' => '👩‍⚕️', 'bg' => '#f0f9ff'],
            'Legal' => ['icon' => '⚖️', 'bg' => '#f0fdf4'],
            'Real Estate' => ['icon' => '🏠', 'bg' => '#f0fdf4']
        ];
    @endphp
    @foreach($categories->take(18) as $cat)
    <a href="{{ url('service-category/'.$cat->slug) }}" class="cat-card">
        <div class="cat-icon" style="background: {{ $catIcons[$cat->name]['bg'] ?? '#f8fafc' }}">
            {{ $catIcons[$cat->name]['icon'] ?? '🏢' }}
        </div>
        <div class="cat-name">{{ $cat->name }}</div>
    </a>
    @endforeach
  </div>
</div>

<!-- FEATURED LISTINGS -->
<div class="section" style="padding-top:0">
  <div class="sec-header">
    <div>
      <div class="sec-title">Featured Listings</div>
      <div class="sec-sub">Top-rated businesses in Prayagraj</div>
    </div>
    <a href="{{ url('all-services') }}" class="see-all">See all →</a>
  </div>
  <div class="listings-grid">
    @foreach($featuredBusinesses->take(6) as $biz)
    <div class="lc-grid-card" onclick="window.location.href='{{ url('business/'.$biz->slug) }}'">
      <div class="lc-thumb">
        @if($biz->photo)
            <img src="{{ asset('storage/business_listings/'.$biz->photo) }}">
        @else
            <div class="lc-placeholder">🏢</div>
        @endif
        @if($biz->is_featured)
            <div class="listing-card__badge" style="top: 10px; left: 10px;">FEATURED</div>
        @endif
      </div>
      <div class="lc-body">
        <div class="lc-top">
          <div class="lc-name">{{ Str::limit($biz->business_name, 35) }}</div>
          <div class="lc-rating">⭐ {{ number_format($biz->rating_avg ?: 4.5, 1) }}</div>
        </div>
        <a href="{{ url('service-category/'.$biz->category->slug) }}" class="lc-cat" onclick="event.stopPropagation();" style="text-decoration: none;">{{ $biz->category->name }}</a>
        <div class="lc-addr">
          <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M8 1C5.24 1 3 3.24 3 6c0 3.75 5 9 5 9s5-5.25 5-9c0-2.76-2.24-5-5-5Zm0 6.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z" fill="currentColor"/></svg>
          {{ $biz->location->name ?? $biz->address }}
        </div>
        <div class="lc-tags">
            @if($biz->phone)
                <span class="lc-tag"><i class="fa fa-phone"></i> Verified</span>
            @endif
            <span class="lc-tag"><i class="fa fa-check"></i> Local</span>
        </div>
        <div class="lc-footer">
          <a href="tel:{{ $biz->phone }}" class="lc-btn call" onclick="event.stopPropagation()">Call Now</a>
          <a href="{{ url('business/'.$biz->slug) }}" class="lc-btn dir">View Details</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>

<!-- PROMO BANNER -->
<div class="promo-banner">
  <div class="pb-text">
    <h2>🚀 Grow Your Business with ThePrayagraj</h2>
    <p>Join {{ $totalListings }}+ listings. Get discovered by thousands of customers daily. Free to list!</p>
  </div>
  <a href="{{ url('add-listing') }}" class="pb-btn">List Your Business FREE →</a>
</div>

<!-- HOW IT WORKS -->
<div class="section" style="padding-top:40px">
  <div class="sec-header">
    <div>
      <div class="sec-title">How It Works</div>
      <div class="sec-sub">Three simple steps to connect with the best in Prayagraj</div>
    </div>
  </div>
  <div class="how-grid">
    <div class="how-step">
      <div class="how-num">1</div>
      <div class="how-icon">🔍</div>
      <div class="how-title">Search</div>
      <div class="how-desc">Type the service you need and find relevant results instantly across the city.</div>
    </div>
    <div class="how-step">
      <div class="how-num">2</div>
      <div class="how-icon">📋</div>
      <div class="how-title">Compare</div>
      <div class="how-desc">View ratings, reviews, photos, and pricing details to make an informed decision.</div>
    </div>
    <div class="how-step">
      <div class="how-num">3</div>
      <div class="how-icon">📞</div>
      <div class="how-title">Connect</div>
      <div class="how-desc">Call, message, or get directions directly to the business from our listing page.</div>
    </div>
    <div class="how-step">
      <div class="how-num">4</div>
      <div class="how-icon">⭐</div>
      <div class="how-title">Review</div>
      <div class="how-desc">Share your experience and help the community find the best local services.</div>
    </div>
  </div>
</div>

<!-- APP DOWNLOAD -->
<div class="app-section">
  <div class="app-inner">
    <div class="app-text">
      <h3>📱 Get ThePrayagraj App</h3>
      <p>Search smarter on the go. Real-time availability, instant quotes, and more.</p>
    </div>
    <div class="app-btns">
      <div class="app-btn">
        <div class="app-btn-icon">🍎</div>
        <div class="app-btn-text">
          <div class="app-btn-label">Download on the</div>
          <div class="app-btn-store">App Store</div>
        </div>
      </div>
      <div class="app-btn">
        <div class="app-btn-icon">🤖</div>
        <div class="app-btn-text">
          <div class="app-btn-label">Get it on</div>
          <div class="app-btn-store">Google Play</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="findlocal-footer">
  <div class="footer-inner">
    <div>
      <div class="footer-logo">The<span>Prayagraj</span></div>
      <p class="footer-desc">Prayagraj's most trusted local business discovery platform. Connecting thousands of users with trusted service providers daily.</p>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="{{ url('contact') }}">About Us</a></li>
        <li><a href="{{ url('blogs') }}">Blog</a></li>
        <li><a href="{{ url('contact') }}">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>For Business</h4>
      <ul>
        <li><a href="{{ url('add-listing') }}">List Your Business</a></li>
        <li><a href="{{ url('contact') }}">Advertising</a></li>
        <li><a href="{{ url('login') }}">Business Dashboard</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Help &amp; Legal</h4>
      <ul>
        <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
        <li><a href="{{ url('terms-conditions') }}">Terms of Use</a></li>
        <li><a href="{{ url('sitemap.xml') }}">Sitemap</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2025 ThePrayagraj.in. All rights reserved.</span>
    <span>Made with ❤️ in Prayagraj</span>
  </div>
</footer>

<script>
  function setQuery(text) {
    document.getElementById('hero-query').value = text;
  }
</script>
</body>
</html>