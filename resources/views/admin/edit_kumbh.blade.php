<!DOCTYPE html>
<html lang="en">

<head>
    <title>Edit Kumbh</title>
    @include('admin/links')
    <!-- include libraries(jQuery, bootstrap) -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>


<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
</head>

<body>
    <div class="wrapper">
        @include('admin/sidebar')
        <div class="main">
            @include('admin/header')

            <main class="content">
                <div class="container-fluid p-0">

                    <h1 class="h3 mb-3">Edit kumbh</h1>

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
                                                    <input type="text" name="name" class="form-control" value="{{$kumbh->name}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Description</label>
                                                    <!--<input type="text" name="about" class="form-control">-->
                                                   <textarea id="summernote" name="description">{{$kumbh->description}}</textarea>
                                                </div>
                                        

                                                <div class="mb-3">
                                                    <label class="form-label">Photo</label>
                                                    <input type="file" name="photo1" class="form-control">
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
                                                    <label class="form-label">Contact</label>
                                                    <input type="text" name="contact" class="form-control" value="{{$kumbh->contact}}">
                                                </div>

                                               
                                               
                                                <div class="mb-3">
                                                    <label class="form-label">Website</label>
                                                    <input type="text" name="website" class="form-control" value="{{$kumbh->website}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Area</label>
                                                    <input type="text" name="area" class="form-control" value="{{$kumbh->area}}">
                                                </div>

                                              
 

                                                <div class="mb-3">
                                                    <label class="form-label">Rating</label>
                                                    <input type="text" name="rating" class="form-control" value="{{$kumbh->rating}}">
                                                </div>
                                               
                                                <div class="mb-3">
                                                    <label class="form-label">price</label>
                                                    <input type="text" name="price" class="form-control" value="{{$kumbh->price}}">
                                                </div>

                                             

                                                <div class="mb-3">
                                                    <label class="form-label">Open</label>
                                                    <input type="text" name="open" class="form-control" value="{{$kumbh->open}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Close</label>
                                                    <input type="text" name="close" class="form-control" value="{{$kumbh->close}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="email" class="form-control" value="{{$kumbh->email}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Airport</label>
                                                    <input type="text" name="airport" class="form-control" value="{{$kumbh->airport}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Railway</label>
                                                    <input type="text" name="railway" class="form-control" value="{{$kumbh->railway}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Bus</label>
                                                    <input type="text" name="bus" class="form-control" value="{{$kumbh->bus}}">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">slug</label>
                                                    <input type="text" name="slug" class="form-control" value="{{$kumbh->slug}}">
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