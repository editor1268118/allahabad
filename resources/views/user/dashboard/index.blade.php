@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            @include('user.dashboard.sidebar')
        </div>
        <div class="col-md-9">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0" style="color: #323232;">My Managed Businesses</h3>
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3" role="alert" style="background: #e8f5e9; color: #2e7d32;">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($businesses->isEmpty())
                        <div class="text-center py-5">
                            <i class="fa fa-building fa-4x text-muted mb-3" style="opacity: 0.2;"></i>
                            <p class="text-muted">You haven't claimed any businesses yet.</p>
                            <a href="/all-services" class="btn btn-outline-primary rounded-pill px-4 fw-bold">Browse Listings to Claim</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle border-top">
                                <thead class="bg-light">
                                    <tr style="border-bottom: 2px solid #f1f5f9;">
                                        <th class="py-3 px-4 border-0">Business</th>
                                        <th class="py-3 border-0">Location</th>
                                        <th class="py-3 border-0">Status</th>
                                        <th class="py-3 border-0">Verification</th>
                                        <th class="py-3 text-end px-4 border-0">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($businesses as $business)
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                @if($business->photo)
                                                    <img src="{{ asset('storage/business_listings/'.$business->photo) }}" class="rounded-3 me-3" width="50" height="50" style="object-fit: cover; border: 1px solid #f1f5f9;">
                                                @else
                                                    <div class="bg-light rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border: 1px solid #f1f5f9;">
                                                        <i class="fa fa-building text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-bold" style="color: #323232;">
                                                        {{ $business->business_name }}
                                                        @if($business->is_featured)
                                                            <span class="badge bg-warning text-dark ms-2" style="font-size: 0.7em;"><i class="fa fa-star"></i> Featured</span>
                                                        @endif
                                                    </div>
                                                    <small class="text-muted">{{ $business->category->name }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $business->location->name ?? 'Allahabad' }}</td>
                                        <td>
                                            @if($business->status == 'approved')
                                                <span class="badge rounded-pill px-3" style="background: #e8f5e9; color: #2e7d32;">Live</span>
                                            @else
                                                <span class="badge rounded-pill px-3" style="background: #fff3e0; color: #ef6c00;">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($business->verification_status == 'verified')
                                                <span class="badge bg-primary rounded-pill px-3"><i class="fa fa-check-circle me-1"></i> Verified</span>
                                            @elseif($business->verification_status == 'pending')
                                                <span class="badge bg-warning text-dark rounded-pill px-3"><i class="fa fa-clock me-1"></i> Under Review</span>
                                            @elseif($business->verification_status == 'rejected')
                                                <span class="badge bg-danger rounded-pill px-3" title="{{ $business->verification_notes }}"><i class="fa fa-times-circle me-1"></i> Rejected</span>
                                            @else
                                                <span class="badge bg-light text-muted rounded-pill px-3 border">Not Verified</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex flex-wrap justify-content-end gap-2">
                                                @if(!$business->is_featured)
                                                    <a href="{{ route('user.plans', $business->id) }}" class="btn-dashboard-action btn-dashboard-action--upgrade" title="Upgrade Listing">
                                                        <i class="fa fa-arrow-up"></i> <span>Upgrade</span>
                                                    </a>
                                                @endif
                                                
                                                @if($business->verification_status == 'none' || $business->verification_status == 'rejected')
                                                    <a href="{{ route('user.dashboard.verify', $business->id) }}" class="btn-dashboard-action btn-dashboard-action--verify">
                                                        <i class="fa fa-shield"></i> <span>Verify Now</span>
                                                    </a>
                                                @endif

                                                <a href="{{ route('user.dashboard.edit', $business->id) }}" class="btn-dashboard-action btn-dashboard-action--edit">
                                                    <i class="fa fa-pencil"></i> <span>Edit</span>
                                                </a>
                                                
                                                <a href="/business/{{ $business->slug }}" class="btn-dashboard-action btn-dashboard-action--view" target="_blank">
                                                    <i class="fa fa-eye"></i> <span>View</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
