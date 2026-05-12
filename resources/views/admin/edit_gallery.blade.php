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

                    <h1 class="h3 mb-3">Edit Gallery</h1>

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
                                                    <label class="form-label">Categorie</label>
                                                    <select name="categorie" class="form-select" id="">
                                                        <option value="nature">Nature</option>
                                                        <option value="dogs">Dogs</option>
                                                        <option value="cats">Cats</option>
                                                        <option value="flower">Flower</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Name</label>
                                                    <input type="text" name="name" class="form-control"
                                                        value="{{$gallery->name}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">About</label>
                                                    <input type="text" name="about" class="form-control"
                                                        value="{{$gallery->about}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">User</label>
                                                    <input type="text" name="user" class="form-control"
                                                        value="{{$gallery->user}}">
                                                </div>





                                                <div class="mb-3">
                                                    <label class="form-label">Photo1</label>
                                                    <input type="file" name="photo1" class="form-control"
                                                        value="{{$gallery->photo1}}">
                                                    <img style="width:120px;"
                                                        src="{{asset('storage/gallery')}}/{{$gallery->photo1}}" alt="">
                                                </div>



                                                <div class="mb-3">
                                                    <label class="form-label">Photo2</label>
                                                    <input type="file" name="photo2" class="form-control"
                                                        value="{{$gallery->photo2}}">
                                                    <img style="width:120px;"
                                                        src="{{asset('storage/gallery')}}/{{$gallery->photo2}}" alt="">
                                                </div>



                                                <div class="mb-3">
                                                    <label class="form-label">Photo3</label>
                                                    <input type="file" name="photo3" class="form-control"
                                                        value="{{$gallery->photo3}}">
                                                    <img style="width:120px;"
                                                        src="{{asset('storage/gallery')}}/{{$gallery->photo3}}" alt="">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo4</label>
                                                    <input type="file" name="photo4" class="form-control"
                                                        value="{{$gallery->photo4}}">
                                                    <img style="width:120px;"
                                                        src="{{asset('storage/gallery')}}/{{$gallery->photo4}}" alt="">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Photo5</label>
                                                    <input type="file" name="photo5" class="form-control"
                                                        value="{{$gallery->photo5}}">
                                                    <img style="width:120px;"
                                                        src="{{asset('storage/gallery')}}/{{$gallery->photo4}}" alt="">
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