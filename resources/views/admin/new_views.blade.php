<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin/links')
    <title>News</title>
</head>

<body>
    <div class="wrapper">
        @include('admin/sidebar')

        <div class="main">
            @include('admin/header')

            <main class="content">
                <div class="container-fluid p-0">
                    <a class="btn btn-info float-end" href="{{url('add-news')}}">Add News</a>
                    <h1 class="h3 mb-3">News View</h1>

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
                                                        <th>#</th>
                                                        <th class="d-none d-xl-table-cell">Photo</th>
                                                        <th>Category</th>
                                                        <th class="d-none d-xl-table-cell">Title</th>

                                                        <th class="d-none d-xl-table-cell">Description</th>
                                                        <th class="d-none d-md-table-cell">View</th>
                                                        <th class="d-none d-md-table-cell">Comment</th>
                                                        <th class="d-none d-md-table-cell">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @foreach($news as $new)
                                                    <tr>
                                                        <td>{{$new->id}}</td>
                                                        <td class="d-none d-xl-table-cell"><img class="w-75"
                                                                src="{{asset('storage/news')}}/{{$new->photo}}" alt="">
                                                        </td>
                                                        <td class="d-none d-xl-table-cell">{{$new->id}}</td>
                                                        <td class="d-none d-md-table-cell">{{$new->title}}</td>
                                                        <td class="d-none d-md-table-cell">{{$new->description}}</td>
                                                        <td class="d-none d-md-table-cell">{{$new->view}}</td>
                                                        <td class="d-none d-md-table-cell">{{$new->comment}}</td>
                                                        <td class="d-flex"><a class="btn btn-success"
                                                                href="{{url('edit-news')}}/{{$new->id}}">Edit</a>
                                                                <form  class="ms-2" action="{{url('delete-news')}}" method="POST">
                                                                    @csrf
                                                                    <input type="hidden" name="id" value="{{$new->id}}">
                                                                    <button class="btn btn-danger">Delete</button>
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