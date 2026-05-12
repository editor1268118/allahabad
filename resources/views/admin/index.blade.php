<!DOCTYPE html>
<html lang="en">

<head>
	@include('admin/links')
</head>

<body>
	<div class="wrapper">
		
		@include('admin/sidebar')
		<div class="main">
		@include('admin/header')

			<main class="content">
				<div class="container-fluid p-0">

					<div class="row mb-4">
						<div class="col-12">
							<h1 class="h3 mb-0"><strong>CMS</strong> Dashboard</h1>
						</div>
					</div>

					<div class="row">
						<div class="col-md-3">
							<div class="card shadow-sm border-0 rounded-4">
								<div class="card-body">
									<div class="row">
										<div class="col mt-0">
											<h5 class="card-title text-muted">Total Businesses</h5>
										</div>
										<div class="col-auto">
											<div class="stat text-primary" style="background: #e0e7ff; color: #4338ca;">
												<i class="align-middle" data-feather="briefcase"></i>
											</div>
										</div>
									</div>
									<h1 class="mt-1 mb-3 fw-bold">{{ $kpis['total_businesses'] }}</h1>
									<div class="mb-0">
										<span class="text-muted small">Live in directory</span>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card shadow-sm border-0 rounded-4">
								<div class="card-body">
									<div class="row">
										<div class="col mt-0">
											<h5 class="card-title text-muted">Claimed</h5>
										</div>
										<div class="col-auto">
											<div class="stat text-success" style="background: #dcfce7; color: #15803d;">
												<i class="align-middle" data-feather="user-check"></i>
											</div>
										</div>
									</div>
									<h1 class="mt-1 mb-3 fw-bold">{{ $kpis['claimed_businesses'] }}</h1>
									<div class="mb-0">
										<span class="text-muted small">Managed by owners</span>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card shadow-sm border-0 rounded-4">
								<div class="card-body">
									<div class="row">
										<div class="col mt-0">
											<h5 class="card-title text-muted">Verification Req</h5>
										</div>
										<div class="col-auto">
											<div class="stat text-warning" style="background: #fef3c7; color: #b45309;">
												<i class="align-middle" data-feather="shield"></i>
											</div>
										</div>
									</div>
									<h1 class="mt-1 mb-3 fw-bold text-warning">{{ $kpis['pending_verifications'] }}</h1>
									<div class="mb-0">
										<span class="text-muted small">Awaiting review</span>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card shadow-sm border-0 rounded-4">
								<div class="card-body">
									<div class="row">
										<div class="col mt-0">
											<h5 class="card-title text-muted">Total Leads</h5>
										</div>
										<div class="col-auto">
											<div class="stat text-info" style="background: #e0f2fe; color: #0369a1;">
												<i class="align-middle" data-feather="target"></i>
											</div>
										</div>
									</div>
									<h1 class="mt-1 mb-3 fw-bold">{{ $kpis['total_leads'] }}</h1>
									<div class="mb-0">
										<span class="text-muted small">Customer inquiries</span>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row mt-4">
						<div class="col-12 col-lg-6 d-flex">
							<div class="card flex-fill shadow-sm border-0 rounded-4">
								<div class="card-header bg-transparent border-0 pt-4 px-4">
									<h5 class="card-title mb-0 fw-bold">Recent Claim Requests</h5>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-hover my-0">
											<thead>
												<tr>
													<th>Business</th>
													<th>Owner</th>
													<th>Status</th>
												</tr>
											</thead>
											<tbody>
												@foreach($recent_claims as $claim)
												<tr>
													<td>
														<div class="fw-bold">{{ $claim->business_name }}</div>
														<small class="text-muted">{{ $claim->category->name }}</small>
													</td>
													<td>{{ $claim->claimedByUser->name }}</td>
													<td><span class="badge bg-success">Claimed</span></td>
												</tr>
												@endforeach
											</tbody>
										</table>
									</div>
									<div class="text-center mt-3">
										<a href="{{ url('admin/business-listings') }}" class="small text-primary fw-bold">View All Listings</a>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12 col-lg-6 d-flex">
							<div class="card flex-fill shadow-sm border-0 rounded-4">
								<div class="card-header bg-transparent border-0 pt-4 px-4">
									<h5 class="card-title mb-0 fw-bold">Recent Leads</h5>
								</div>
								<div class="card-body">
									<div class="table-responsive">
										<table class="table table-hover my-0">
											<thead>
												<tr>
													<th>Customer</th>
													<th>Business</th>
													<th>Date</th>
												</tr>
											</thead>
											<tbody>
												@foreach($recent_leads as $lead)
												<tr>
													<td>{{ $lead->customer_name }}</td>
													<td>{{ $lead->businessListing->business_name ?? 'N/A' }}</td>
													<td>{{ $lead->created_at->diffForHumans() }}</td>
												</tr>
												@endforeach
											</tbody>
										</table>
									</div>
									<div class="text-center mt-3">
										<a href="{{ url('admin/leads') }}" class="small text-primary fw-bold">View All Leads</a>
									</div>
								</div>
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