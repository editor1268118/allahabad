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
							<a class="btn btn-info float-end" href="{{url('add/blog')}}">Add Blog</a>
					<h1 class="h3 mb-3">Blog</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
                                <div class="col-12 col-lg-12 col-xxl-9 d-flex">
							<div class="card flex-fill">
								<!-- <div class="card-header">

									<h5 class="card-title mb-0">Latest Projects</h5>
								</div> -->
								<table class="table table-hover my-0">
									<thead>
										<tr>
											<th>Title</th>
											<th class="d-none d-xl-table-cell">Sub_title</th>
										     <!--<th>Description</th>-->
											<th class="d-none d-md-table-cell">Author</th>
											<th class="d-none d-md-table-cell">Category</th>
											<th class="d-none d-md-table-cell">Photo1</th>
												<th class="d-none d-md-table-cell">View</th>
                                            <th class="d-none d-md-table-cell">Action</th>
											
										</tr>
									</thead>
									<tbody>
										@foreach($blogs as  $blog)
										<tr>
											<td>{{$blog->title}}</td>
										    <td class="d-none d-xl-table-cell">{{$blog->sub_title}}</td>
                                            <!--<td class="d-none d-xl-table-cell">{{$blog->description}}</td>-->
                                            <td class="d-none d-xl-table-cell">{{$blog->written}}</td>
										    <td class="d-none d-md-table-cell">{{$blog->category}}</td>
                                            <td class="d-none d-xl-table-cell">
												<img class="w-50" src="{{asset('storage/blog')}}/{{$blog->photo1}}" alt=""></td>
													    <td class="d-none d-md-table-cell">{{$blog->view}}&nbsp;<i class="fas fa-eye"></i></td>
                                             <td><a class="btn btn-success btn-sm" href="{{url('edit/blog')}}/{{$blog->id}}">Edit</a></td>
											<td>
												<form action="{{url('blog-delete')}}">
												@csrf 
												@method('DELETE')
												<input type="hidden" name="id" value="{{$blog->id}}">
												<button type="submit" class="btn btn-danger btn-sm">Delete</button>
											</form>
										</td>
										</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
								</div>
								<div class="card-body">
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