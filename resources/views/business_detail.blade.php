<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('links')
    @php
        $crumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Services', 'url' => url('all-services')],
            ['name' => $business->category->name, 'url' => url('service-category/'.$business->category->slug)],
            ['name' => $business->business_name, 'url' => url('business/'.$business->slug)]
        ];
    @endphp

    {!! generateBreadcrumbSchema($crumbs) !!}
    {!! generateLocalBusinessSchema($business) !!}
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
            <div class="d-flex align-items-center gap-3 mb-3">
                @if($business->verification_status == 'verified')
                    <span class="lc-badge open" style="position: relative; top: 0; left: 0;">VERIFIED</span>
                @endif
                <a href="{{ url('service-category/'.$business->category->slug) }}" class="lc-badge sponsored" style="position: relative; top: 0; left: 0; text-decoration: none; color: white;">{{ $business->category->name }}</a>
            </div>
            <h1 style="font-size: 3rem; margin-bottom: 10px;">{{ $business->business_name }}</h1>
            <p style="font-size: 1.2rem; opacity: 0.9;">
                <i class="fa fa-map-marker mr-2"></i> {{ $business->address }}
            </p>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    @if($business->photo)
                        <div class="mb-5 shadow-lg" style="border-radius: 24px; overflow: hidden; border: 8px solid #fff;">
                            <img src="{{ asset('storage/business_listings/'.$business->photo) }}" style="width: 100%; display: block;" alt="{{ $business->business_name }}">
                        </div>
                    @endif

                    <div class="bg-white p-5 shadow-sm border mb-4" style="border-radius: 24px;">
                        <h4 class="section-title-alt mb-4">About the Business</h4>
                        <div style="font-size: 1.1rem; color: #475569; line-height: 1.8;">
                            {!! nl2br(e($business->description)) !!}
                            @if(!$business->description)
                                <span class="text-muted italic">No detailed description provided.</span>
                            @endif
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="bg-white p-4 shadow-sm border" style="border-radius: 20px;">
                                <span class="stat-label">Category</span>
                                <a href="{{ url('service-category/'.$business->category->slug) }}" class="stat-value" style="font-size: 1.25rem; text-decoration: none; color: inherit;">{{ $business->category->name }}</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-white p-4 shadow-sm border" style="border-radius: 20px;">
                                <span class="stat-label">Location</span>
                                <div class="stat-value" style="font-size: 1.25rem;">{{ $business->location->name ?? 'Prayagraj' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div style="position: sticky; top: 100px;">
                        <div class="bg-white p-4 shadow-sm border mb-4 text-center" style="border-radius: 24px;">
                            <h4 class="section-title-alt mb-4">Contact Business</h4>
                            <a href="tel:{{ $business->phone }}" class="lc-btn call py-3 mb-3" style="font-size: 1.2rem; border-radius: 12px;">
                                <i class="fa fa-phone"></i> {{ $business->phone }}
                            </a>
                            @if($business->whatsapp)
                                <a href="https://wa.me/{{ $business->whatsapp }}" target="_blank" class="btn-wa-lg w-100 d-flex align-items-center justify-content-center gap-2 py-3" style="background: #22c55e; color: #fff; border-radius: 12px; font-weight: 800; font-size: 1.1rem;">
                                    <i class="fa fa-whatsapp"></i> WhatsApp Chat
                                </a>
                            @endif

                            <div class="mt-4 pt-4 border-top text-left">
                                <span class="stat-label">Full Address</span>
                                <p class="mt-2" style="color: var(--ink2); font-size: 0.95rem;">{{ $business->address }}</p>
                                
                                @if($business->email)
                                    <span class="stat-label mt-3">Email Address</span>
                                    <p class="mt-2" style="color: var(--ink2); font-size: 0.95rem;">{{ $business->email }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Claim Section -->
                        <div class="bg-white p-4 shadow-sm border mb-4 text-center" style="border-radius: 24px;">
                            @if($business->is_claimed)
                                @if(auth()->check() && $business->claimed_by_user_id == auth()->id())
                                    <div class="p-3 bg-red-light rounded-4">
                                        <h5 class="fw-bold text-red mb-2">You own this business</h5>
                                        <a href="{{ route('user.dashboard.edit', $business->id) }}" class="btn-red w-100 py-2 d-inline-block text-center mt-2">Edit Details</a>
                                    </div>
                                @else
                                    <div class="text-center">
                                        <i class="fa fa-check-circle text-success fa-2x mb-2"></i>
                                        <h5 class="fw-bold">Claimed & Verified</h5>
                                    </div>
                                @endif
                            @else
                                <h5 class="fw-bold mb-3">Is this your business?</h5>
                                <p class="text-muted small mb-4">Claim it now to update info and receive leads.</p>
                                <form action="{{ url('claim-business/'.$business->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-red w-100 py-3">Claim This Business</button>
                                </form>
                            @endif
                        </div>

                        <!-- Quick Inquiry -->
                        <div class="bg-white p-4 shadow-sm border mb-4" style="border-radius: 24px;">
                            <h5 class="fw-bold mb-3">Quick Inquiry</h5>
                            <form id="inquiryForm">
                                @csrf
                                <input type="hidden" name="business_listing_id" value="{{ $business->id }}">
                                <div class="mb-3">
                                    <input type="text" name="customer_name" class="form-control hs-input border w-100" placeholder="Your Name" required>
                                </div>
                                <div class="mb-3">
                                    <input type="tel" name="customer_phone" class="form-control hs-input border w-100" placeholder="Phone Number" required>
                                </div>
                                <div class="mb-3">
                                    <textarea name="message" class="form-control border w-100 p-3" rows="3" placeholder="How can we help?" required style="border-radius: 8px;"></textarea>
                                </div>
                                <button type="submit" class="btn-red w-100 py-3">Send Inquiry</button>
                            </form>
                            <div id="inquiryResponse" class="mt-3 small" style="display:none;"></div>
                        </div>
                    </div>
                </div>
            </div>

            @if($related->count() > 0)
            <div class="mt-5 pt-5 border-top">
                <h3 class="section-title-alt mb-4">Related {{ $business->category->name }}</h3>
                <div class="row g-4">
                    @foreach($related as $rel)
                    <div class="col-lg-3 col-md-6">
                        <div class="lc-grid-card" onclick="window.location.href='{{ url('business/'.$rel->slug) }}'">
                            <div class="lc-thumb" style="height: 180px;">
                                @if($rel->photo)
                                    <img src="{{ asset('storage/business_listings/'.$rel->photo) }}">
                                @else
                                    <div class="lc-placeholder" style="font-size: 32px;">🏢</div>
                                @endif
                                @if($rel->is_featured)
                                    <div class="listing-card__badge" style="top: 10px; left: 10px; padding: 2px 8px; font-size: 9px;">FEATURED</div>
                                @endif
                            </div>
                            <div class="lc-body">
                                <a href="{{ url('service-category/'.$rel->category->slug) }}" class="lc-cat" style="text-decoration: none;">{{ $rel->category->name }}</a>
                                <div class="lc-name mb-2" style="font-size: 15px;">{{ Str::limit($rel->business_name, 35) }}</div>
                                <div class="lc-addr">
                                    <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M8 1C5.24 1 3 3.24 3 6c0 3.75 5 9 5 9s5-5.25 5-9c0-2.76-2.24-5-5-5Zm0 6.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z" fill="currentColor"/></svg>
                                    {{ $rel->location->name ?? 'Prayagraj' }}
                                </div>
                                <div class="lc-footer mt-auto" style="padding-top: 10px;">
                                    <span class="see-all" style="font-size: 13px; font-weight: 800; color: var(--red);">View Profile →</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

    <x-footer />
    @include('scripts')
    <script>
        $('#inquiryForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $(this).find('button');
            btn.prop('disabled', true).text('Sending...');

            $.ajax({
                url: "{{ route('inquiry.submit') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    $('#inquiryResponse').html('<div class="alert alert-success mt-2">' + response.message + '</div>').fadeIn();
                    $('#inquiryForm')[0].reset();
                },
                error: function() {
                    $('#inquiryResponse').html('<div class="alert alert-danger mt-2">Error sending inquiry.</div>').fadeIn();
                },
                complete: function() {
                    btn.prop('disabled', false).text('Send Inquiry');
                }
            });
        });
    </script>
</body>
</html>
