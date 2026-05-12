<header class="findlocal-header">
  <div class="header-inner">
    <div class="logo"><a href="{{ url('/') }}" style="color: var(--red);">The<span>Prayagraj</span></a></div>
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

<div class="nav-tabs" style="top: 0; position: relative; border-top: 1px solid var(--border);">
  <div class="nav-tabs-inner">
    <a href="{{ url('/') }}" class="nav-tab {{ request()->is('/') ? 'active' : '' }}">Home</a>
    @foreach($categories->take(10) as $cat)
        <a href="{{ url('service-category/'.$cat->slug) }}" class="nav-tab {{ request()->is('service-category/'.$cat->slug) ? 'active' : '' }}">{{ $cat->name }}</a>
    @endforeach
    <a href="{{ url('all-services') }}" class="nav-tab {{ request()->is('all-services') ? 'active' : '' }}">All Categories</a>
  </div>
</div>