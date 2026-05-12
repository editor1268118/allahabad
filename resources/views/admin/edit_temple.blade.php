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

                    <h1 class="h3 mb-3">Edit Temple</h1>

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
                                                    <input type="text" name="name" value="{{$temple->name}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">About</label>
                                                    <input type="text" name="about" value="{{$temple->about}}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Rating</label>
                                                    <select id="disabledSelect" value="{{$temple->rating}}" class="form-select" name="rating">
                                                      <option>1</option>
                                                      <option>2</option>
                                                      <option>3</option>
                                                      <option>4</option>
                                                      <option>5</option>
                                                     
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Area</label>
                                                    <input type="text" name="area" value="{{$temple->area}}" class="form-control">
                                                </div>

                                             
                                                <div class="mb-3">
                                                    <label class="form-label">photo</label>
                                                    <input type="file" name="photo" class="form-control">
                                                </div>
                                               
                                                <div class="mb-3">
                                                    <label class="form-label">photo1</label>
                                                    <input type="file" name="photo1" class="form-control">
                                                </div>

                                                 <div class="mb-3">
                                                    <label class="form-label">photo2</label>
                                                    <input type="file" name="photo2" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">photo3</label>
                                                    <input type="file" name="photo3" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">photo4</label>
                                                    <input type="file" name="photo4" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">banner</label>
                                                    <input type="file" name="banner" class="form-control">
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