<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Directing Template">
    <meta name="keywords" content="Directing, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$hotel->name}}</title>
    
    <style>
       .img-ration{
          aspect-ration : 3/2 
       }
    </style>

    @include('links')
    <meta name="keywords" content="prayagraj,allahabad,Hotels near Mahakumbh Mela Prayagraj,Best hotels in Prayagraj for Mahakumbh,Luxury accommodations near Sangam Prayagraj,Budget-friendly hotels for Mahakumbh Mela,Book hotels online for Mahakumbh Mela 2025,Family hotels near Triveni Sangam,Affordable hotels for pilgrims during Mahakumbh,Top-rated hotels near Sangam for Mahakumbh,Stay options for Mahakumbh Mela in Allahabad,Dharamshalas and hotels near Mahakumbh Prayagraj">
</head>

<body>
   

    <!-- Header Section Begin -->
    <x-header />
    <!-- Header Section End -->

    <!-- Listing Section Begin -->
    <section class="listing-hero set-bg" data-setbg="{{asset('storage/hotel')}}/{{$hotel->banner}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__hero__option">
                        <!-- <div class="listing__hero__icon">
                            <img src="{{asset('master/img/listing/details/ld-icon.png')}}" alt="">
                        </div> -->
                        <div class="listing__hero__text">
                            <h1 class="text-white">{{$hotel->name}}</h1>
                            <div class="listing__hero__widget">
                                <div class="listing__hero__widget__rating">
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star-half_alt"></span>
                                </div>
                                <div>{{$hotel->rating}}</div>
                            </div>
                            <p><span class="icon_pin_alt"></span>{{$hotel->area}}</p>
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
    <section class="listing-details spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__details__text">
                        <div class="listing__details__about">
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
                            <p>{{$hotel->about}}</p>
                        </div>
                        <div class="listing__details__gallery">
                            <h4>Gallery</h4>
                            <div class="listing__details__gallery__pic">
                                <div class="listing__details__gallery__item">
                                    <img class="listing__details__gallery__item__large"
                                        src="{{asset('storage/hotel')}}/{{$hotel->photo}}" alt="" id="bigImg">
                                    <!--<span><i class="fa fa-camera"></i> 170 Image</span>-->
                                </div>
                                <div class="listing__details__gallery__slider owl-carousel">
                                    <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/hotel')}}/{{$hotel->photo2}}" alt="" onclick="$('#bigImg').attr('src','{{asset('storage/hotel')}}/{{$hotel->photo2}}')">
                                    <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/hotel')}}/{{$hotel->photo3}}" alt="" onclick="$('#bigImg').attr('src','{{asset('storage/hotel')}}/{{$hotel->photo3}}')">
                                    <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/hotel')}}/{{$hotel->photo4}}" alt="" onclick="$('#bigImg').attr('src','{{asset('storage/hotel')}}/{{$hotel->photo4}}')">
                                    <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/hotel')}}/{{$hotel->photo5}}" alt="" onclick="$('#bigImg').attr('src','{{asset('storage/hotel')}}/{{$hotel->photo5}}')">
                                </div>
                            </div>
                        </div>
                        <div class="listing__details__amenities">
                            <h4>Amenities</h4>
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-6">
                                    <div class="listing__details__amenities__item">
                                        <img src="{{asset('master/img/listing/details/amenities/ame-1.png')}}" alt="">
                                        <h6>Accept Credit Card</h6>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-6">
                                    <div class="listing__details__amenities__item">
                                        <img src="{{asset('master/img/listing/details/amenities/ame-2.png')}}" alt="">
                                        <h6>Free Wifi</h6>
                                    </div>
                                </div>
                                <!--<div class="col-lg-3 col-md-3 col-6">-->
                                <!--    <div class="listing__details__amenities__item">-->
                                <!--        <img src="{{asset('master/img/listing/details/amenities/ame-3.png')}}" alt="">-->
                                <!--        <h6>Smoking Area</h6>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="col-lg-3 col-md-3 col-6">
                                    <div class="listing__details__amenities__item">
                                        <img src="{{asset('master/img/listing/details/amenities/ame-4.png')}}" alt="">
                                        <h6>Free Parking</h6>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-6">
                                    <div class="listing__details__amenities__item">
                                        <img src="{{asset('master/img/listing/details/amenities/ame-5.png')}}" alt="">
                                        <h6>Family Friendly</h6>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-6">
                                    <div class="listing__details__amenities__item">
                                        <img src="{{asset('master/img/listing/details/amenities/ame-6.png')}}" alt="">
                                        <h6>Coffee</h6>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-6">
                                    <div class="listing__details__amenities__item">
                                        <img src="{{asset('master/img/listing/details/amenities/ame-7.png')}}" alt="">
                                        <h6>Massage</h6>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-6">
                                    <div class="listing__details__amenities__item">
                                        <img src="{{asset('master/img/listing/details/amenities/ame-8.png')}}" alt="">
                                        <h6>Coupons</h6>
                                    </div>
                                </div>
                                 <!--Advertisement-->
    
    <div class="container">
       <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4955139289684359"
     crossorigin="anonymous"></script>
