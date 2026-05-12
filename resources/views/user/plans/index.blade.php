@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-5 text-center">
        <div class="col-md-8 mx-auto">
            <h2 class="fw-bold" style="color: #323232;">Upgrade Your Listing</h2>
            <p class="text-muted lead">Choose the best plan to highlight <strong>{{ $business->business_name }}</strong> and get more leads.</p>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse($plans as $plan)
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm h-100 position-relative hover-lift" style="transition: transform 0.3s ease; cursor: pointer;">
                @if($plan->name == 'Featured' || $plan->name == 'Premium')
                    <div class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-warning text-dark px-3 py-2 fw-bold" style="font-size: 0.85rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <i class="fa fa-star text-dark"></i> Recommended
                    </div>
                @endif
                <div class="card-body p-4 p-md-5 d-flex flex-column">
                    <h4 class="fw-bold text-center mb-3" style="color: #323232;">{{ $plan->name }}</h4>
                    <div class="text-center mb-4">
                        <span class="fs-1 fw-bold">₹{{ number_format($plan->price, 0) }}</span>
                        <span class="text-muted">/ {{ $plan->duration_days }} days</span>
                    </div>

                    <ul class="list-unstyled mb-5 flex-grow-1">
                        @if(is_array($plan->features))
                            @foreach($plan->features as $feature)
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fa fa-check-circle text-success me-2"></i> {{ $feature }}
                            </li>
                            @endforeach
                        @endif
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fa fa-check-circle text-success me-2"></i> Rank higher in searches
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fa fa-check-circle text-success me-2"></i> Priority support
                        </li>
                    </ul>

                    <form action="{{ route('user.plans.checkout', $business->id) }}" method="POST" class="mt-auto text-center">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 py-3 fw-bold shadow-sm" style="background: linear-gradient(135deg, #0d6efd, #0b5ed7);">
                            Upgrade to {{ $plan->name }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted">No plans available at the moment. Please contact support.</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-10px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    }
</style>
@endsection
