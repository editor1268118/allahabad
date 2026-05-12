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
                    <h3 class="fw-bold mb-4" style="color: #323232;">Customer Leads & Inquiries</h3>
                    
                    @if($leads->isEmpty())
                        <div class="text-center py-5">
                            <i class="fa fa-envelope-open fa-4x text-muted mb-3" style="opacity: 0.2;"></i>
                            <p class="text-muted">No leads received yet. Make sure your business profile is complete!</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle border-top">
                                <thead class="bg-light">
                                    <tr style="border-bottom: 2px solid #f1f5f9;">
                                        <th class="py-3 px-4 border-0">Date</th>
                                        <th class="py-3 border-0">Customer</th>
                                        <th class="py-3 border-0">Business</th>
                                        <th class="py-3 border-0">Message</th>
                                        <th class="py-3 text-end px-4 border-0">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($leads as $lead)
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td class="px-4 py-3 text-muted small">{{ $lead->created_at->format('d M, H:i') }}</td>
                                        <td>
                                            <div class="fw-bold" style="color: #323232;">{{ $lead->customer_name }}</div>
                                            <a href="tel:{{ $lead->customer_phone }}" class="text-primary text-decoration-none small fw-bold">
                                                <i class="fa fa-phone me-1"></i> {{ $lead->customer_phone }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill border fw-normal" style="background: #f8fafc; color: #475569;">{{ $lead->businessListing->business_name ?? 'General Inquiry' }}</span>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 250px; font-size: 0.9rem;">{{ $lead->message }}</div>
                                        </td>
                                        <td class="text-end px-4">
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->customer_phone) }}" class="btn btn-sm btn-success rounded-pill px-3 fw-bold" target="_blank" style="background: #25d366; border: none;">
                                                <i class="fab fa-whatsapp me-1"></i> WhatsApp
                                            </a>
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
