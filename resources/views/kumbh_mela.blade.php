<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="canonical" href="{{ url('kumbh-mela') }}">
    @include('links')
    <style>
        .kumbh-hero {
            background: linear-gradient(rgba(17, 24, 39, .72), rgba(17, 24, 39, .72)), url('{{ asset('master/kumbh.jpg') }}') center/cover;
            color: #fff;
            padding: 110px 0 90px;
        }
        .kumbh-hero h1 { font-size: clamp(34px, 6vw, 64px); font-weight: 900; line-height: 1.05; }
        .kumbh-hero p { max-width: 780px; font-size: 18px; color: rgba(255,255,255,.88); }
        .kumbh-section { padding: 70px 0; }
        .kumbh-card {
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            box-shadow: 0 14px 35px rgba(15,23,42,.06);
            height: 100%;
            overflow: hidden;
        }
        .kumbh-card-body { padding: 24px; }
        .city-card { padding: 24px; }
        .city-card h3, .event-card h3 { font-size: 20px; font-weight: 800; }
        .event-img { height: 220px; object-fit: cover; width: 100%; background: #eef2f7; }
        .event-meta { color: #687385; font-size: 14px; margin-bottom: 8px; }
        .cms-content h2, .cms-content h3 { font-weight: 800; margin-top: 24px; }
        .cms-content p { color: #4b5563; line-height: 1.8; }
        .faq-item { border-bottom: 1px solid #e5e7eb; padding: 20px 0; }
        .faq-item h3 { font-size: 18px; font-weight: 800; }
    </style>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Kumbh Mela Guide",
            "url": "{{ url('kumbh-mela') }}",
            "description": "Kumbh Mela guide covering Prayagraj, Haridwar, Nashik, Ujjain and current Kumbh event listings."
        }
    </script>
</head>

<body>
    <x-header />

    <section class="kumbh-hero">
        <div class="container">
            <span class="badge bg-warning text-dark mb-3">Kumbh Mela Guide</span>
            <h1>Kumbh Mela: Sacred Cities, Sangam Guide & Events</h1>
            <p class="mt-3 mb-0">Explore the meaning of Kumbh Mela, the four holy host cities, Prayagraj's Sangam connection, visitor guidance, and updated Kumbh event pages from ThePrayagraj CMS.</p>
        </div>
    </section>

    <section class="kumbh-section bg-white">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-8">
                    <div class="cms-content">
                        @if($page && $page->content)
                            {!! $page->content !!}
                        @else
                            <h2>About Kumbh Mela</h2>
                            <p>Kumbh Mela is one of India's most important spiritual gatherings, bringing pilgrims, saints, travellers, and cultural explorers together for sacred bathing, rituals, discourses, and community celebrations.</p>
                            <p>The festival rotates among four holy cities: Prayagraj, Haridwar, Nashik, and Ujjain. For Prayagraj visitors, Kumbh is deeply connected with the Sangam, local heritage, akharas, spiritual camps, cultural programmes, food, accommodation, transport, and city services.</p>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="kumbh-card">
                        <div class="kumbh-card-body">
                            <h2 class="h4">Kumbh Rotates Among</h2>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3"><strong>Prayagraj</strong><br><span class="text-muted">Confluence of the Ganges, Yamuna, and mythical Saraswati.</span></li>
                                <li class="mb-3"><strong>Haridwar</strong><br><span class="text-muted">On the Ganges River.</span></li>
                                <li class="mb-3"><strong>Nashik</strong><br><span class="text-muted">On the Godavari River.</span></li>
                                <li><strong>Ujjain</strong><br><span class="text-muted">On the Shipra River.</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="kumbh-section" style="background:#f7f8fb;">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2>Four Sacred Kumbh Cities</h2>
                <p>Each city has a distinct river, ritual landscape, and pilgrimage rhythm.</p>
            </div>
            <div class="row">
                @foreach([
                    ['Prayagraj', 'At the Triveni Sangam, where the Ganges, Yamuna, and mythical Saraswati meet.'],
                    ['Haridwar', 'A sacred gateway on the Ganges River, known for ghats and evening aarti.'],
                    ['Nashik', 'A major Kumbh destination connected with the Godavari River.'],
                    ['Ujjain', 'A historic spiritual city on the Shipra River.'],
                ] as [$city, $copy])
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="kumbh-card city-card">
                            <h3>{{ $city }}</h3>
                            <p class="text-muted mb-0">{{ $copy }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="kumbh-section bg-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Kumbh Events & Experiences</h2>
                    <p class="text-muted mb-0">Published events are managed from the admin Events section.</p>
                </div>
            </div>

            <div class="row">
                @forelse($kumbhs as $kumbh)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="kumbh-card event-card">
                            <a href="{{ url('kumbh-mela/'.$kumbh->slug) }}">
                                <img class="event-img" src="{{ asset('storage/kumbh/'.$kumbh->photo1) }}" alt="{{ $kumbh->name }}">
                            </a>
                            <div class="kumbh-card-body">
                                <div class="event-meta"><i class="fa-solid fa-location-dot"></i> {{ $kumbh->area ?: 'Prayagraj' }}</div>
                                <h3><a class="text-dark" href="{{ url('kumbh-mela/'.$kumbh->slug) }}">{{ $kumbh->name }}</a></h3>
                                <p class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($kumbh->description), 120) }}</p>
                                <a class="btn btn-outline-primary btn-sm" href="{{ url('kumbh-mela/'.$kumbh->slug) }}">View Details</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="kumbh-card">
                            <div class="kumbh-card-body text-center text-muted">No Kumbh events are published yet.</div>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-3">
                {{ $kumbhs->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </section>

    <section class="kumbh-section" style="background:#f7f8fb;">
        <div class="container">
            <div class="kumbh-card">
                <div class="kumbh-card-body">
                    <h2>Frequently Asked Questions</h2>
                    <div class="faq-item">
                        <h3>Where is Kumbh Mela held?</h3>
                        <p class="mb-0 text-muted">Kumbh Mela rotates among Prayagraj, Haridwar, Nashik, and Ujjain.</p>
                    </div>
                    <div class="faq-item">
                        <h3>Why is Prayagraj important for Kumbh?</h3>
                        <p class="mb-0 text-muted">Prayagraj is home to the Triveni Sangam, the confluence of the Ganges, Yamuna, and mythical Saraswati rivers.</p>
                    </div>
                    <div class="faq-item border-0">
                        <h3>Where do new Kumbh events appear?</h3>
                        <p class="mb-0 text-muted">Events created and published from the admin Events section appear automatically on this page.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer />
    @include('scripts')
</body>

</html>
