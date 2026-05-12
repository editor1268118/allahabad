<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Prayagraj tourist places such as khushro Bagh, Arail Ghat, Triveni Sangam, Akbar Fort Prayagraj">
    <meta name="keywords" content="Tourist Place, Prayagraj, Allahabad, Triveni Sangam">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$place->name}}</title>
   
    @include('links')
    
    <style>
   .ratio-img {
    aspect-ratio: 3 / 2;
}

.video-responsive {
        position: relative;
        overflow: hidden;
        padding-top: 60.25%;
        /* 16:9 Aspect Ratio */
    }

    .video-responsive iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    </style>
    <script id="aclib" type="text/javascript" src="//acscdn.com/script/aclib.js"></script>
<meta name="keywords" content="allahabad,prayagraj,Mahakumbh Mela 2025,Kumbh Mela Prayagraj,Holy dip in the Ganges,How to reach Kumbh Mela Prayagraj,Kumbh Mela 2025 Dates,Largest Religious Gathering in the World,Mahakumbh Mela Travel Guide,Kumbh Mela Global Impact,Largest Religious Gathering in the World,Spiritual Awakening at Kumbh,Triveni Sangam Holy Dip">
</head>

<body>
  
  

    <!-- Header Section Begin -->
    <x-header />
    <!-- Header Section End -->
    

    <!-- Listing Section Begin -->
    <section class="listing-hero set-bg" data-setbg="{{asset('storage/place')}}/{{$place->banner}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__hero__option">
                        <!-- <div class="listing__hero__icon">
                            <img src="{{asset('master/img/listing/details/ld-icon.png')}}" alt="">
                        </div> -->
                        <div class="listing__hero__text">
                            <h1 class="text-white">{{$place->name}}</h1>
                            <div class="listing__hero__widget">
                                <div class="listing__hero__widget__rating">
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star-half_alt"></span>
                                </div>
                                <div>{{$place->rating}}</div>
                            </div>
                            <p><span class="icon_pin_alt"></span> {{$place->area}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="listing__hero__btns">
                        <!-- <a href="#" class="primary-btn share-btn"><i class="fa fa-mail-reply"></i> Share</a> -->
                        <!-- <a href="#" class="primary-btn"><i class="fa fa-bookmark"></i> Bookmark</a> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Listing Section End -->
    
    
     
    

     
   

    <!-- Listing Details Section Begin -->
    <section class="listing-details spad" style="margin-top:-70px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__details__text">
                        <div class="listing__details__about">
                                  
    <div class="listing__details__gallery">
                            <h4>Gallery</h4>
                            <div class="listing__details__gallery__pic">
                                <div class="listing__details__gallery__item">
                                    <img class="listing__details__gallery__item__large"
                                        src="{{asset('storage/place')}}/{{$place->photo}}" alt="{{$place->name}}" id="bigimg">
                                    <!--<span><i class="fa fa-camera"></i> 170 Image</span>-->
                                </div>
                                <div class="listing__details__gallery__slider owl-carousel">
                                      <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/place')}}/{{$place->photo}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo2}}')">
                                <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/place')}}/{{$place->photo2}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo2}}')">
                                        <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/place')}}/{{$place->photo3}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo3}}')">
                                        <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/place')}}/{{$place->photo4}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo4}}')">
                                        <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/place')}}/{{$place->photo5}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo5}}')">
                                </div>
                            </div>
                     </div>
                    <!--google adsense 2025-->
                        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3421730213118812"
     crossorigin="anonymous"></script>
