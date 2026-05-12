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
                            <h3><strong>Site</strong> Settings</h3>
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

					<div class="row">
						<div class="col-12 col-xl-8">
							<div class="card">
								<div class="card-body">
                                    <form action="{{ url('admin/settings') }}" method="POST">
                                        @csrf
                                        
                                        <h5 class="mb-3">General Information</h5>
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-6">
                                                <label class="form-label">Site Name</label>
                                                <input type="text" class="form-control" name="site_name" value="{{ $settings['site_name'] ?? 'ThePrayagraj' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Support Email</label>
                                                <input type="email" class="form-control" name="support_email" value="{{ $settings['support_email'] ?? 'thepryj@gmail.com' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Contact Phone</label>
                                                <input type="text" class="form-control" name="contact_phone" value="{{ $settings['contact_phone'] ?? '+91-1234567890' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Address</label>
                                                <input type="text" class="form-control" name="address" value="{{ $settings['address'] ?? 'Prayagraj, Uttar Pradesh, India' }}">
                                            </div>
                                        </div>

                                        <hr class="my-4">
                                        <h5 class="mb-3">Social Media Links</h5>
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-6">
                                                <label class="form-label">Facebook URL</label>
                                                <input type="url" class="form-control" name="facebook_url" value="{{ $settings['facebook_url'] ?? 'https://facebook.com/' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Twitter/X URL</label>
                                                <input type="url" class="form-control" name="twitter_url" value="{{ $settings['twitter_url'] ?? 'https://twitter.com/' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Instagram URL</label>
                                                <input type="url" class="form-control" name="instagram_url" value="{{ $settings['instagram_url'] ?? 'https://instagram.com/' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">LinkedIn URL</label>
                                                <input type="url" class="form-control" name="linkedin_url" value="{{ $settings['linkedin_url'] ?? 'https://linkedin.com/' }}">
                                            </div>
                                        </div>

                                        <hr class="my-4">
                                        <h5 class="mb-3">Global SEO</h5>
                                        <div class="mb-3">
                                            <label class="form-label">Meta Keywords</label>
                                            <input type="text" class="form-control" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? 'directory, prayagraj, businesses, local' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Meta Description</label>
                                            <textarea class="form-control" name="meta_description" rows="3">{{ $settings['meta_description'] ?? 'The best local directory for Prayagraj businesses.' }}</textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary mt-3 px-4">Save Settings</button>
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
