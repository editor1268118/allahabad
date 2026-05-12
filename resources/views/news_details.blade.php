<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{$frontnew->title}}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
  
   
    @include('newslinks')
    
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar start -->
    <x-news-header />
    <!-- Navbar End -->


    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center">
                    <div class="input-group w-75 mx-auto d-flex">
                        <input type="search" class="form-control p-3" placeholder="keywords"
                            aria-describedby="search-icon-1">
                        <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->


    <!-- Single Product Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <ol class="breadcrumb justify-content-start mb-4">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-dark">Single Page</li>
            </ol>
            <div class="row g-4">

                <div class="col-lg-8">
                    <div class="mb-4">
                        <a href="#" class="h1 display-5"><h1>{{$frontnew->title}}</h1></a>
                    </div>
                    <div class="position-relative rounded overflow-hidden mb-3">
                        <img src="{{asset('storage/news')}}/{{$frontnew->photo}}"
                            class="img-zoomin img-fluid rounded w-100" alt="{{$frontnew->title}}">
                        <div class="position-absolute text-white px-4 py-2 bg-primary rounded"
                            style="top: 20px; right: 20px;">
                            <!-- Business -->
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="#" class="text-dark link-hover me-3"><i class="fa fa-clock"></i>
                            {{$frontnew->created_at->format('d-m-y')}}</a>
                        <a href="#" class="text-dark link-hover me-3"><i class="fa fa-eye"></i> {{$frontnew->view}}
                            Views</a>
                        <a href="#" class="text-dark link-hover me-3"><i class="fa fa-comment-dots"></i> 05 Comment</a>
                        <a href="#" class="text-dark link-hover"><i class="fa fa-arrow-up"></i> 1.5k Share</a>
                    </div>
                    <p class="my-4">{{$frontnew->description}}
                    </p>



                    <!-- <div class="bg-light p-4 mb-4 rounded border-start border-3 border-primary">
                        <h1 class="mb-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</h1>
                    </div>
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="rounded overflow-hidden">
                                <img src="img/news-6.jpg" class="img-zoomin img-fluid rounded w-100" alt="">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="rounded overflow-hidden">
                                <img src="img/news-5.jpg" class="img-zoomin img-fluid rounded w-100" alt="">
                            </div>
                        </div>
                    </div>
                    <p class="my-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                        Ipsum has been the industry's standard dummy Lorem Ipsum has been the industry's standard dummy
                        type and scrambled it to make a type specimen book. It has survived not only five centuries, but
                        also the leap into electronic
                        Lorem Ipsum is simply dummy
                    </p>
                    <p class="my-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                        Ipsum has been the industry's standard dummy Lorem Ipsum has been the industry's standard dummy
                        type and scrambled it to make a type specimen book. It has survived not only five centuries, but
                        also the leap into electronic
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been
                        ther took It has survived not only five centuries, but also the leap into electronic
                    </p>
                    <div class="d-flex">
                        <div class="me-2">
                            <span class="fas fa-check-circle mb-3 fs-5"> Lorem Ipsum is simply dummy text of</span>
                            <span class="fas fa-check-circle mb-3 fs-5"> Lorem Ipsum is simply dummy text of</span>
                            <span class="fas fa-check-circle mb-3 fs-5"> Lorem Ipsum is simply dummy text of</span>
                        </div>
                        <div class="ms-2">
                            <span class="fas fa-check-circle mb-3 fs-5"> Lorem Ipsum is simply dummy text of</span>
                            <span class="fas fa-check-circle mb-3 fs-5"> Lorem Ipsum is simply dummy text of</span>
                            <span class="fas fa-check-circle mb-3 fs-5"> Lorem Ipsum is simply dummy text of</span>
                        </div>
                    </div>
                    <p class="my-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                        Ipsum has been the industry's standard dummy Lorem Ipsum has been the industry's standard dummy
                        type and scrambled it to make a type specimen book. It has survived not only five centuries, but
                        also the leap into electronic
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been
                        ther took It has survived not only five centuries, but also the leap into electronic
                    </p> -->

                    <!-- <div class="tab-class">
                        <div class="d-flex justify-content-between border-bottom mb-4">
                            <ul class="nav nav-pills d-inline-flex text-center">
                                <li class="nav-item mb-3">
                                    <h5 class="mt-2 me-3 mb-0">Tags:</h5>
                                </li>
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 bg-light rounded-pill active me-2" data-bs-toggle="pill"
                                        href="#tab-1">
                                        <span class="text-dark" style="width: 100px;">Sports</span>
                                    </a>
                                </li>
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 bg-light rounded-pill me-2" data-bs-toggle="pill"
                                        href="#tab-2">
                                        <span class="text-dark" style="width: 100px;">Magazine</span>
                                    </a>
                                </li>
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 bg-light rounded-pill me-2" data-bs-toggle="pill"
                                        href="#tab-3">
                                        <span class="text-dark" style="width: 100px;">Politics</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="d-flex align-items-center">
                                <h5 class="mb-0 me-3">Share:</h5>
                                <i
                                    class="fab fa-facebook-f link-hover btn btn-square rounded-circle border-primary text-dark me-2"></i>
                                <i
                                    class="btn fab bi-twitter link-hover btn btn-square rounded-circle border-primary text-dark me-2"></i>
                                <i
                                    class="btn fab fa-instagram link-hover btn btn-square rounded-circle border-primary text-dark me-2"></i>
                                <i
                                    class="btn fab fa-linkedin-in link-hover btn btn-square rounded-circle border-primary text-dark"></i>
                            </div>
                        </div>
                        <div class="tab-content">
                            <div id="tab-1" class="tab-pane fade show active">
                                <div class="row g-4 align-items-center">
                                    <div class="col-3">
                                        <img src="img/footer-4.jpg" class="img-fluid w-100 rounded" alt="">
                                    </div>
                                    <div class="col-9">
                                        <h3>Amelia Alex</h3>
                                        <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting
                                            industry. Lorem Ipsum has been the industry's standard dummy Lorem Ipsum has
                                            been the industry's standard dummy type and scrambled it to make a type
                                            specimen book. It has survived not only five centuries, but also the leap
                                            into electronic
                                            but also the leap into electronic.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div id="tab-2" class="tab-pane fade show">
                                <div class="row g-4 align-items-center">
                                    <div class="col-3">
                                        <img src="img/footer-5.jpg" class="img-fluid w-100 rounded" alt="">
                                    </div>
                                    <div class="col-9">
                                        <h3>Amelia Alex</h3>
                                        <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting
                                            industry. Lorem Ipsum has been the industry's standard dummy Lorem Ipsum has
                                            been the industry's standard dummy type and scrambled it to make a type
                                            specimen book. It has survived not only five centuries, but also the leap
                                            into electronic
                                            but also the leap into electronic.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div id="tab-3" class="tab-pane fade show">
                                <div class="row g-4 align-items-center">
                                    <div class="col-3">
                                        <img src="img/footer-6.jpg" class="img-fluid w-100 rounded" alt="">
                                    </div>
                                    <div class="col-9">
                                        <h3>Amelia Alex</h3>
                                        <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting
                                            industry. Lorem Ipsum has been the industry's standard dummy Lorem Ipsum has
                                            been the industry's standard dummy type and scrambled it to make a type
                                            specimen book. It has survived not only five centuries, but also the leap
                                            into electronic
                                            but also the leap into electronic.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!-- <div class="bg-light rounded my-4 p-4">
                        <h4 class="mb-4">You Might Also Like</h4>
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="d-flex align-items-center p-3 bg-white rounded">
                                    <img src="img/chatGPT.jpg" class="img-fluid rounded" alt="">
                                    <div class="ms-3">
                                        <a href="#" class="h5 mb-2">Lorem Ipsum is simply dummy text of the printing</a>
                                        <p class="text-dark mt-3 mb-0 me-3"><i class="fa fa-clock"></i> 06 minute read
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-flex align-items-center p-3 bg-white rounded">
                                    <img src="img/chatGPT-1.jpg" class="img-fluid rounded" alt="">
                                    <div class="ms-3">
                                        <a href="#" class="h5 mb-2">Lorem Ipsum is simply dummy text of the printing</a>
                                        <p class="text-dark mt-3 mb-0 me-3"><i class="fa fa-clock"></i> 06 minute read
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="bg-light rounded p-4">
                        <h4 class="mb-4">Comments</h4>


                        <div class="p-4 bg-white rounded mb-4">
                            @foreach($inboxes as $inbox)
                            <div class="row g-4">
                                <div class="col-3">
                                    <!-- <img src="{{asset('Newsers-1.0.0/img/footer-4.jpg')}}"
                                        class="img-fluid rounded-circle w-100" alt=""> -->
                                </div>
                                <div class="col-9">
                                    <div class="d-flex justify-content-between">
                                        <h5>{{$inbox->name}}</h5>
                                        <a href="#" class="link-hover text-body fs-6"><i
                                                class="fas fa-long-arrow-alt-right me-1"></i>
                                            Reply</a>
                                    </div>
                                    <small class="text-body d-block mb-3"><i class="fas fa-calendar-alt me-1"></i>
                                        {{$inbox->created_at->format('d-m-y')}}</small>
                                    <p class="mb-0">{{$inbox->description}}
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                    @include('inbox')
                </div>


                <div class="col-lg-4">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="p-3 rounded border">
                                <div class="input-group w-100 mx-auto d-flex mb-4">
                                    <input type="search" class="form-control p-3" placeholder="keywords"
                                        aria-describedby="search-icon-1">
                                    <span id="search-icon-1" class="btn btn-primary input-group-text p-3"><i
                                            class="fa fa-search text-white"></i></span>
                                </div>
                                <h4 class="mb-4">Popular Categories</h4>
                                <div class="row g-2">
                                    @foreach($categories as $categorie)
                                    <div class="col-12">
                                        <a href="{{url('all-news')}}/{{$categorie->id}}"
                                            class="link-hover btn btn-light w-100 rounded text-uppercase text-dark py-3">
                                            {{$categorie->name}}
                                        </a>
                                    </div>
                                    @endforeach
                                </div>

                                <!-- sidebar -->
                             
                             
                             <!--x-sidebar-->
                             
                             
                                <!-- sidebar end -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Single Product End -->


    <!-- Footer Start -->
    <x-news-footer/>
    <!-- Footer End -->


     <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>The Prayagraj</a>, All right reserved.</span>
                </div>
                <!-- <div class="col-md-6 my-auto text-center text-md-end text-white"> -->
                    <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                    <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                    <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                    <!-- Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a> Distributed By <a
                        href="https://themewagon.com">ThemeWagon</a>
                </div> -->
            </div>
        </div>
    </div>
    <!-- Copyright End -->



    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-2 border-white rounded-circle back-to-top"><i
            class="fa fa-arrow-up"></i></a>


    @include('newscripts')
</body>

</html>