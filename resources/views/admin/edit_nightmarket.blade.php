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

                    <h1 class="h3 mb-3"> Edit Night Market</h1>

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
                                                    <input type="text" name="name" value="{{$nightmarket->name}}" class="form-control">
                                                </div>

                                               

                                                <div class="mb-3">
                                                    <label class="form-label">Photo1</label>
                                                    <input type="file" name="photo1" value="{{$nightmarket->photo1}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo2</label>
                                                    <input type="file" name="photo2" value="{{$nightmarket->photo2}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo3</label>
                                                    <input type="file" name="photo3" value="{{$nightmarket->photo3}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo4</label>
                                                    <input type="file" name="photo4" value="{{$nightmarket->photo4}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo5</label>
                                                    <input type="file" name="photo5" value="{{$nightmarket->photo5}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">banner</label>
                                                    <input type="file" name="banner" value="{{$nightmarket->banner}}" class="form-control">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Area</label>
                                                    <input type="text" name="area" value="{{$nightmarket->area}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">About</label>
                                                    <!--<input type="text" name="about" class="form-control">-->
                                                    <textarea id="summernote" name="about" class="form-control rich-editor" rows="8">{{$nightmarket->about}}</textarea>
                                                </div>
                                                
                                                  <div class="mb-3">
                                                    <label class="form-label">Slug</label>
                                                    <input type="text" name="slug" value="{{$nightmarket->slug}}" class="form-control">
                                                </div>

                                               
                                               <div class="mb-3">
                                                    <label class="form-label">Open</label>
                                                    <input type="text" name="open" value="{{$nightmarket->open}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Close</label>
                                                    <input type="text" name="close" value="{{$nightmarket->close}}" class="form-control">
                                                </div>
                                                
                                                 <div class="mb-3">
                                                    <label class="form-label">Video</label>
                                                    <input type="text" name="video" value="{{$nightmarket->video}}" class="form-control">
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
