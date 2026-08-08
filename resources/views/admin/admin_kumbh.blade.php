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
				<a class="btn btn-info float-end" href="{{route('admin.events.kumbh.create')}}">Create Kumbh Event</a>
					<h1 class="h3 mb-3">Kumbh Events</h1>
			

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
										<th>Id</th>
										<th class="d-none d-xl-table-cell">Photo</th>
											<th>Name</th>
											<th class="d-none d-xl-table-cell">Contact</th>
									        <th class="d-none d-md-table-cell">Website</th>
											<th class="d-none d-md-table-cell">eye</th>
											<th class="d-none d-md-table-cell">Action</th>
										</tr>
									</thead>
									<tbody>
										@foreach($kumbhs as $kumbh)  
										<tr>
										<td>{{$kumbh->id}}</td>
										<td class="d-none d-xl-table-cell"><img class="img-fluid" style="max-width:80px" src="{{asset('storage/kumbh')}}/{{$kumbh->photo1}}" alt="{{$kumbh->name}}"></td>
											<td>{{$kumbh->name}}</td>
											<td class="d-none d-xl-table-cell">{{$kumbh->contact}}</td>
											<td class="d-none d-xl-table-cell">{{$kumbh->website}}</td>
											<td><span class="badge bg-success">{{$kumbh->eye}}</span></td>
											<td><a class="btn btn-success btn-sm"  href="{{route('admin.events.kumbh.edit', $kumbh->id)}}">Edit</a>
											<form action="{{route('admin.events.kumbh.delete')}}" method="POST" onclick="return confirm('Are u sure u want delete this data?')">
												@csrf
												<input type="hidden" name="id" value="{{$kumbh->id}}">
												<button type="submit" class="btn btn-sm btn-danger">Delete</button>
											</form>
										</td>
											<td>
												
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
