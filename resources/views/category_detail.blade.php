<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('links')
    @php
        $crumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Services', 'url' => url('all-services')],
            ['name' => $category->name, 'url' => url('service-category/'.$category->slug)]
        ];
        if(isset($location)) {
            $crumbs[] = ['name' => $location->name, 'url' => url($category->slug.'-in-'.$location->slug)];
        }
    @endphp

    {!! generateBreadcrumbSchema($crumbs) !!}
    {!! generateItemListSchema($listings, $category->name) !!}
</head>

<body style="background-color: #f8fafc;">
    <x-header />

    <div class="internal-hero">
        <div class="container text-left">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background: none; padding: 0;">
                    @foreach($crumbs as $crumb)
                        @if($loop->last)
                            <li class="breadcrumb-item active text-white" style="opacity: 0.8;">{{ $crumb['name'] }}</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}" class="text-white">{{ $crumb['name'] }}</a></li>
                        @endif
                    @endforeach
                </ol>
            </nav>
            <h1>{{ $seo_title }}</h1>
            <p>Found {{ $listings->total() }} verified service providers in @isset($location) {{ $location->name }} @else Allahabad @endisset.</p>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="filter-sidebar" style="background: #fff; border-radius: 20px; padding: 30px; border: 1px solid #f1f5f9; position: sticky; top: 100px;">
                        <h4 class="section-title-alt mb-4">
                            <i class="fa fa-filter text-primary"></i> Filters
                        </h4>
                        
                        <form action="{{ url()->current() }}" method="GET" id="filterForm">
                            <div class="mb-4">
                                <h5 style="font-weight: 700; font-size: 1rem; color: #475569; margin-bottom: 15px;">Area in Allahabad</h5>
                                <div class="area-list" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                                    @if(isset($locations) && $locations->count() > 0)
                                        @foreach($locations as $loc)
                                            <div class="custom-control custom-radio mb-3">
                                                <input type="radio" 
                                                       class="custom-control-input" 
                                                       name="area" 
                                                       id="area-{{ $loc->id }}" 
                                                       value="{{ $loc->name }}" 
                                                       onchange="document.getElementById('filterForm').submit();"
                                                       {{ request('area') == $loc->name ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="area-{{ $loc->id }}" style="font-weight: 500; color: #475569; cursor: pointer; padding-left: 5px; font-size: 0.95rem;">
                                                    {{ $loc->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-top">
                                @if(request()->has('area'))
                                    <a href="{{ url()->current() }}" class="btn btn-outline-danger btn-block mb-2" style="border-radius: 10px; font-weight: 600;">
                                        <i class="fa fa-times"></i> Clear Filters
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-9">
                    @php
                        $featuredListings = $listings->where('is_featured', true);
                    @endphp

                    @if($featuredListings->count() > 0)
                        <div class="mb-4 d-flex align-items-center">
                            <h4 class="section-title-alt m-0"><i class="fa fa-star text-warning mr-2"></i> Featured {{ $category->name }}</h4>
                            <div style="flex-grow: 1; height: 2px; background: #f1f5f9; margin-left: 20px;"></div>
                        </div>

                        @foreach($featuredListings as $listing)
                            <x-listing-card :listing="$listing" />
                        @endforeach
                    @endif

                    @if($listings->count() > 0)
                        @if($featuredListings->count() > 0)
                            <div class="mb-4 mt-5 d-flex align-items-center">
                                <h4 class="section-title-alt m-0" style="color: var(--muted);">All {{ $category->name }}</h4>
                                <div style="flex-grow: 1; height: 1px; background: #e2e8f0; margin-left: 20px;"></div>
                            </div>
                        @endif

                        @foreach($listings as $listing)
                            <x-listing-card :listing="$listing" />
                        @endforeach
                    @endif

                    @if($listings->isEmpty())
                    <div class="text-center py-5 px-4" style="background: #fff; border-radius: 20px; border: 1px solid #f1f5f9;">
                        <div style="width: 100px; height: 100px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                            <i class="fa fa-search fa-3x text-muted"></i>
                        </div>
                        <h3 class="section-title-alt">No service providers yet</h3>
                        <p style="color: #64748b;">Be the first to list your {{ $category->name }} business in Allahabad!</p>
                        <a href="{{ url('add-listing') }}" class="btn btn-red mt-3 px-5 py-3">+ Add Your Listing</a>
                    </div>
                    @endif

                    <div class="mt-5 d-flex justify-content-center">
                        {{ $listings->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />
    @include('scripts')
</body>
</html>
