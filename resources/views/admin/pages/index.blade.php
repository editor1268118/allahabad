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
					<h1 class="h3 mb-3">Static Pages</h1>

					@if(session('success'))
					<div class="alert alert-success alert-dismissible" role="alert">
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						<div class="alert-message">
							{{ session('success') }}
						</div>
					</div>
					@endif

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Manage Pages</h5>
								</div>
								<div class="card-body">
									<table class="table table-hover my-0">
										<thead>
											<tr>
												<th>ID</th>
												<th>Title</th>
												<th>Slug</th>
												<th>Last Updated</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
											@foreach($pages as $page)
											<tr>
												<td>{{ $page->id }}</td>
												<td><strong>{{ $page->title }}</strong></td>
												<td><code>{{ $page->slug }}</code></td>
												<td>{{ $page->updated_at->format('M d, Y') }}</td>
												<td>
													<a href="{{ url('admin/pages/' . $page->id . '/edit') }}" class="btn btn-sm btn-primary">
														<i class="align-middle" data-feather="edit-2"></i> Edit
													</a>
													<a href="{{ url($page->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
														<i class="align-middle" data-feather="external-link"></i> View
													</a>
												</td>
											</tr>
											@endforeach
										</tbody>
									</table>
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
