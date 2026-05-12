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
    
    <span class="container mt-5">
        <center>
            <div class="ad-container">
                  
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4955139289684359"
     crossorigin="anonymous"></script>
<!-- thepryj_display -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4955139289684359"
     data-ad-slot="3587304172"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>

            </div>
        </center>
    </span>


       <!--Advertisement-->
  
    <!-- Most Search hospital Section Begin -->
    <section class="most-search spad">
        <div class="container" style="margin-top:-100px;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Peace to all who enter here </h2>
                        <p> "Welcome to a haven of tranquility. Peace to all who enter here, where serenity and comfort
                            embrace every visitor."</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                   
                    <div class="tab-content">
                        <div class="tab-pane active" id="tabs-1" role="tabpanel">
                            <div class="row">
                                @foreach($results as $result)
                                <a href="{{url('hospital')}}/{{$result->slug}}">
                                    <div class="col-lg-4 col-md-6">
                                    <div class="listing__item">
                                        <div class="listing__item__pic set-bg"
                                            data-setbg="{{asset('storage/hospital')}}/{{$result->photo}}">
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
                                                    <li><span
                                                            class="fa-solid fa-location-dot"></span>{{$result->area}}
                                                    </li>
                                                    <li><span class="fa-regular fa-clock"></span>Open:
                                                        {{$result->open}}am & close: {{$result->close}}pm</li>
                                                    <li><span class="fa-solid fa-globe"></span>{{$result->website}}
                                                    </li>
                                                    <li><span class="fa-solid fa-phone"></span>{{$result->contact}}
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="listing__item__text__info">
                                                <!-- <div class="listing__item__text__info__left">
                                                    <img src="{{asset('master/img/listing/list_small_icon-4.png')}}" alt="">
                                                    <span>Shopping</span>
                                                </div> -->
                                                <div class="listing__item__text__info__right"><a class="text-dark"
                                                        href="{{url('hospital')}}/{{$result->slug}}">View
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
                    <center><a class="btn btn-danger" href="{{url('fetch-hospital')}}">View More</a></center>
                </div>
            </div>
        </div>
    </section>
    <!-- Most Search   hospital  Section End -->



























      <x-footer />

      @include('scripts')
  </body>

  </html>