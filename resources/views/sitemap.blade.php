<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
    </url>
    <url>
        <loc>{{ url('/all-services') }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>

    @foreach($categories as $category)
    <url>
        <loc>{{ url('service-category/' . $category->slug) }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>
    @endforeach

    @foreach($categories as $category)
        @foreach($locations as $location)
        <url>
            <loc>{{ url($category->slug . '-in-' . $location->slug) }}</loc>
            <priority>0.7</priority>
            <changefreq>weekly</changefreq>
        </url>
        @endforeach
    @endforeach

    @foreach($listings as $listing)
    <url>
        <loc>{{ url('business/' . $listing->slug) }}</loc>
        <lastmod>{{ $listing->updated_at->toAtomString() }}</lastmod>
        <priority>0.6</priority>
        <changefreq>monthly</changefreq>
    </url>
    @endforeach
</urlset>
