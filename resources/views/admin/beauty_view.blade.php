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
							<a class="btn btn-info float-end" href="{{url('add-beauty')}}">Add Beauty</a>
					<h1 class="h3 mb-3">Beauty</h1>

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
										     <th>Area</th>
											<th class="d-none d-md-table-cell">Contact</th>
											<th class="d-none d-md-table-cell">Website</th>
											<th class="d-none d-md-table-cell">Year's</th>
											<th class="d-none d-md-table-cell">Action</th>
										</tr>
									</thead>
									<tbody>
										@foreach($beautys as  $beauty)
										<tr>
											<td>{{$beauty->name}}</td>
											<td class="d-none d-xl-table-cell"><img class="w-25" src="{{asset('storage/beauty')}}/{{$beauty->photo}}" alt=""></td>
											<td class="d-none d-xl-table-cell">{{$beauty->area}}</td>
											<td class="d-none d-xl-table-cell">{{$beauty->contact}}</td>
											<td class="d-none d-xl-table-cell">{{$beauty->website}}</td>
											<td class="d-none d-md-table-cell">{{$beauty->years}}</td>
											<td><a class="btn btn-success btn-sm" href="{{url('beauty-edit')}}/{{$beauty->id}}">Edit</a></td>
											<td>
												<form action="{{url('beauty-delete')}}" action="POST">
													@csrf 
													@method('DELETE') 
													<input type="hidden" name="id" value="{{$beauty->id}}">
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