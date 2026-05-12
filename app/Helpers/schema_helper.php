<?php

if (!function_exists('generateLocalBusinessSchema')) {
    function generateLocalBusinessSchema($business)
    {
        $schema = [
            "@context" => "https://schema.org",
            "@type" => "LocalBusiness",
            "name" => $business->business_name,
            "description" => strip_tags($business->description),
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => $business->address,
                "addressLocality" => $business->location->name ?? 'Prayagraj',
                "addressRegion" => "Uttar Pradesh",
                "addressCountry" => "IN"
            ],
            "telephone" => $business->phone,
            "url" => url()->current(),
            "image" => $business->photo ? asset('storage/business_listings/' . $business->photo) : asset('master/img/pryj.png'),
        ];

        if ($business->rating_avg > 0) {
            $schema["aggregateRating"] = [
                "@type" => "AggregateRating",
                "ratingValue" => $business->rating_avg,
                "reviewCount" => 10 // Placeholder or dynamic if reviews table exists
            ];
        }

        return "<script type=\"application/ld+json\">\n" . json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n</script>";
    }
}

if (!function_exists('generateBreadcrumbSchema')) {
    function generateBreadcrumbSchema($crumbs)
    {
        $items = [];
        foreach ($crumbs as $index => $crumb) {
            $items[] = [
                "@type" => "ListItem",
                "position" => $index + 1,
                "name" => $crumb['name'],
                "item" => $crumb['url']
            ];
        }

        $schema = [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => $items
        ];

        return "<script type=\"application/ld+json\">\n" . json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n</script>";
    }
}

if (!function_exists('generateItemListSchema')) {
    function generateItemListSchema($listings, $categoryName)
    {
        $items = [];
        foreach ($listings as $index => $listing) {
            $items[] = [
                "@type" => "ListItem",
                "position" => $index + 1,
                "url" => url('business/' . $listing->slug),
                "name" => $listing->business_name
            ];
        }

        $schema = [
            "@context" => "https://schema.org",
            "@type" => "ItemList",
            "name" => "Top rated {$categoryName} in Prayagraj",
            "itemListElement" => $items
        ];

        return "<script type=\"application/ld+json\">\n" . json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n</script>";
    }
}
