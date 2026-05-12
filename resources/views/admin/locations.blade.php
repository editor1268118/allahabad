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
					<h1 class="h3 mb-3"><strong>Manage</strong> Locations</h1>
					<div class="card">
						<div class="card-body">
							<table class="table table-hover my-0">
								<thead>
									<tr>
										<th>Name</th>
										<th>Slug</th>
										<th>Pincode</th>
										<th>Businesses</th>
									</tr>
								</thead>
								<tbody>
									@foreach($locations as $location)
									<tr>
										<td>{{ $location->name }}</td>
										<td>{{ $location->slug }}</td>
										<td>{{ $location->pincode ?? 'N/A' }}</td>
										<td>{{ $location->businessListings->count() }}</td>
									</tr>
									@endforeach
								</tbody>
							</table>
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
