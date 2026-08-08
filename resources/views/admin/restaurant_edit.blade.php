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

                    <h1 class="h3 mb-3">Edit Restaurant</h1>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="col-12 col-lg-12 col-xxl-9 d-flex">
                                        <div class="card flex-fill">
                                            <!-- <div class="card-header">
                                    <h5 class="card-title mb-0">Latest Projects</h5>
								</div> -->

                                            <form action="" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label">Name</label>
                                                    <input type="text" name="name" class="form-control"  value="{{$restaurant->name}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo</label>
                                                    <input type="file" name="photo" class="form-control" value="{{$restaurant->photo}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo2</label>
                                                    <input type="file" name="photo2" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo3</label>
                                                    <input type="file" name="photo3" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo4</label>
                                                    <input type="file" name="photo4" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo5</label>
                                                    <input type="file" name="photo5" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">banner</label>
                                                    <input type="file" name="banner" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Area</label>
                                                    <input type="text" name="area" class="form-control" value="{{$restaurant->area}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">About</label>
                                                    <!--<input type="text" name="about" class="form-control" value="{{$restaurant->about}}">-->
                                                        <textarea id="summernote" name="about" class="form-control rich-editor" rows="8">{{$restaurant->about}}</textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Rating</label>
                                                    <input type="text" name="rating" class="form-control" value="{{$restaurant->rating}}">
                                                </div>
                                               
                                                <div class="mb-3">
                                                    <label class="form-label">price</label>
                                                    <input type="text" name="price" class="form-control" value="{{$restaurant->price}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Contact</label>
                                                    <input type="text" name="contact" class="form-control" value="{{$restaurant->contact}}">
                                                </div>

                                               
                                               
                                                <div class="mb-3">
                                                    <label class="form-label">Website</label>
                                                    <input type="text" name="website" class="form-control" value="{{$restaurant->website}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Open</label>
                                                    <input type="text" name="open" class="form-control" value="{{$restaurant->open}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Close</label>
                                                    <input type="text" name="close" class="form-control" value="{{$restaurant->close}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Meal</label>
                                                    <input type="text" name="meal" class="form-control" value="{{$restaurant->meal}}">
                                                </div>


                                                    <div class="mb-3">
                                                    <label class="form-label">Video</label>
                                                    <input type="text" name="video" class="form-control" value="{{$restaurant->video}}">
                                                </div>
                                               

                                                <div class="mb-3">
                                                    <label class="form-label">slug</label>
                                                    <input type="text" name="slug" class="form-control" value="{{$restaurant->slug}}">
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