<ins class="adsbygoogle"
     style="display:block"
     data-ad-format="autorelaxed"
     data-ad-client="ca-pub-4955139289684359"
     data-ad-slot="6788182586"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
    </div>
       <!--Advertisement-->
                            </div>
                        </div>
                       
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="listing__sidebar">
                        <div class="listing__sidebar__contact">
                            <div class="listing__sidebar__contact__map">
                               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31548.065394832736!2d81.82812727295555!3d25.43580168385681!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398fb825d6ce3dd3%3A0x16b35c63358e3a45!2sPrayagraj%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1641956401235!5m2!1sen!2sin" width="600" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

                                <img src="{{asset('master/img/listing/details/map-icon.png')}}" alt="">
                            </div>
                            <div class="listing__sidebar__contact__text">
                                <h4>Contacts</h4>
                                <ul>
                                    <li><span class="icon_pin_alt"></span> {{$hotel->area}}</li>
                                    <li><span class="icon_phone"></span> {{$hotel->contact}}</li>
                                    <li><span class="icon_mail_alt"></span> {{$hotel->email}}</li>
                                    <li><span class="icon_globe-2"></span> {{$hotel->website}}</li>
                                </ul>
                                <!-- <div class="listing__sidebar__contact__social">
                                    <a href="https://www.facebook.com"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://www.linkedin.com/home" class="linkedin"><i
                                            class="fab fa-linkedin-in"></i></a>
                                    <a href="https://twitter.com/" class="twitter"><i class="fab fa-twitter"></i></a>
                                    <a href="https://www.google.com/" class="google"><i class="fab fa-google"></i></a>
                                    <a href="https://twitter.com/" class="twitter"><i
                                            class="fa-brands fa-pinterest-p"></i></a>
                                    <a href="https://twitter.com/" class="twitter"><i
                                            class="fa-brands fa-instagram"></i></a>
                                    <a href="https://twitter.com/" class="twitter"><i
                                            class="fa-brands fa-whatsapp"></i></a>


                                </div> -->
                            </div>
                        </div>
                        <div class="listing__sidebar__working__hours">
                            <h4>Working Hours</h4>
                            <ul>
                                <li>Monday <span>{{$hotel->open}} AM - {{$hotel->close}} PM</span></li>
                                <li>Tuesday <span>{{$hotel->open}} AM - {{$hotel->close}} PM</span></li>
                                <li>Wednesday <span>{{$hotel->open}} AM - {{$hotel->close}} PM</span></li>
                                <li>Thursday <span>{{$hotel->open}} AM - {{$hotel->close}} PM</span></li>
                                   <li>Friday <span>{{$hotel->open}} AM - {{$hotel->close}} PM</span></li>
                                <li>Saturday <span>{{$hotel->open}} AM - {{$hotel->close}} PM</span></li>
                                   <li>Sunday <span>{{$hotel->open}} AM - {{$hotel->close}} PM</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Listing Details Section End -->

    <!-- Newslatter Section Begin -->
    <!-- <section class="newslatter">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="newslatter__text">
                        <h3>Subscribe Newsletter</h3>
                        <p>Subscribe to our newsletter and don’t miss anything</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <form action="#" class="newslatter__form">
                        <input type="text" placeholder="Your email">
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Newslatter Section End -->

    <!-- Footer Section Begin -->
    <x-footer />
    <!-- Footer Section End -->

    <script type="text/javascript"
        src="https://platform-api.sharethis.com/js/sharethis.js#property=65ad1095f771bd00123745e2&product=sticky-share-buttons&source=platform"
        async="async"></script>

    @include('scripts')
</body>

</html>