<ins class="adsbygoogle"
     style="display:block"
     data-ad-format="fluid"
     data-ad-layout-key="-fb+5w+4e-db+86"
     data-ad-client="ca-pub-3421730213118812"
     data-ad-slot="1534079145"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
                            <h4>Overview</h4>
                            <p>{!!$place->about!!}</p>
                        </div>
                     <!--   <div class="listing__details__gallery">-->
                     <!--       <h4>Gallery</h4>-->
                     <!--       <div class="listing__details__gallery__pic">-->
                     <!--           <div class="listing__details__gallery__item">-->
                     <!--               <img class="listing__details__gallery__item__large"-->
                     <!--                   src="{{asset('storage/place')}}/{{$place->photo}}" alt="{{$place->name}}" id="bigimg">-->
                                    <!--<span><i class="fa fa-camera"></i> 170 Image</span>-->
                     <!--           </div>-->
                     <!--           <div class="listing__details__gallery__slider owl-carousel">-->
                     <!--                 <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/place')}}/{{$place->photo}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo2}}')">-->
                     <!--           <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/place')}}/{{$place->photo2}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo2}}')">-->
                     <!--                   <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/place')}}/{{$place->photo3}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo3}}')">-->
                     <!--                   <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/place')}}/{{$place->photo4}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo4}}')">-->
                     <!--                   <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/place')}}/{{$place->photo5}}" alt="{{$place->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/place')}}/{{$place->photo5}}')">-->
                     <!--           </div>-->
                     <!--       </div>-->
                     <!--</div>-->
                     
                    
                     <hr>
                     <!--youtube video-->
                    @if($place->video)
                         <div class="container">
                             <div class="video-responsive">
                                 <iframe src="https://www.youtube.com/embed/{{$place->video}}?autoplay=1&mute=1"
                                     frameborder="0" allowfullscreen></iframe>
                             </div>
                         </div>
                           @else
                            <div class="container" style="display:none">
                                <div class="video-responsive">
                                    <!-- Placeholder for when no video is present -->
                                </div>
                            </div>
                   @endif
                           
                      <!--youtube video-->
                    
                    
                     <div>
                </div>
            </div>
                    </div>
                
                <div class="col-lg-4">
                    <div class="listing__sidebar">
                        <div class="listing__sidebar__contact">
                            <div class="listing__sidebar__contact__map">
                                 {!! $place->map !!}
                                 <img src="{{asset('master/img/listing/details/map-icon.png')}}" alt="">
                            </div>
                           
                            <div class="listing__sidebar__contact__text" style="margin-top:250px;">
                                <h4>Contacts</h4>
                                <ul>
                                    <li><span class="icon_pin_alt"></span> {{$place->area}}</li>
                                     <li><span class="fa-regular fa-clock"></span>Open:
                                                            {{$place->open}}am & close: {{$place->close}}pm</li>
                                                        <li><span class="fa-regular fa-calendar-days"></span>Establish:
                                                            {{$place->establish}}</li>
                                                        <li><span class="fa-brands fa-page4"></span>Type:
                                                            {{$place->type}}
                                                        </li>
                                    <!--<li><span class="icon_phone"></span> 9765456789 </li>-->
                                    <!--<li><span class="icon_mail_alt"></span> Info.colorlib@gmail.com</li>-->
                                    <!--<li><span class="icon_globe-2"></span> https://colorlib.com</li>-->
                                </ul>
                                <div class="listing__sidebar__contact__social">
                              
                            </div>
                        </div>
                        <div class="listing__sidebar__working__hours">
                            <h4 class="">Working Hours</h4>
                            <ul>
                                <li>Monday <span>{{$place->open}} AM - {{$place->close}} PM</span></li>
                                <li>Tuesday <span>{{$place->open}} AM - {{$place->close}} PM</span></li>
                                <li>Wednesday <span>{{$place->open}} AM - {{$place->close}} PM</span></li>
                                <li>Thursday <span>{{$place->open}} AM - {{$place->close}} PM</span></li>
                                 <li>Friday <span>{{$place->open}} AM - {{$place->close}} PM</span></li>
                                <li>Saturday <span>{{$place->open}} AM - {{$place->close}} PM</span></li>
                                 <li>Sunday <span>{{$place->open}} AM - {{$place->close}} PM</span></li>
                            </ul>
                        </div>
                        
                          <!--how to reach start-->
                          
                           <div class="container mt-5 shadow p-4">
                       <table class="table  table-hover">
                            <h4 class=""><b>How to Reach :</b></h4>
                            <tr>
                                <td><img src="{{asset('master/plane.png')}}" style="width: 200px;" alt=""></td>
                                <td>
                                    <h4><b>By Air</b></h4>
                                    <p>{{$place->how_to_reach_air}}</p>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="{{asset('master/railroad.png')}}" style="width: 200px;" alt=""></td>
                                <td>
                                    <h4><b>By Train</b></h4>
                                    <p>{{$place->how_to_reach_train}}
                                    </p>
                                </td>
                            </tr>
                            <tr>

                                <td><img src="{{asset('master/public-transport.png')}}" style="width: 200px;" alt=""></td>
                                <td><b>
                                        <h4><b>By Road</b></h4>
                                    </b>
                                    <p>{{$place->how_to_reach_bus}}</p>
                                </td>
                            </tr>
                        </table>
                       </div>
                        
                            <!--how to reach end-->
                    </div>
                    <hr>
                    <!--Ads-->
                                   
                   <!--Ads-->
                </div>
            </div>
        </div>
    </section>
    <!-- Listing Details Section End -->
    
    
  
    
 

    <x-footer />
    <!-- Footer Section End -->

  

    @include('scripts')
</body>

</html>