<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Prayagraj News</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="keywords" content="Prayagraj News, Latest Updates, Breaking News, India Headlines, Trending Topics, Current Events, Politics, Entertainment, Sports, Technology, Health, Business, Economy, Modi, Rahul Gandhi, BJP, Congress">
    <meta content="Stay informed with Prayagraj News! Get the latest updates, breaking news, and India headlines on politics, entertainment, sports, technology, health, and business. Read more now!" name="description">


    @include('newslinks')
</head>
<style>
.fix_img {
    width: 290px;
    aspect-ratio: 1;
}

.fixx_img {
    width: 400px;
    aspect-ratio: 1;
}
</style>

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


    <!-- Features Start -->
    <div class="container-fluid features mb-5">
        <div class="container py-5">
            <div class="row g-4">
                @foreach($featuredCategories as $featuredCategorie)
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="row g-4 align-items-center features-item">
                        <div class="col-4">
                            <div class="rounded-circle= position-relative">
                                <div class="overflow-hidden rounded-circle">
                                    <img src="{{asset('Newsers-1.0.0/img/newspaper-icon.png')}}"
                                        class="img-zoomin img-fluid" alt=" {{$featuredCategorie->name}}">
                                </div>
                                <span
                                    class="rounded-circle border border-2 border-white bg-primary btn-sm-square text-white position-absolute"
                                    style="top: 10%; right: -10px;">{{$featuredCategorie->id}}</span>
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="features-content d-flex flex-column">
                                <!--<p class="text-uppercase mb-2">Sports</p>-->
                                <a href="{{url('all-news')}}/{{$featuredCategorie->id}}" class="h6">
                                    {{$featuredCategorie->name}}
                                </a>
                                <small class="text-body d-block"><i
                                        class="fas fa-calendar-alt me-1"></i>{{ $featuredCategorie->created_at}}</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Features End -->



       
    <!-- Main Post Section Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row g-4">
                @foreach($frontnews as $frontnew)
                <div class="col-lg-7 col-xl-8 mt-0">
                    <div class="position-relative overflow-hidden rounded">
                        <img src="{{asset('storage/news')}}/{{$frontnew->photo}}"
                            class="img-fluid rounded img-zoomin w-100" alt="">
                        <div class="d-flex justify-content-center px-4 position-absolute flex-wrap"
                            style="bottom: 10px; left: 0;">
                            <a href="#" class="text-white me-3 link-hover"><i class="fa fa-clock"></i>
                                {{ $frontnew->created_at->format('d-m-y ') }}</a>
                            <a href="#" class="text-white me-3 link-hover"><i class="fa fa-eye"></i> {{$frontnew->view}}
                                Views</a>
                            <a href="#" class="text-white me-3 link-hover"><i class="fa fa-comment-dots"></i> 05
                                Comment</a>
                            <!--<a href="#" class="text-white link-hover"><i class="fa fa-arrow-up"></i> 1.5k Share</a>-->
                        </div>
                    </div>
                    <div class="border-bottom py-3">
                        <a href="{{url('/')}}/{{$frontnew->slug}}"
                            class="display-4 text-dark mb-0 link-hover">{{$frontnew->title}}</a>
                    </div>
                    <p class="mt-3 mb-4">{{$frontnew->description}}
                    </p>
                    <div class="bg-light p-4 rounded">
                        <div class="news-2">
                            <h3 class="mb-4">Top Story</h3>
                        </div>
                        @foreach($topStories as $topStory)
                        <div class="row g-4 align-items-center">
                            <div class="col-md-6">
                                <div class="rounded overflow-hidden">
                                    <img src="{{asset('storage/news')}}/{{$topStory->photo}}"
                                        class="img-fluid rounded img-zoomin w-100" alt="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex flex-column">
                                    <a href="{{url('/')}}/{{$topStory->slug}}"
                                        class="h3">{{$topStory->title}}</a>
                                    <p class="mb-0 fs-5"><i class="fa fa-clock">
                                            {{ $topStory->created_at->format('d-m-y ') }}
                                        </i> </p>
                                    <p class="mb-0 fs-5"><i class="fa fa-eye"> {{$topStory->view}} Views</i></p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
                <div class="col-lg-5 col-xl-4">
                    <div class="bg-light rounded p-4 pt-0">
                        @foreach($trendingNews as $trendingNew)
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="rounded overflow-hidden">
                                    <img src="{{asset('storage/news')}}/{{$trendingNew->photo}}"
                                        class="img-fluid rounded img-zoomin w-100" alt="{{$trendingNew->slug}}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex flex-column">
                                    <a href="{{url('News-details')}}/{{$trendingNew->slug}}"
                                        class="h4 mb-2">{{$trendingNew->title}}</a>
                                    <p class="fs-5 mb-0"><i class="fa fa-clock">
                                            {{$trendingNew->created_at->format('d-m-y')}}</i> </p>
                                    <p class="fs-5 mb-0"><i class="fa fa-eye"> {{$trendingNew->view}} Views</i></p>
                                </div>
                            </div>
                            @endforeach

                            <div class="col-12">
                                @foreach($trendingLatests as $trendingLatest)
                                <div class="row g-4 align-items-center">
                                    <div class="col-5">
                                        <div class="overflow-hidden rounded">
                                            <img src="{{asset('storage/news')}}/{{$trendingLatest->photo}}"
                                                class="img-zoomin img-fluid rounded w-100" alt="{{$trendingLatest->slug}}">
                                        </div>
                                    </div>
                                    <div class="col-7">
                                        <div class="features-content d-flex flex-column mb-3">
                                            <a href="{{url('/')}}/{{$trendingLatest->slug}}"
                                                class="h6">{{Str::limit($trendingLatest->title,60)}}</a>
                                            <small><i class="fa fa-clock">
                                                    {{$trendingLatest->created_at->format('d-m-y')}}</i> </small>
                                            <small><i class="fa fa-eye"> {{$trendingLatest->view}} Views</i></small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Post Section End -->


    <!-- Banner Start -->
    <div class="container-fluid py-5 my-5"
        style="background: linear-gradient(rgba(202, 203, 185, 1), rgba(202, 203, 185, 1));">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <h1 class="mb-4 text-primary">Newsers</h1>
                    <h1 class="mb-4">Get Every Weekly Updates</h1>
                    <p class="text-dark mb-4 pb-2">Lorem Ipsum is simply dummy text of the printing and typesetting
                        industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                        unknown printer took a galley
                    </p>
                    <div class="position-relative mx-auto">
                        <input class="form-control w-100 py-3 rounded-pill" type="email"
                            placeholder="Your Busines Email">
                        <button type="submit"
                            class="btn btn-primary py-3 px-5 position-absolute rounded-pill text-white h-100"
                            style="top: 0; right: 0;">Subscribe Now</button>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="rounded">
                        <img src="{{asset('Newsers-1.0.0/img/banner-img.jpg')}}" class="img-fluid rounded w-100 rounded"
                            alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner End -->


    <!-- Latest News Start -->
    <div class="container-fluid latest-news py-5">
        <div class="container py-5">
            <h2 class="mb-4">Latest News</h2>
            <div class="latest-news-carousel owl-carousel">
                @foreach($latestNews as $latestNew)
                <div class="latest-news-item">
                    <div class="bg-light rounded">
                        <div class="rounded-top overflow-hidden">
                            <img class="fixx_img" src="{{asset('storage/news')}}/{{$latestNew->photo}}"
                                class="img-zoomin img-fluid rounded-top w-100" alt="{{$latestNew->slug}}">
                        </div>
                        <div class="d-flex flex-column p-4">
                            <a href="{{url('/')}}/{{$latestNew->slug}}"
                                class="h4">{{Str::limit($latestNew->description,60)}}</a>
                            <div class="d-flex justify-content-between">
                                <a href="#" class="small text-body link-hover">{{$latestNew->title}}</a>
                                <small class="text-body d-block"><i
                                        class="fas fa-calendar-alt me-1"></i>{{$latestNew->created_at->format('d-m-y')}}</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Latest News End -->


    <!-- container for add -->
    <div class="container">

    </div>
    <!-- container for add -->

    <!-- Most Populer News Start -->
    <div class="container-fluid populer-news py-5">
        <div class="container py-5">
            <div class="tab-class mb-4">
                <div class="row g-4">
                    <div class="col-lg-8 col-xl-9">
                        <div class="d-flex flex-column flex-md-row justify-content-md-between border-bottom mb-4">
                            <h1 class="mb-4">What’s New</h1>
                            <ul class="nav nav-pills d-inline-flex text-center">
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 bg-light rounded-pill active me-2" data-bs-toggle="pill"
                                        href="#tab-1">
                                        <span class="text-dark" style="width: 100px;">Sports</span>
                                    </a>
                                </li>
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 bg-light rounded-pill me-2" data-bs-toggle="pill"
                                        href="#tab-2">
                                        <span class="text-dark" style="width: 100px;">Business</span>
                                    </a>
                                </li>
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 bg-light rounded-pill me-2" data-bs-toggle="pill"
                                        href="#tab-3">
                                        <span class="text-dark" style="width: 100px;">Politics</span>
                                    </a>
                                </li>
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 bg-light rounded-pill me-2" data-bs-toggle="pill"
                                        href="#tab-4">
                                        <span class="text-dark" style="width: 100px;">Technology</span>
                                    </a>
                                </li>
                                <li class="nav-item mb-3">
                                    <a class="d-flex py-2 bg-light rounded-pill me-2" data-bs-toggle="pill"
                                        href="#tab-5">
                                        <span class="text-dark" style="width: 100px;">Fashion</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content mb-4">
                            @foreach($frontsports as $frontsport)
                            <div id="tab-1" class="tab-pane fade show p-0 active">
                                <div class="row g-4">
                                    <div class="col-lg-8">
                                        <div class="position-relative rounded overflow-hidden">
                                            <img src="{{asset('storage/news')}}/{{$frontsport->photo}}"
                                                class="img-zoomin img-fluid rounded w-100" alt="{{$frontsport->slug}}">
                                            <div class="position-absolute text-white px-4 py-2 bg-primary rounded"
                                                style="top: 20px; right: 20px;">
                                                Sports
                                            </div>
                                        </div>
                                        <div class="my-4">
                                            <a href="{{url('/')}}/{{$frontsport->slug}}"
                                                class="h4">{{$frontsport->title}}</a>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <a href="#" class="text-dark link-hover me-3"><i
                                                    class="fa fa-clock"></i>{{$frontsport->created_at->format('d-m-y') }}
                                            </a>
                                            <a href="#" class="text-dark link-hover me-3"><i class="fa fa-eye"></i>
                                                {{$frontsport->view}}
                                                Views</a>
                                            <a href="#" class="text-dark link-hover me-3"><i
                                                    class="fa fa-comment-dots"></i> 05 Comment</a>
                                            <a href="#" class="text-dark link-hover"><i class="fa fa-arrow-up"></i> 1.5k
                                                Share</a>
                                        </div>
                                        <p class="my-4">{{ $frontsport->description}}
                                        </p>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="row g-4">
                                            @foreach($sportslatests as $sportslatest)
                                            <div class="col-12">
                                                <div class="row g-4 align-items-center">
                                                    <div class="col-5">
                                                        <div class="overflow-hidden rounded">
                                                            <img src="{{asset('storage/news')}}/{{$sportslatest->photo}}"
                                                                class="img-zoomin img-fluid rounded w-100" alt="{{$sportslatest->slug}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-7">
                                                        <div class="features-content d-flex flex-column">
                                                            <!--<p class="text-uppercase mb-2">{{$sportslatest->title}}</p>-->
                                                            <a href="{{url('/')}}/{{$sportslatest->slug}}"
                                                                class="h6">{{ Str::limit($sportslatest->description ,60) }}</a>

                                                            <small class="text-body d-block"><i
                                                                    class="fas fa-calendar-alt me-1"></i>
                                                                {{$sportslatest->created_at->format('d-m-y')}}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach

                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            @foreach($frontbusines as $frontbusine)
                            <div id="tab-2" class="tab-pane fade show p-0">
                                <div class="row g-4">
                                    <div class="col-lg-8">
                                        <div class="position-relative rounded overflow-hidden">
                                            <img src="{{asset('storage/news')}}/{{$frontbusine->photo}}"
                                                class="img-zoomin img-fluid rounded w-100" alt="">
                                            <div class="position-absolute text-white px-4 py-2 bg-primary rounded"
                                                style="top: 20px; right: 20px;">
                                                Magazine
                                            </div>
                                        </div>
                                        <div class="my-3">
                                            <a href="#" class="h4">{{$frontbusine->title}}</a>
                                        </div>
                                        <p class="mt-4">{{$frontbusine->description}}
                                        </p>
                                        <div class="d-flex justify-content-between">
                                            <a href="#" class="text-dark link-hover me-3"><i class="fa fa-clock"></i> 06
                                                minute read</a>
                                            <a href="#" class="text-dark link-hover me-3"><i class="fa fa-eye"></i> 3.5k
                                                Views</a>
                                            <a href="#" class="text-dark link-hover me-3"><i
                                                    class="fa fa-comment-dots"></i> 05 Comment</a>
                                            <a href="#" class="text-dark link-hover"><i class="fa fa-arrow-up"></i> 1.5k
                                                Share</a>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="row g-4">
                                            @foreach($businesslatests as $businesslatest)
                                            <div class="col-12">
                                                <div class="row g-4 align-items-center">
                                                    <div class="col-5">
                                                        <div class="overflow-hidden rounded">
                                                            <img src="{{asset('storage/news')}}/{{$businesslatest->photo}}"
                                                                class="img-zoomin img-fluid rounded w-100" alt="{{$businesslatest->slug}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-7">
                                                        <div class="features-content d-flex flex-column">
                                                            <!--<p class="text-uppercase mb-2">Busines</p>-->
                                                            <a href="{{url('/')}}/{{$businesslatest->slug}}" class="h6">{{$businesslatest->title}}</a>
                                                            <small class="text-body d-block"><i
                                                                    class="fas fa-calendar-alt me-1"></i>{{$businesslatest->created_at->format('d-m-y')}}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach


                            @foreach($frontpolitics as $frontpolitic)
                            <div id="tab-3" class="tab-pane fade show p-0">
                                <div class="row g-4">
                                    <div class="col-lg-8">
                                        <div class="position-relative rounded overflow-hidden">
                                            <img src="{{('storage/news')}}/{{$frontpolitic->photo}}"
                                                class="img-zoomin img-fluid rounded w-100" alt="{{$frontpolitic->slug}}">
                                            <div class="position-absolute text-white px-4 py-2 bg-primary rounded"
                                                style="top: 20px; right: 20px;">
                                                Politics
                                            </div>
                                        </div>
                                        <div class="my-3">
                                            <a href="{{url('/')}}/{{$frontpolitic->slug}}"
                                                class="h4">{{$frontpolitic->title}}</a>
                                        </div>
                                        <p class="mt-4">{{$frontpolitic->description}}
                                        </p>
                                        <div class="d-flex justify-content-between">
                                            <a href="#" class="text-dark link-hover me-3"><i class="fa fa-clock"></i>
                                                {{$frontpolitic->created_at->format('d-m-y')}}</a>
                                            <a href="#" class="text-dark link-hover me-3"><i class="fa fa-eye"></i>
                                                {{$frontpolitic->view}}
                                                Views</a>
                                            <a href="#" class="text-dark link-hover me-3"><i
                                                    class="fa fa-comment-dots"></i> 05 Comment</a>
                                            <a href="#" class="text-dark link-hover"><i class="fa fa-arrow-up"></i> 1.5k
                                                Share</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="row g-4">

                                            @foreach($politicslatests as $politicslatest)
                                            <div class="col-12">
                                                <div class="row g-4 align-items-center">
                                                    <div class="col-5">
                                                        <div class="overflow-hidden rounded">
                                                            <img src="{{asset('storage/news')}}/{{$politicslatest->photo}}"
                                                                class="img-zoomin img-fluid rounded w-100" alt="{{$politicslatest->slug}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-7">
                                                        <div class="features-content d-flex flex-column">
                                                            <!--<p class="text-uppercase mb-2">{{$politicslatest->title}}-->
                                                            <!--</p>-->
                                                            <a href="{{url('/')}}/{{$politicslatest->slug}}"
                                                                class="h6">{{Str::limit($politicslatest->description, 50)}}</a>
                                                            <small class="text-body d-block"><i
                                                                    class="fas fa-calendar-alt me-1"></i>
                                                                {{$politicslatest->created_at->format('d-m-y')}}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach


                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach


                            @foreach($frontTechnologies as $frontTechnologie)
                            <div id="tab-4" class="tab-pane fade show p-0">
                                <div class="row g-4">
                                    <div class="col-lg-8">
                                        <div class="position-relative rounded overflow-hidden">
                                            <img src="{{asset('storage/news')}}/{{$frontTechnologie->photo}}"
                                                class="img-zoomin img-fluid rounded w-100" alt="{{$frontTechnologie->slug}}">
                                            <div class="position-absolute text-white px-4 py-2 bg-primary rounded"
                                                style="top: 20px; right: 20px;">
                                                Technology
                                            </div>
                                        </div>
                                        <div class="my-3">
                                            <a href="{{url('/')}}/{{$frontTechnologie->slug}}"
                                                class="h4">{{$frontTechnologie->title}}</a>
                                        </div>
                                        <p class="mt-4">{{$frontTechnologie->description}}
                                        </p>
                                        <div class="d-flex justify-content-between">
                                            <a href="#" class="text-dark link-hover me-3"><i class="fa fa-clock"></i>
                                                {{$frontTechnologie->created_at->format('d-m-y')}}</a>
                                            <a href="#" class="text-dark link-hover me-3"><i class="fa fa-eye"></i>
                                                {{$frontTechnologie->view}}
                                                Views</a>
                                            <a href="#" class="text-dark link-hover me-3"><i
                                                    class="fa fa-comment-dots"></i> 05 Comment</a>
                                            <a href="#" class="text-dark link-hover"><i class="fa fa-arrow-up"></i> 1.5k
                                                Share</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="row g-4">

                                            @foreach( $technologyLatests as $technologyLatest)
                                            <div class="col-12">
                                                <div class="row g-4 align-items-center">
                                                    <div class="col-5">
                                                        <div class="overflow-hidden rounded">
                                                            <img src="{{asset('storage/news')}}/{{$technologyLatest->photo}}"
                                                                class="img-zoomin img-fluid rounded w-100" alt="{{$technologyLatest->slug}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-7">
                                                        <div class="features-content d-flex flex-column">
                                                            <!--<p class="text-uppercase mb-2">{{$technologyLatest->title}}-->
                                                            <!--</p>-->
                                                            <a href="{{url('/')}}/{{$technologyLatest->slug}}"
                                                                class="h6">{{Str::limit($technologyLatest->description,50)}}</a>
                                                            <small class="text-body d-block"><i
                                                                    class="fas fa-calendar-alt me-1"></i>
                                                                {{$technologyLatest->created_at->format('d-m-y')}}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            @foreach($frontFashions as $frontFashion)
                            <div id="tab-5" class="tab-pane fade show p-0">
                                <div class="row g-4">
                                    <div class="col-lg-8">
                                        <div class="position-relative rounded overflow-hidden">
                                            <img src="{{asset('storage/news')}}/{{$frontFashion->photo}}"
                                                class="img-zoomin img-fluid rounded w-100" alt="{{$frontFashion->slug}}">
                                            <div class="position-absolute text-white px-4 py-2 bg-primary rounded"
                                                style="top: 20px; right: 20px;">
                                                Fashion
                                            </div>
                                        </div>
                                        <div class="my-3">
                                            <a href="{{url('/')}}/{{$frontFashion->slug}}"
                                                class="h4">{{$frontFashion->title}}</a>
                                        </div>
                                        <!--<p class="mt-4">{{$frontFashion->description}}-->
                                        <!--</p>-->
                                        <div class="d-flex justify-content-between">
                                            <a href="#" class="text-dark link-hover me-3"><i
                                                    class="fa fa-clock"></i>{{$frontFashion->created_at->format('d-m-y')}}</a>
                                            <a href="#" class="text-dark link-hover me-3"><i class="fa fa-eye"></i>
                                                {{$frontFashion->view}}
                                                Views</a>
                                            <a href="#" class="text-dark link-hover me-3"><i
                                                    class="fa fa-comment-dots"></i> 05 Comment</a>
                                            <a href="#" class="text-dark link-hover"><i class="fa fa-arrow-up"></i> 1.5k
                                                Share</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="row g-4">
                                            @foreach($fashionlatests as $fashionlatest)
                                            <div class="col-12">
                                                <div class="row g-4 align-items-center">
                                                    <div class="col-5">
                                                        <div class="overflow-hidden rounded">
                                                            <img src="{{asset('storage/news')}}/{{$fashionlatest->photo}}"
                                                                class="img-zoomin img-fluid rounded w-100" alt="{{$fashionlatest->slug}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-7">
                                                        <div class="features-content d-flex flex-column">
                                                            <p class="text-uppercase mb-2">{{$fashionlatest->title}}</p>
                                                            <a href="{{url('/')}}/{{$fashionlatest->slug}}"
                                                                class="h6">{{Str::limit($fashionlatest->description,50)}}</a>
                                                            <small class="text-body d-block"><i
                                                                    class="fas fa-calendar-alt me-1"></i>
                                                                {{$fashionlatest->created_at->format('d-m-y')}}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>
                        <div class="border-bottom mb-4">
                            <h2 class="my-4">Most Views News</h2>
                        </div>
                        <div class="whats-carousel owl-carousel">
                            @foreach($mostViews as $mostView)
                            <div class="latest-news-item">
                                <div class="bg-light rounded">
                                    <div class="rounded-top overflow-hidden">
                                        <img src="{{asset('storage/news')}}/{{$mostView->photo}}"
                                            class="img-zoomin img-fluid rounded-top w-100" alt="{{$mostView->slug}}">
                                    </div>
                                    <div class="d-flex flex-column p-4">
                                        <a href="{{url('/')}}/{{$mostView->slug}}"
                                            class="h4">{{Str::limit($mostView->description,50)}}</a>
                                        <div class="d-flex justify-content-between">
                                            <a href="#" class="small text-body link-hover">{{$mostView->title}}</a>
                                            <small class="text-body d-block"><i class="fas fa-calendar-alt me-1"></i>
                                                {{$mostView->created_at->format('d-m-y')}}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>

                        <div class="mt-5 lifestyle">
                            <div class="border-bottom mb-4">
                                <h1 class="mb-4">Life Style</h1>
                            </div>
                            <div class="row g-4">
                                @foreach($trendingfashions as $trendingfashion)
                                <div class="col-lg-6">
                                    <div class="lifestyle-item rounded">
                                        <img src="{{asset('storage/news')}}/{{$trendingfashion->photo}}"
                                            class="img-fluid w-100 rounded" alt="{{$trendingfashion->slug}}">
                                        <div class="lifestyle-content">
                                            <div class="mt-auto">
                                                <a href="{{url('/')}}/{{$trendingfashion->slug}}"
                                                    class="h4 text-white link-hover">{{Str::limit($trendingfashion->description,90)}}
                                                </a>
                                                <div class="d-flex justify-content-between mt-4">
                                                    <a href="#"
                                                        class="small text-white link-hover">{{$trendingfashion->title}}</a>
                                                    <small class="text-white d-block"><i
                                                            class="fas fa-calendar-alt me-1"></i>{{$trendingfashion->created_at->format('d-m-y')}}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-xl-3">


                        <div class="row g-4">
                            <div class="col-12">
                                <div class="p-3 rounded border">
                                    <h4 class="mb-4">Stay Connected</h4>
                                    <div class="row g-4">
                                        <div class="col-12">
                                            <!--<a href="#"-->
                                            <!--    class="w-100 rounded btn btn-primary d-flex align-items-center p-3 mb-2">-->
                                            <!--    <i-->
                                            <!--        class="fab fa-facebook-f btn btn-light btn-square rounded-circle me-3"></i>-->
                                            <!--    <span class="text-white"></span>-->
                                            <!--</a>-->
                                            <!--<a href="#"-->
                                            <!--    class="w-100 rounded btn btn-danger d-flex align-items-center p-3 mb-2">-->
                                            <!--    <i-->
                                            <!--        class="fab fa-twitter btn btn-light btn-square rounded-circle me-3"></i>-->
                                            <!--    <span class="text-white">Twitter</span>-->
                                            <!--</a>-->
                                            <!--<a href="#"-->
                                            <!--    class="w-100 rounded btn btn-warning d-flex align-items-center p-3 mb-2">-->
                                            <!--    <i-->
                                            <!--        class="fab fa-youtube btn btn-light btn-square rounded-circle me-3"></i>-->
                                            <!--    <span class="text-white">Youtube</span>-->
                                            <!--</a>-->
                                            <!--<a href="#"-->
                                            <!--    class="w-100 rounded btn btn-dark d-flex align-items-center p-3 mb-2">-->
                                            <!--    <i-->
                                            <!--        class="fab fa-instagram btn btn-light btn-square rounded-circle me-3"></i>-->
                                            <!--    <span class="text-white">Instagram</span>-->
                                            <!--</a>-->
                                            <!--<a href="#"-->
                                            <!--    class="w-100 rounded btn btn-secondary d-flex align-items-center p-3 mb-2">-->
                                            <!--    <i class="bi-cloud btn btn-light btn-square rounded-circle me-3"></i>-->
                                            <!--    <span class="text-white">Cloud</span>-->
                                            <!--</a>-->
                                            <!--<a href="#"-->
                                            <!--    class="w-100 rounded btn btn-warning d-flex align-items-center p-3 mb-4">-->
                                            <!--    <i-->
                                            <!--        class="fab fa-dribbble btn btn-light btn-square rounded-circle me-3"></i>-->
                                            <!--    <span class="text-white">Dribble</span>-->
                                            <!--</a>-->
                                        </div>
                                    </div>
                                    <h4 class="my-4">Popular News</h4>
                                    <div class="row g-4">

                                        @foreach($NewsCategories as $NewsCategory)
                                        <div class="col-12">
                                            <div class="row g-4 align-items-center features-item">
                                                <div class="col-4">
                                                    <div class="rounded-circle position-relative">
                                                        <div class="overflow-hidden rounded-circle">
                                                            <img src="{{asset('storage/news')}}/{{$NewsCategory->photo}}"
                                                                class="img-zoomin img-fluid rounded-circle w-100"
                                                                alt="">
                                                        </div>
                                                        <span
                                                            class="rounded-circle border border-2 border-white bg-primary btn-sm-square text-white position-absolute"
                                                            style="top: 10%; right: -10px;">{{$NewsCategory->id }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-8">
                                                    <div class="features-content d-flex flex-column">
                                                        <p class="text-uppercase mb-2"></p>
                                                        <a href="{{url('all-news')}}/{{$NewsCategory->id}}" class="h6">
                                                            {{$NewsCategory->name }}
                                                        </a>
                                                        <small class="text-body d-block"><i
                                                                class="fas fa-calendar-alt me-1"></i>
                                                            {{$NewsCategory->created_at}}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach

                                        <div class="col-lg-12">
                                            <a href="#"
                                                class="link-hover btn border border-primary rounded-pill text-dark w-100 py-3 mb-4">View
                                                More</a>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="border-bottom my-3 pb-3">
                                                <h4 class="mb-0">Trending Tags</h4>
                                            </div>
                                            <ul class="nav nav-pills d-inline-flex text-center mb-4">
                                                <li class="nav-item mb-3">
                                                    <a class="d-flex py-2 bg-light rounded-pill me-2" href="#">
                                                        <span class="text-dark link-hover"
                                                            style="width: 90px;">Lifestyle</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item mb-3">
                                                    <a class="d-flex py-2 bg-light rounded-pill me-2" href="#">
                                                        <span class="text-dark link-hover"
                                                            style="width: 90px;">Sports</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item mb-3">
                                                    <a class="d-flex py-2 bg-light rounded-pill me-2" href="#">
                                                        <span class="text-dark link-hover"
                                                            style="width: 90px;">Politics</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item mb-3">
                                                    <a class="d-flex py-2 bg-light rounded-pill me-2" href="#">
                                                        <span class="text-dark link-hover"
                                                            style="width: 90px;">Magazine</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item mb-3">
                                                    <a class="d-flex py-2 bg-light rounded-pill me-2" href="#">
                                                        <span class="text-dark link-hover"
                                                            style="width: 90px;">Game</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item mb-3">
                                                    <a class="d-flex py-2 bg-light rounded-pill me-2" href="#">
                                                        <span class="text-dark link-hover"
                                                            style="width: 90px;">Movie</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item mb-3">
                                                    <a class="d-flex py-2 bg-light rounded-pill me-2" href="#">
                                                        <span class="text-dark link-hover"
                                                            style="width: 90px;">Travel</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item mb-3">
                                                    <a class="d-flex py-2 bg-light rounded-pill me-2" href="#">
                                                        <span class="text-dark link-hover"
                                                            style="width: 90px;">World</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="position-relative banner-2">
                                                <img src="{{asset('Newsers-1.0.0/img/banner-2.jpg')}}"
                                                    class="img-fluid w-100 rounded" alt="">
                                                <div class="text-center banner-content-2">
                                                    <h6 class="mb-2">The Most Populer</h6>
                                                    <p class="text-white mb-2">News & Magazine WP Theme</p>
                                                    <a href="#" class="btn btn-primary text-white px-4">Shop Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Most Populer News End -->



    <center><a href="">
            <h1>The Prayagraj</h1>
        </a></center>
    <!-- Latest Place News Start -->
    <div class="container-fluid latest-news py-5" style="margin-top: -40px;">
        <div class="container py-5">
            <h2 class="mb-4">The Places</h2>
            <div class="latest-news-carousel owl-carousel">
                @foreach($places as $place)
                <div class="latest-news-item">
                    <div class="bg-light rounded">
                        <div class="rounded-top overflow-hidden">
                            <img class="fixx_img" src="{{asset('storage/place')}}/{{$place->photo}}"
                                class="img-zoomin img-fluid rounded-top w-100" alt="{{$place->slug}}">
                        </div>
                        <div class="d-flex flex-column p-4">
                            <a href="{{url('place/details')}}/{{$place->slug}}"
                                class="h4">{{Str::limit($place->about,60)}}</a>
                            <div class="d-flex justify-content-between">
                                <a href="{{url('place/details')}}/{{$place->slug}}" class="small text-body link-hover">{{$place->name}}</a>
                                <small class="text-body d-block"><i
                                        class="fas fa-calendar-alt me-1"></i>{{$place->created_at}}</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Latest Place News End -->

    <!-- Latest  School Start -->
    <div class="container-fluid latest-news py-5" style="margin-top: -40px;">
        <div class="container py-5">
            <h2 class="mb-4">The Schools</h2>
            <div class="latest-news-carousel owl-carousel">
                @foreach($schools as $school)
                <div class="latest-news-item">
                    <div class="bg-light rounded">
                        <div class="rounded-top overflow-hidden">
                            <img class="fixx_img" src="{{asset('storage/school')}}/{{$school->photo}}"
                                class="img-zoomin img-fluid rounded-top w-100" alt="{{$school->slug}}">
                        </div>
                        <div class="d-flex flex-column p-4">
                            <a href="{{url('all-school')}}/{{$school->slug}}"
                                class="h4">{{Str::limit($school->about,60)}}</a>
                            <div class="d-flex justify-content-between">
                                <a href="{{url('all-school')}}/{{$school->slug}}" class="small text-body link-hover">{{$school->name}}</a>
                                <small class="text-body d-block"><i
                                        class="fas fa-calendar-alt me-1"></i>{{$school->created_at}}</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Latest School News End -->

    <div class="div mb-5">
        <center><a class="btn btn-danger btn-sm" href="{{url('/')}}">EXPLORE PRAYAGRAJ</a></center>
    </div>






    <!-- container for add -->
    <div class="container border">

    </div>
    <!-- container for add -->

    <!-- Footer Start -->
    <x-news-footer />
    <!-- Footer End -->


    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>The
                            Prayagraj</a>, All right reserved.</span>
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