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
								<a class="btn btn-info float-end" href="{{url('add-nightmarket')}}">Night Market</a>
					<h1 class="h3 mb-3">Night Market</h1>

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
											<th class="d-none d-md-table-cell">Open</th>
                                            <th class="d-none d-md-table-cell">Close</th>
                                                <th class="d-none d-md-table-cell">View</th>
											<th class="d-none d-md-table-cell">Status</th>
										</tr>
									</thead>
									<tbody>
										@foreach($nightmarkets as $nightmarket)
										<tr>
											<td>{{$nightmarket->name}}</td>
											<td class="d-none d-xl-table-cell"><img class="w-75" src="{{'storage/night'}}/{{$nightmarket->photo}}" alt=""></td>
											<td class="d-none d-xl-table-cell">{{$nightmarket->area}}</td>
											<td class="d-none d-md-table-cell">{{$nightmarket->open}}</td>
											<td class="d-none d-md-table-cell">{{$nightmarket->close}}</td>
										    	<td class="d-none d-md-table-cell">{{$nightmarket->view_count}} &nbsp;<i class="fas fa-eye"></i></td>
											<td><a class="btn btn-success btn-sm" href="{{url('edit-nightmarket')}}/{{$nightmarket->id}}">Edit</a></td>
											<td>
											   <form action="{{ url('delete-nightmarket') }}" method="POST">
                                                   @csrf
                                                   <input type="hidden" name="id" value="{{ $nightmarket->id }}">
                                                   <button type="submit" class="btn btn-sm btn-danger">Delete</button>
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