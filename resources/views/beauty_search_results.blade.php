<!DOCTYPE html>
  <html lang="zxx">

  <head>
      @include('links')



  </head>

  <body style="background-color:#F7F7F7;">
    
      <x-header />






      <!-- header start -->
      <div class="div">
     <x-header/> 
        <img src="{{asset('master/img/blog/details/blog-hero.jpg')}}" alt="">
    </div>
   <!-- header end -->


    <!--Advertisement-->
    
    <span class="container">
        <center>
            <div class="ad-container">
                <script type="text/javascript">
                    atOptions = {
                        'key': '827a8ac64ff8a46c7d5b982cd3a48464',
                        'format': 'iframe',
                        'height': 90,
                        'width': 728,
                        'params': {}
                    };
                </script>
                <script type="text/javascript" src="//www.topcreativeformat.com/827a8ac64ff8a46c7d5b982cd3a48464/invoke.js"></script>
            </div>
        </center>
    </span>
       <!--Advertisement-->
  
      <!-- Most Search  beauty Section Begin -->
      <section class="most-search spad">
        <div class="container" style="margin-top:-100px;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>MUA</h2>
                        <p>"MUA, or Makeup Artist, is the beauty magician at our parlour. Transforming faces, enhancing
                            beauty, and creating stunning looks for every occasion."</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!-- <div class="most__search__tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">
                                    <span class="flaticon-039-fork"></span>
                                    Restaurent
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">
                                    <span class="flaticon-030-kebab"></span>
                                    Shopping
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-3" role="tab">
                                    <span class="flaticon-032-food-truck"></span>
                                    Travel
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-4" role="tab">
                                    <span class="flaticon-017-croissant"></span>
                                    Beauty
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-5" role="tab">
                                    <span class="flaticon-038-take-away"></span>
                                    Event
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-6" role="tab">
                                    <span class="flaticon-031-delivery"></span>
                                    Rental
                                </a>
                            </li>
                        </ul>
                    </div> -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="tabs-1" role="tabpanel">
                            <div class="row">
                                @foreach($results as $result)
                                <a href="{{url('beauty')}}/{{$result->slug}}">
                                <div class="col-lg-4 col-md-6">
                                    <div class="listing__item">
                                        <div class="listing__item__pic set-bg"
                                            data-setbg="{{asset('storage/beauty')}}/{{$result->photo}}">
                                            <!-- <img src="{{asset('master/img/listing/list_icon-5.png')}}" alt=""> -->
                                            <div class="listing__item__pic__tag hot_deal">{{$result->rating}}</div>
                                            <!-- <div class="listing__item__pic__btns">
                                                <a href="#"><span class="icon_zoom-in_alt"></span></a>
                                                <a href="#"><span class="icon_heart_alt"></span></a>
                                            </div> -->
                                        </div>
                                        <div class="listing__item__text">
                                            <div class="listing__item__text__inside">
                                                <h5>{{$result->name}}</h5>
                                                <div class="listing__item__text__rating">
                                                    <!-- <div class="listing__item__rating__star">
                                                    {{$result->rating}} <span class="icon_star"></span>

                                                    </div> -->

                                                </div>
                                                <ul>
                                                    <li><span class="fa-solid fa-location-dot"></span>{{$result->area}}
                                                    </li>
                                                    <li><span class="fa-regular fa-clock"></span>Open:
                                                        {{$result->open}}am & close: {{$result->close}}pm</li>
                                                    <li><span
                                                            class="fa-regular fa-calendar-days"></span>{{$result->years}}
                                                        year's</li>
                                                    <li><span class="fa-solid fa-phone"></span>{{$result->contact}}</li>
                                                    <li><span class="fa-solid fa-globe"></span>{{$result->website}}</li>

                                                </ul>
                                            </div>
                                            <div class="listing__item__text__info">
                                                <!-- <div class="listing__item__text__info__left">
                                                    <img src="{{asset('master/img/listing/list_small_icon-4.png')}}" alt="">
                                                    <span>Shopping</span>
                                                </div> -->
                                                <div class="listing__item__text__info__right"><a class="text-dark"
                                                        href="{{url('beauty')}}/{{$result->slug}}">View
                                                        Details</a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </a>
                                @endforeach
                            </div>
                        </div>


                        
                    </div>
                    <center><a class="btn btn-danger" href="{{url('fetch-beauty')}}">View more</a></center>
                </div>
            </div>
        </div>
    </section>
    <!-- Most Search  beauty
      Section End -->



























      <x-footer />

      @include('scripts')
  </body>

  </html>