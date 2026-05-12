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
				<a class="btn btn-info float-end" href="{{url('add-hotel')}}">Add Hotel</a>
					<h1 class="h3 mb-3">Hotel</h1>
			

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
											<th class="d-none d-xl-table-cell">Photo</th>
											<th class="d-none d-xl-table-cell">Area</th>
									        <th class="d-none d-md-table-cell">Price</th>
											<th class="d-none d-md-table-cell">Contact</th>
											<th class="d-none d-md-table-cell">Website</th>
											<!-- <th class="d-none d-md-table-cell">Email</th> -->	
											<th class="d-none d-md-table-cell">View</th>
											<th class="d-none d-md-table-cell">Action</th>
										</tr>
									</thead>
									<tbody>
										@foreach($hotels as $hotel)  
										<tr>
											<td>{{$hotel->name}}</td>
											<td class="d-none d-xl-table-cell"><img class="img-fluid" src="{{asset('storage/hotel')}}/{{$hotel->photo}}" alt=""></td>
											<td class="d-none d-xl-table-cell">{{$hotel->area}}</td>
											<td class="d-none d-xl-table-cell">{{$hotel->price}}</td>
											<td><span class="badge bg-success">{{$hotel->contact}}</span></td>
											<td class="d-none d-md-table-cell">{{$hotel->website}}</td>
											<!-- <td class="d-none d-md-table-cell">{{$hotel->email}}</td> -->
												 <td class="d-none d-md-table-cell">{{$hotel->view_count}}&nbsp;<i class="fas fa-eye d-inline"></i></td> 
											<td><a class="btn btn-success btn-sm"  href="{{url('hotel-edit')}}/{{$hotel->id}}">Edit</a></td>
											<td>
												<form action="{{url('delete-hotel')}}" method="POST">
													@csrf 
													@method('DELETE')
													<input type="hidden" name="id" value="{{$hotel->id}}">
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