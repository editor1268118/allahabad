<!DOCTYPE html>
<html lang="en">

<head>
    <title>NewsCategory</title>
    @include('admin/links')
</head>

<body>
    <div class="wrapper">
        @include('admin/sidebar')

        <div class="main">
            @include('admin/header')

            <main class="content">
                <div class="container-fluid p-0">
                    <a class="btn btn-info float-end" href="{{url('add-categorynews/view')}}">Add NewsCategory</a>
                    <h1 class="h3 mb-3">Category</h1>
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
                                                        <th>Name</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @foreach($categorynews as $category)
                                                    <tr>
                                                        <td class="d-none d-xl-table-cell">{{$category->id}}</td>
                                                        <td class="d-none d-xl-table-cell">{{$category->name}}</td>
                                                        <td><a class="btn btn-success text-white"
                                                                href="{{url('edit-categorynews/view')}}/{{$category->id}}">Edit</a>
                                                                <form action="{{url('delete-categorynews/view')}}" class="d-inline">
                                                                    <input type="hidden" name="id" value="{{$category->id}}">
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