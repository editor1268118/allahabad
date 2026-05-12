<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('links')



</head>

<body style="background-color:#F7F7F7;">
  
    <x-header />






 <!-- header start -->
 <div class="div">
        <x-header />
        <img src="{{asset('master/img/blog/details/blog-hero.jpg')}}" alt="">
    </div>
    <!-- header end -->
    
    
   <!--Advertisement-->
    
    <span class="container">
        <center>
            <div class="ad-container">
               <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3421730213118812"
     crossorigin="anonymous"></script>
<ins class="adsbygoogle"
     style="display:block; text-align:center;"
     data-ad-layout="in-article"
     data-ad-format="fluid"
     data-ad-client="ca-pub-3421730213118812"
     data-ad-slot="7898816137"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
            </div>
        </center>
    </span>
       <!--Advertisement-->


    <!-- Most Search place Section Begin -->
    <section class="most-search spad">
        <div class="container" style="margin-top:-100px;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Beauty of prayagraj</h2>
                        <p>"Prayagraj's beauty lies in its sacred confluence of rivers, historic monuments, and vibrant
                            cultural heritage, creating a mesmerizing, spiritual allure."</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                   
                    <div class="tab-content">
                        <div class="tab-pane active" id="tabs-1" role="tabpanel">
                            <div class="row">
                                @foreach($results as $result)
                               <a href="{{url('tourist-place')}}/{{$result->slug}}">
                               <div class="col-lg-4 col-md-6">
                                    <div class="listing__item">
                                        <div class="listing__item__pic set-bg"
                                            data-setbg="{{asset('storage/place')}}/{{$result->photo}}">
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
                                                    <li><span class="fa-regular fa-calendar-days"></span>Establish:
                                                        {{$result->establish}}</li>
                                                    <li><span class="fa-brands fa-page4"></span>Type: {{$result->type}}
                                                    </li>
                                                    <!--<li><span class="fa-solid fa-phone"></span> (+12) 345-678-910</li>-->
                                                </ul>
                                            </div>
                                            <div class="listing__item__text__info">
                                                <!-- <div class="listing__item__text__info__left">
                                                    <img src="{{asset('master/img/listing/list_small_icon-4.png')}}" alt="">
                                                    <span>Shopping</span>
                                                </div> -->
                                                <div class="listing__item__text__info__right"><a class="text-dark"
                                                        href="{{url('tourist-place')}}/{{$result->slug}}">View details</a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               </a>
                                @endforeach
                            </div>
                        </div>




                    </div>
                    <!--<center><a class="btn btn-danger" href="{{url('fetch-place')}}">View more</a></center>-->
                </div>

            </div>
        </div>
    </section>
    <!-- Most Search   place  Section End -->


























    <x-footer />

    @include('scripts')
</body>

</html>