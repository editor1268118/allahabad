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
							<a class="btn btn-info float-end" href="{{url('add-school')}}">Add School</a>
					<h1 class="h3 mb-3">School</h1>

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
											<th>Website</th>
											<th class="d-none d-md-table-cell">Contact</th>
											<th class="d-none d-md-table-cell">When</th>
											<th class="d-none d-md-table-cell">Principal</th>
													<th class="d-none d-md-table-cell">View</th>
											<th class="d-none d-md-table-cell">Status</th>
											
										</tr>
									</thead>
									<tbody>
										@foreach($schools as $school)
										<tr>
											<td>{{$school->name}}</td>
											<td class="d-none d-xl-table-cell"><img class="w-50" src="{{asset('storage/school')}}/{{$school->photo}}" alt=""></td>
											<td class="d-none d-xl-table-cell">{{$school->area}}</td>
											<td class="d-none d-md-table-cell">{{$school->website}}</td>
											<td class="d-none d-md-table-cell">{{$school->contact}}</td>
											<td class="d-none d-md-table-cell">{{$school->when}}</td>
											<td class="d-none d-md-table-cell">{{$school->principal}}</td>
												<td class="d-none d-md-table-cell">{{$school->view_count}} &nbsp;<i class="fas fa-eye"></i></td>
											<td><a class="btn btn-success btn-sm" href="{{url('school-edit')}}/{{$school->id}}">Edit</a></td>
											<td>
												<form action="{{url('school-delete')}}" method="POST">
													@csrf 
													@method('DELETE')
														<input type="hidden" name="id" value="{{$school->id}}">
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