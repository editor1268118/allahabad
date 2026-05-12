<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Prayagraj tourist places such as khushro Bagh, Arail Ghat, Triveni Sangam, Akbar Fort Prayagraj">
    <meta name="keywords" content="Tourist Place, Prayagraj, Allahabad, Triveni Sangam">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$kumbh->name}}</title>
   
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
<meta name="keywords" content="Maha Kumbh helicopter service tickets online booking,Laser Show Prayag Yamuna Riverfront 2025,DOME CITY Maha Kumbh Prayagraj,Uttar Pradesh Darshan Mandapam Prayagraj,Boating rides during Kumbh Mela Prayagraj,Ganga Pavilion at Maha Kumbh 2025,Sanskriti Kala Kumbh Prayagraj,Rashtriya Gandhi Shilp Bazaar 2025,Vrindavan Chandrodaya Mandir camp site 2025">
</head>

<body>
  
  

    <!-- Header Section Begin -->
    <x-header />
    <!-- Header Section End -->

    <!-- Listing Section Begin -->
    <section class="listing-hero set-bg" data-setbg="{{asset('storage/kumbh')}}/{{$kumbh->banner}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__hero__option">
                        <!-- <div class="listing__hero__icon">
                            <img src="{{asset('master/img/listing/details/ld-icon.png')}}" alt="">
                        </div> -->
                        <div class="listing__hero__text">
                            <h1 class="text-white">{{$kumbh->name}}</h1>
                            <div class="listing__hero__widget">
                                <div class="listing__hero__widget__rating">
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star-half_alt"></span>
                                </div>
                                <div>{{$kumbh->rating}}</div>
                            </div>
                            <p><span class="icon_pin_alt"></span> {{$kumbh->area}}</p>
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
                                        src="{{asset('storage/kumbh')}}/{{$kumbh->photo1}}" alt="{{$kumbh->name}}" id="bigimg">
                                    <!--<span><i class="fa fa-camera"></i> 170 Image</span>-->
                                </div>
                                <div class="listing__details__gallery__slider owl-carousel">
                                      <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/kumbh')}}/{{$kumbh->photo1}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo2}}')">
                                <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/kumbh')}}/{{$kumbh->photo2}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo2}}')">
                                        <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/kumbh')}}/{{$kumbh->photo3}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo3}}')">
                                        <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/kumbh')}}/{{$kumbh->photo4}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo4}}')">
                                        <img class="listing__details__gallery__item__large ratio-img"
                                        src="{{asset('storage/kumbh')}}/{{$kumbh->photo5}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo5}}')">
                                </div>
                            </div>
                     </div>
                            <h4>Overview</h4>
                            <p>{!!$kumbh->description!!}</p>
                        </div>
                     <!--   <div class="listing__details__gallery">-->
                     <!--       <h4>Gallery</h4>-->
                     <!--       <div class="listing__details__gallery__pic">-->
                     <!--           <div class="listing__details__gallery__item">-->
                     <!--               <img class="listing__details__gallery__item__large"-->
                     <!--                   src="{{asset('storage/kumbh')}}/{{$kumbh->photo}}" alt="{{$kumbh->name}}" id="bigimg">-->
                                    <!--<span><i class="fa fa-camera"></i> 170 Image</span>-->
                     <!--           </div>-->
                     <!--           <div class="listing__details__gallery__slider owl-carousel">-->
                     <!--                 <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/kumbh')}}/{{$kumbh->photo}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo2}}')">-->
                     <!--           <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/kumbh')}}/{{$kumbh->photo2}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo2}}')">-->
                     <!--                   <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/kumbh')}}/{{$kumbh->photo3}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo3}}')">-->
                     <!--                   <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/kumbh')}}/{{$kumbh->photo4}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo4}}')">-->
                     <!--                   <img class="listing__details__gallery__item__large ratio-img"-->
                     <!--                   src="{{asset('storage/kumbh')}}/{{$kumbh->photo5}}" alt="{{$kumbh->name}}" onclick="$('#bigimg').attr('src','{{asset('storage/kumbh')}}/{{$kumbh->photo5}}')">-->
                     <!--           </div>-->
                     <!--       </div>-->
                     <!--</div>-->
                     
                    
                     <hr>
                     <!--youtube video-->
                    @if($kumbh->video)
                         <div class="container">
                             <div class="video-responsive">
                                 <iframe src="https://www.youtube.com/embed/{{$kumbh->video}}?autoplay=1&mute=1"
                                     frameborder="0" allowfullscreen></iframe>
                             </div>
                         </div>
                           @else
                            <div class="container" style="display:none">
                                <div class="video-responsive">
                                    <!-- kumbhholder for when no video is present -->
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
                               <!--<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31548.065394832736!2d81.82812727295555!3d25.43580168385681!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398fb825d6ce3dd3%3A0x16b35c63358e3a45!2sPrayagraj%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1641956401235!5m2!1sen!2sin" width="600" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>-->
                                            {!!$kumbh->map!!}
                                <img src="{{asset('master/img/listing/details/map-icon.png')}}" alt="">
                            </div>
                            <div class="listing__sidebar__contact__text" style="margin-top:260px;">
                                <h4>Contacts</h4>
                                <ul>
                                    <li><span class="icon_pin_alt"></span> {{$kumbh->area}}</li>
                                     <li><span class="fa-regular fa-clock"></span>Open:
                                                            {{$kumbh->open}}am & close: {{$kumbh->close}}pm</li>
                                                        <li><span class="fa-regular fa-calendar-days"></span>Website:
                                                            {{$kumbh->website}}</li>
                                                        <li><span class="fa-brands fa-page4"></span>Email:
                                                            {{$kumbh->email}}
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
                                <li>Monday <span>{{$kumbh->open}} AM - {{$kumbh->close}} PM</span></li>
                                <li>Tuesday <span>{{$kumbh->open}} AM - {{$kumbh->close}} PM</span></li>
                                <li>Wednesday <span>{{$kumbh->open}} AM - {{$kumbh->close}} PM</span></li>
                                <li>Thursday <span>{{$kumbh->open}} AM - {{$kumbh->close}} PM</span></li>
                                 <li>Friday <span>{{$kumbh->open}} AM - {{$kumbh->close}} PM</span></li>
                                <li>Saturday <span>{{$kumbh->open}} AM - {{$kumbh->close}} PM</span></li>
                                 <li>Sunday <span>{{$kumbh->open}} AM - {{$kumbh->close}} PM</span></li>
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
                                    <p>{{$kumbh->airport}}</p>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="{{asset('master/railroad.png')}}" style="width: 200px;" alt=""></td>
                                <td>
                                    <h4><b>By Train</b></h4>
                                    <p>{{$kumbh->railway}}
                                    </p>
                                </td>
                            </tr>
                            <tr>

                                <td><img src="{{asset('master/public-transport.png')}}" style="width: 200px;" alt=""></td>
                                <td><b>
                                        <h4><b>By Road</b></h4>
                                    </b>
                                    <p>{{$kumbh->bus}}</p>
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