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
                    <div class="row mb-2 mb-xl-3">
                        <div class="col-auto d-none d-sm-block">
                            <h3><strong>Categories</strong> Management</h3>
                        </div>

                        <div class="col-auto ms-auto text-end mt-n1">
                            <a href="{{ url('admin/categories/create') }}" class="btn btn-primary">
                                <i class="align-middle" data-feather="plus"></i> New Category
                            </a>
                        </div>
                    </div>

					@if(session('success'))
					<div class="alert alert-success alert-dismissible" role="alert">
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						<div class="alert-message">
							{{ session('success') }}
						</div>
					</div>
					@endif

                    @if(session('error'))
					<div class="alert alert-danger alert-dismissible" role="alert">
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						<div class="alert-message">
							{{ session('error') }}
						</div>
					</div>
					@endif

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-body">
									<table class="table table-hover my-0">
										<thead>
											<tr>
												<th>Name</th>
												<th>Slug</th>
												<th>Listings Count</th>
												<th>SEO Title</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
											@foreach($categories as $category)
											<tr>
												<td><strong>{{ $category->name }}</strong></td>
												<td><code>{{ $category->slug }}</code></td>
												<td><span class="badge bg-info">{{ $category->listings_count }}</span></td>
												<td>{{ Str::limit($category->seo_title, 30) ?: 'N/A' }}</td>
												<td>
													<a href="{{ url('admin/categories/' . $category->id . '/edit') }}" class="btn btn-sm btn-primary">
														<i class="align-middle" data-feather="edit-2"></i> Edit
													</a>
                                                    <form action="{{ url('admin/categories/' . $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="align-middle" data-feather="trash"></i> Delete
                                                        </button>
                                                    </form>
												</td>
											</tr>
											@endforeach
                                            @if($categories->count() == 0)
                                            <tr>
                                                <td colspan="5" class="text-center py-4">No categories found.</td>
                                            </tr>
                                            @endif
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
