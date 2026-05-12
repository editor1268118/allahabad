<!DOCTYPE html>
<html lang="en">

<head>
    @include('links')
    <title>Search Results for "{{ $search }}" | ThePrayagraj.in</title>
</head>

<body style="background: #f8fafc;">
    <x-header />

    <div class="internal-hero">
        <div class="container text-left">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Search Results</h1>
            <p style="opacity: 0.9;">Showing results for: <strong>"{{ $search }}"</strong></p>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar Filters -->
                <div class="col-lg-3">
                    <div class="bg-white p-4 shadow-sm border mb-4" style="border-radius: 24px; position: sticky; top: 100px;">
                        <form action="{{ url('search') }}" method="GET">
                            <h5 class="fw-bold mb-4">Refine Search</h5>
                            
                            <div class="mb-4">
                                <label class="stat-label">Keyword</label>
                                <input type="text" name="search" value="{{ $search }}" class="hs-input border w-100" style="height: 45px; border-radius: 10px;">
                            </div>

                            <div class="mb-4">
                                <label class="stat-label">Category</label>
                                <select name="category" class="hs-input border w-100 hs-select" style="height: 45px; border-radius: 10px; cursor: pointer;">
                                    <option value="all">All Categories</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="stat-label">Location</label>
                                <select name="location" class="hs-input border w-100 hs-select" style="height: 45px; border-radius: 10px; cursor: pointer;">
                                    <option value="all">All Areas</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}" {{ request('location') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn-red w-100 py-2" style="border-radius: 10px;">Update Search</button>
                        </form>
                    </div>
                </div>

                <!-- Results List -->
                <div class="col-lg-9">
                    @php
                        $featuredListings = $results->where('is_featured', true);
                    @endphp

                    @if($featuredListings->count() > 0)
                        <div class="mb-4 d-flex align-items-center">
                            <h4 class="section-title-alt m-0"><i class="fa fa-star text-warning mr-2"></i> Featured Results</h4>
                            <div style="flex-grow: 1; height: 2px; background: var(--border); margin-left: 20px;"></div>
                        </div>

                        @foreach($featuredListings as $listing)
                            <x-listing-card :listing="$listing" />
                        @endforeach
                    @endif

                    @if($results->count() > 0)
                        @if($featuredListings->count() > 0)
                            <div class="mb-4 mt-5 d-flex align-items-center">
                                <h4 class="section-title-alt m-0" style="color: var(--muted);">All Results</h4>
                                <div style="flex-grow: 1; height: 1px; background: var(--border); margin-left: 20px;"></div>
                            </div>
                        @endif

                        @foreach($results as $listing)
                            @if(!$listing->is_featured)
                                <x-listing-card :listing="$listing" />
                            @endif
                        @endforeach
                    @else
                        <div class="text-center py-5 bg-white border rounded-4 shadow-sm">
                            <i class="fa fa-search fa-4x text-muted mb-3" style="opacity: 0.2;"></i>
                            <h4 class="fw-bold">No results found</h4>
                            <p class="text-muted">Try adjusting your search criteria or explore popular categories.</p>
                            <a href="{{ url('/') }}" class="btn-red px-5 mt-3">Go Back Home</a>
                        </div>
                    @endif

                    <div class="mt-5 d-flex justify-content-center">
                        {{ $results->appends(request()->input())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />
    @include('scripts')
</body>
</html>