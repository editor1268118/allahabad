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

                    <h1 class="h3 mb-3">Edit Blog</h1>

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
                                                    <label class="form-label">Title</label>
                                                    <input type="text" name="title" class="form-control" value="{{$blog->title}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Sub title</label>
                                                    <input type="text" name="sub_title" class="form-control" value="{{$blog->sub_title}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Category</label>
                                                    <select id="disabledSelect" class="form-select" name="category" value="{{$blog->category}}">
                                                     <option value="politics">Politics</option>
                                                     <option value="business">Business</option>
                                                     <option value="technology">Technology</option>
                                                     <option value="sports">Sports</option>
                                                     <option value="entertaintment">Entertaintment</option>
                                                     <option value="science">Science</option>
                                                     <option value="world news">World News</option>
                                                     <option value="local news">Local News</option>
                                                     <option value="opinion">Opinion</option>
                                                     <option value="education">Education</option>
                                                     <option value="environment">Environment</option>
                                                     <option value="crime">Crime</option>
                                                     <option value="weather">Weather</option>
                                                     <option value="finance">Finance</option>
                                                     <option value="hospital">Hospital</option>
                                                     <option value="restaurant">Restaurant</option>
                                                     <option value="school">School</option>
                                                     <option value="nature">Nature</option>
                                                     <option value="station">Station</option>
                                                     <option value="monumnets">Monuments</option>
                                                     <option value="travel">Travel</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Description</label>
                                                    <!--<input type="text" name="description" class="form-control" value="{{$blog->description}}">-->
                                                    <textarea id="summernote" name="description" class="form-control rich-editor" rows="8">{{$blog->description}}</textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Tags</label>
                                                    <input type="text" name="tag" class="form-control" value="{{$blog->tag}}">
                                                </div>
                                               
                                              
                                                <div class="mb-3">
                                                    <label class="form-label">Author</label>
                                                    <input type="text" name="written" class="form-control" value="{{$blog->written}}">
                                                </div>
                                               
                                               
                                                <div class="mb-3">
                                                    <label class="form-label">photo1</label>
                                                    <input type="file" name="photo1" class="form-control" value="{{$blog->photo1}}">
                                                </div>

                                                 <div class="mb-3">
                                                    <label class="form-label">photo2</label>
                                                    <input type="file" name="photo2" class="form-control" value="{{$blog->photo2}}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">photo3</label>
                                                    <input type="file" name="photo3" class="form-control" value="{{$blog->photo3}}">
                                                </div>
                                                
                                                   
                                                <div class="mb-3">
                                                    <label class="form-label">Slug</label>
                                                    <input type="text" name="slug" class="form-control" value="{{$blog->slug}}">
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
