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
                    <a class="btn btn-info float-end" href="{{url('add-gallery')}}">Add Gallery</a>
                    <h1 class="h3 mb-3">Gallery</h1>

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
                                                    <th>Id</th>
                                                    <th>photo</th>
                                                        <th class="d-none d-xl-table-cell">name</th>
                                                        <th class="d-none d-xl-table-cell">user</th>
                                                       
                                                        <th class="d-none d-md-table-cell">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>


                                                    @foreach($galleries as $gallery)
                                                    <tr>
                                                        <td>{{$gallery->id}}</td>
                                                    <td class="d-none d-xl-table-cell w-25"><img class="w-25"
                                                                src="{{asset('storage/gallery')}}/{{$gallery->photo}}"
                                                                alt="{{$gallery->name}}"></td>
                                                        <td>{{$gallery->name}}</td>
                                                        <td class="d-none d-md-table-cell">{{$gallery->user}}</td>
                                                        
                                                       

                                                        <td><a class="btn btn-success btn-sm"
                                                                href="{{url('gallery-edit')}}/{{$gallery->id}}">Edit</a>
                                                                <form action="{{url('delete-gallery')}}" method="POST">
                                                            @csrf
                                                            @method('DELETE') 
                                                            <input type="hidden" name="id" value="{{$gallery->id}}">
                                                            <button class="btn btn-danger btn-sm">Delete</button>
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