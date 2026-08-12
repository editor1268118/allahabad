<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('links')
    <title>All Services & Categories | ThePrayagraj.in</title>
</head>

<body style="background-color: #f8fafc;">
    <x-header />

    <div class="internal-hero">
        <div class="container">
            <h1>Explore All Services</h1>
            <p>Find the right service at the right price, right here in Prayagraj.</p>
            
            <div class="hero-search mt-4 mx-auto" style="max-width: 600px;">
                <div class="hs-field">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="6.5" cy="6.5" r="4.5" stroke="currentColor" stroke-width="1.8"/><path d="M10 10L14 14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <input type="text" id="categorySearch" placeholder="Search for a service or category...">
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Stats Bar -->
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-value">{{ $totalCategories ?? count($categories) }}</div>
                <div class="stat-label">Categories</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $totalListings ?? 100 }}</div>
                <div class="stat-label">Verified Listings</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $totalAreas ?? 12 }}</div>
                <div class="stat-label">Locations</div>
            </div>
        </div>

        <!-- Category Grid -->
        <div class="row g-4 mt-4" id="categoryGrid" style="row-gap: 30px;">
            @foreach($categories as $category)
                <div class="col-lg-3 col-md-4 col-sm-6 category-item" data-name="{{ strtolower($category->name) }}">
                    <a href="{{ url('service-category/' . $category->slug) }}" class="category-card-alt h-100">
                        <x-category-icon :category="$category" class="category-icon-alt" />
                        <h3 class="section-title-alt">{{ $category->name }}</h3>
                        <div class="lc-tag" style="background: var(--red-light); color: var(--red); border-color: var(--red-light); margin-top: auto;">
                            {{ $category->listings_count ?? 0 }} Listings
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <x-footer />

    @include('scripts')
    
    <script>
        document.getElementById('categorySearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const items = document.querySelectorAll('.category-item');
            
            items.forEach(item => {
                const name = item.getAttribute('data-name');
                if (name.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
