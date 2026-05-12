<!DOCTYPE html>
<html lang="en">

<head>
	@include('admin/links')
    <!-- Include CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <style>
        .ck-editor__editable_inline {
            min-height: 400px;
        }
    </style>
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
                            <h3><strong>Edit</strong> {{ $page->title }}</h3>
                        </div>

                        <div class="col-auto ms-auto text-end mt-n1">
                            <a href="{{ url('admin/pages') }}" class="btn btn-secondary">Back to Pages</a>
                        </div>
                    </div>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-body">
                                    <form action="{{ url('admin/pages/' . $page->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">Page Title</label>
                                            <input type="text" class="form-control" name="title" value="{{ $page->title }}" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Page Content</label>
                                            <textarea name="content" id="editor">{{ $page->content }}</textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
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
    
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });
    </script>
</body>

</html>
