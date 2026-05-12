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
                            <h3><strong>Create</strong> Category</h3>
                        </div>

                        <div class="col-auto ms-auto text-end mt-n1">
                            <a href="{{ url('admin/categories') }}" class="btn btn-secondary">Back to Categories</a>
                        </div>
                    </div>

					<div class="row">
						<div class="col-12 col-xl-8">
							<div class="card">
								<div class="card-body">
                                    <form action="{{ url('admin/categories') }}" method="POST">
                                        @csrf
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Category Name *</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
                                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <hr class="my-4">
                                        <h5 class="mb-3">SEO Configuration (Optional)</h5>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">SEO Title</label>
                                            <input type="text" class="form-control" name="seo_title" value="{{ old('seo_title') }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">SEO Description</label>
                                            <textarea class="form-control" name="seo_description" rows="3">{{ old('seo_description') }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">SEO Keywords</label>
                                            <input type="text" class="form-control" name="seo_keywords" value="{{ old('seo_keywords') }}" placeholder="e.g. hotels, best places, prayagraj">
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">Create Category</button>
                                    </form>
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
