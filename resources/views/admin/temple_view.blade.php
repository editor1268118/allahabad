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
				<a class="btn btn-info float-end" href="{{url('add-temple')}}">Add Temple</a>
					<h1 class="h3 mb-3">Temple</h1>
			

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
                                <div class="col-12 col-lg-12 col-xxl-9 d-flex">
							<div class="card flex-fill">
								<!-- <div class="card-header">

									<h5 class="card-title mb-0">Latest Hotel</h5>
								</div> -->
								<table class="table table-hover my-0">
									<thead>
										<tr>
											<th>Name</th>
											<!--<th class="d-none d-xl-table-cell">About</th>-->
											<!--<th class="d-none d-xl-table-cell">Area</th>-->
											<th class="d-none d-xl-table-cell">Photo</th>
									        <th class="d-none d-md-table-cell">Action</th>
										</tr>
									</thead>
									<tbody>
									@foreach($temples as $temple)
										<tr>
											<td>{{$temple->name}}</td>
											<!--<td>{{$temple->about}}</td>-->
											<!--<td class="d-none d-xl-table-cell">{{$temple->area}}</td>-->
											<td class="d-none d-xl-table-cell"><img style="width:100px;" src="{{asset('storage/temple')}}/{{$temple->photo}}" alt=""></td>
											<td class="d-none d-xl-table-cell">
												<a href = "{{url('edit-temple')}}/{{$temple->id}}" class="btn btn-success btn-sm">Edit</a>
												<form class="d-inline" action="{{url('delete-temple')}}" method="POST">
												    @csrf
													<input type="hidden" value="" name="id">
													<button class="btn btn-sm btn-danger" type="submit">Delete</button>
												</form>
											</td>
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