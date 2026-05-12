<!DOCTYPE html>
<html lang="en">
<head>
	@include('admin/links')
    <title>Customer Leads | Admin Dashboard</title>
</head>
<body>
	<div class="wrapper">
		@include('admin/sidebar')
		<div class="main">
			@include('admin/header')
			<main class="content">
				<div class="container-fluid p-0">
                    <div class="d-flex justify-content-between align-items-center mb-4">
					    <h1 class="h3 mb-0"><strong>Customer</strong> Leads</h1>
                        <span class="badge bg-primary px-3 py-2">{{ count($leads) }} Total Leads</span>
                    </div>

					<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
						<div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Customer Details</th>
                                            <th>Target Business</th>
                                            <th>Category / Location</th>
                                            <th>Message Snippet</th>
                                            <th>Date</th>
                                            <th class="text-end pe-4">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($leads as $lead)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $lead->customer_name }}</div>
                                                <div class="small text-primary"><i class="fa fa-phone me-1"></i> {{ $lead->customer_phone }}</div>
                                            </td>
                                            <td>
                                                @if($lead->businessListing)
                                                    <div class="fw-bold">{{ $lead->businessListing->business_name }}</div>
                                                @else
                                                    <span class="text-muted italic">General Inquiry</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="small fw-bold text-muted">{{ $lead->category->name ?? 'N/A' }}</div>
                                                <div class="small text-muted">{{ $lead->location->name ?? 'All Allahabad' }}</div>
                                            </td>
                                            <td>
                                                <div class="small text-muted" title="{{ $lead->message }}">
                                                    {{ Str::limit($lead->message, 40) }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="small">{{ $lead->created_at->format('M d, Y') }}</div>
                                                <div class="small text-muted">{{ $lead->created_at->diffForHumans() }}</div>
                                            </td>
                                            <td class="text-end pe-4">
                                                <span class="badge bg-light text-primary border rounded-pill px-3">Active</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
						</div>
					</div>
				</div>
			</main>
			@include('admin/footer')
		</div>
	</div>
	@include('admin/scripts')
</body>
</html>
