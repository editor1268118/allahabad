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

                    <h1 class="h3 mb-3">Add News</h1>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="col-12 col-lg-12 col-xxl-9 d-flex">
                                        <div class="card flex-fill">
                                            <!-- <div class="card-header">
                                    <h5 class="card-title mb-0">Latest Projects</h5>
								</div> -->

                                            <form action="{{url('add-news')}}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label">categories</label>
                                                    <select id="Select" class="form-select" name="id">
                                                        @foreach($categories as $categorie)
                                                        <option value="{{$categorie->id}}">{{$categorie->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo</label>
                                                    <input type="file" name="photo" class="form-control">
                                                </div>



                                                <div class="mb-3">
                                                    <label class="form-label">Title</label>
                                                    <input type="text" name="title" class="form-control">
                                                </div>
                                                
                                                   <div class="mb-3">
                                                    <label class="form-label">Slug</label>
                                                    <input type="text" name="slug" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Description</label>
                                                     <textarea id="summernote" name="description" class="form-control rich-editor" rows="8"></textarea>
                                                </div>

                                              

                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>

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
