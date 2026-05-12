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
									<a class="btn btn-info float-end" href="{{url('add-place')}}">Add Place</a>
					<h1 class="h3 mb-3">Place</h1>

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
											<th>Name</th>
											<th class="d-none d-xl-table-cell">Photo</th>
											<th class="d-none d-xl-table-cell">Area</th>
											<th>Establish</th>
												<th>View</th>
											<th class="d-none d-md-table-cell">Status</th>
										</tr>
									</thead>
									<tbody>
										@foreach($places as $place)
										<tr>
											<td>{{$place->name}}</td>
											<td class="d-none d-xl-table-cell"><img class="w-25" src="{{asset('storage/place')}}/{{$place->photo}}" alt=""></td>
											<td class="d-none d-md-table-cell">{{$place->area}}</td>
											<td class="d-none d-xl-table-cell">{{$place->establish}}</td>
												<td class="d-none d-xl-table-cell">{{$place->view_count}}&nbsp;<i class="fas fa-eye d-inline"></i></td>
											<td><a class="btn btn-success btn-sm" href="{{url('place-edit')}}/{{$place->id}}">Edit</a></td>
											<td>
												<form action="{{url('delete-place')}}" method="POST">
													@csrf 
													@method('DELETE')
														<input type="hidden" name="id" value="{{$place->id}}">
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