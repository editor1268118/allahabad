@props(['category'])

@php
    $name = is_string($category) ? $category : ($category->name ?? '');
    $normalized = strtolower($name);
    $icon = ['class' => 'fa-solid fa-store', 'bg' => '#f8fafc', 'color' => '#475569'];

    $categoryIcons = [
        'ac repair' => ['class' => 'fa-solid fa-snowflake', 'bg' => '#e0f2fe', 'color' => '#0284c7'],
        'advocates' => ['class' => 'fa-solid fa-scale-balanced', 'bg' => '#f3f4f6', 'color' => '#374151'],
        'automobile showrooms' => ['class' => 'fa-solid fa-car-side', 'bg' => '#fee2e2', 'color' => '#dc2626'],
        'beauty parlours' => ['class' => 'fa-solid fa-scissors', 'bg' => '#fce7f3', 'color' => '#db2777'],
        'book shops' => ['class' => 'fa-solid fa-book-open', 'bg' => '#ede9fe', 'color' => '#7c3aed'],
        'car rentals' => ['class' => 'fa-solid fa-car', 'bg' => '#fee2e2', 'color' => '#b91c1c'],
        'chartered accountants' => ['class' => 'fa-solid fa-calculator', 'bg' => '#dcfce7', 'color' => '#15803d'],
        'colleges' => ['class' => 'fa-solid fa-building-columns', 'bg' => '#e0e7ff', 'color' => '#4f46e5'],
        'computer repair' => ['class' => 'fa-solid fa-laptop-medical', 'bg' => '#e0f2fe', 'color' => '#0369a1'],
        'courier services' => ['class' => 'fa-solid fa-truck-fast', 'bg' => '#ffedd5', 'color' => '#ea580c'],
        'doctors' => ['class' => 'fa-solid fa-user-doctor', 'bg' => '#dcfce7', 'color' => '#16a34a'],
        'driving schools' => ['class' => 'fa-solid fa-road', 'bg' => '#fef3c7', 'color' => '#b45309'],
        'electrical shops' => ['class' => 'fa-solid fa-plug', 'bg' => '#fef9c3', 'color' => '#ca8a04'],
        'electricians' => ['class' => 'fa-solid fa-bolt', 'bg' => '#fef9c3', 'color' => '#ca8a04'],
        'event organisers' => ['class' => 'fa-solid fa-calendar-check', 'bg' => '#ede9fe', 'color' => '#7c3aed'],
        'gift shops' => ['class' => 'fa-solid fa-gift', 'bg' => '#fce7f3', 'color' => '#c026d3'],
        'gyms' => ['class' => 'fa-solid fa-dumbbell', 'bg' => '#fee2e2', 'color' => '#dc2626'],
        'hardware stores' => ['class' => 'fa-solid fa-screwdriver-wrench', 'bg' => '#f3f4f6', 'color' => '#4b5563'],
        'home cleaning' => ['class' => 'fa-solid fa-broom', 'bg' => '#ccfbf1', 'color' => '#0f766e'],
        'hospitals' => ['class' => 'fa-solid fa-hospital', 'bg' => '#dcfce7', 'color' => '#16a34a'],
        'hotels' => ['class' => 'fa-solid fa-bed', 'bg' => '#dbeafe', 'color' => '#2563eb'],
        'insurance agents' => ['class' => 'fa-solid fa-shield-halved', 'bg' => '#dbeafe', 'color' => '#1d4ed8'],
        'interior designers' => ['class' => 'fa-solid fa-couch', 'bg' => '#fae8ff', 'color' => '#a21caf'],
        'internet service providers' => ['class' => 'fa-solid fa-wifi', 'bg' => '#e0f2fe', 'color' => '#0284c7'],
        'jewellery showrooms' => ['class' => 'fa-regular fa-gem', 'bg' => '#fef3c7', 'color' => '#b45309'],
        'laundry services' => ['class' => 'fa-solid fa-shirt', 'bg' => '#cffafe', 'color' => '#0891b2'],
        'mobile repair' => ['class' => 'fa-solid fa-mobile-screen-button', 'bg' => '#e0e7ff', 'color' => '#4f46e5'],
        'night markets' => ['class' => 'fa-solid fa-moon', 'bg' => '#ede9fe', 'color' => '#6d28d9'],
        'packers & movers' => ['class' => 'fa-solid fa-truck-moving', 'bg' => '#ffedd5', 'color' => '#ea580c'],
        'painters' => ['class' => 'fa-solid fa-paint-roller', 'bg' => '#fce7f3', 'color' => '#db2777'],
        'pest control' => ['class' => 'fa-solid fa-bug-slash', 'bg' => '#dcfce7', 'color' => '#15803d'],
        'pet shops' => ['class' => 'fa-solid fa-paw', 'bg' => '#fef3c7', 'color' => '#b45309'],
        'plumbers' => ['class' => 'fa-solid fa-wrench', 'bg' => '#e0f2fe', 'color' => '#0369a1'],
        'printing services' => ['class' => 'fa-solid fa-print', 'bg' => '#f3f4f6', 'color' => '#4b5563'],
        'real estate agents' => ['class' => 'fa-solid fa-house-chimney', 'bg' => '#dcfce7', 'color' => '#15803d'],
        'restaurants' => ['class' => 'fa-solid fa-utensils', 'bg' => '#fee2e2', 'color' => '#dc2626'],
        'schools' => ['class' => 'fa-solid fa-school', 'bg' => '#e0e7ff', 'color' => '#4f46e5'],
        'security services' => ['class' => 'fa-solid fa-shield', 'bg' => '#f3f4f6', 'color' => '#374151'],
        'solar power dealers' => ['class' => 'fa-solid fa-solar-panel', 'bg' => '#fef9c3', 'color' => '#ca8a04'],
        'tailors' => ['class' => 'fa-solid fa-ruler-combined', 'bg' => '#fae8ff', 'color' => '#a21caf'],
        'temples' => ['class' => 'fa-solid fa-gopuram', 'bg' => '#ffedd5', 'color' => '#ea580c'],
        'tourist places' => ['class' => 'fa-solid fa-map-location-dot', 'bg' => '#dbeafe', 'color' => '#2563eb'],
        'travel agents' => ['class' => 'fa-solid fa-plane-departure', 'bg' => '#dbeafe', 'color' => '#2563eb'],
        'wedding photographers' => ['class' => 'fa-solid fa-camera-retro', 'bg' => '#fce7f3', 'color' => '#db2777'],
        'yoga classes' => ['class' => 'fa-solid fa-spa', 'bg' => '#dcfce7', 'color' => '#16a34a'],
    ];

    $keywordIcons = [
        'hospital' => $categoryIcons['hospitals'],
        'doctor' => $categoryIcons['doctors'],
        'hotel' => $categoryIcons['hotels'],
        'restaurant' => $categoryIcons['restaurants'],
        'food' => $categoryIcons['restaurants'],
        'school' => $categoryIcons['schools'],
        'college' => $categoryIcons['colleges'],
        'shop' => ['class' => 'fa-solid fa-bag-shopping', 'bg' => '#fce7f3', 'color' => '#c026d3'],
        'beauty' => $categoryIcons['beauty parlours'],
        'salon' => $categoryIcons['beauty parlours'],
        'travel' => $categoryIcons['travel agents'],
        'tour' => $categoryIcons['tourist places'],
        'auto' => $categoryIcons['automobile showrooms'],
        'car' => $categoryIcons['car rentals'],
        'repair' => $categoryIcons['computer repair'],
        'electric' => $categoryIcons['electricians'],
        'clean' => $categoryIcons['home cleaning'],
        'photo' => $categoryIcons['wedding photographers'],
        'real estate' => $categoryIcons['real estate agents'],
    ];

    if (isset($categoryIcons[$normalized])) {
        $icon = $categoryIcons[$normalized];
    } else {
        foreach ($keywordIcons as $keyword => $keywordIcon) {
            if (str_contains($normalized, $keyword)) {
                $icon = $keywordIcon;
                break;
            }
        }
    }

    $style = trim(($attributes->get('style') ? $attributes->get('style') . '; ' : '') . '--cat-bg: ' . $icon['bg'] . '; --cat-color: ' . $icon['color'] . ';');
@endphp

<div {{ $attributes->except('style') }} style="{{ $style }}">
    <i class="{{ $icon['class'] }}" aria-hidden="true"></i>
</div>
