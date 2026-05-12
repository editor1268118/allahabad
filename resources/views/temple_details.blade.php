<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Prayagraj Temples, Allahabad Temples, Sangam, Kumbh 2025">
    <meta name="keywords" content="Prayagraj, Allahabad, Temples, Kumbh">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$temple->name}}</title>
    
        <style>
       .img-ration{
          aspect-ration : 3/2 
       }
    </style>

    @include('links')
    <meta name="keywords" content="Famous temples near Kumbh Mela 2025,Ancient temples in Prayagraj,Spiritual places near Triveni Sangam,Vrindavan Chandrodaya Mandir Maha Kumbh 2025,Sacred temples in Uttar Pradesh,Top pilgrimage sites in Prayagraj,Temples to visit during Maha Kumbh,Historic temples of Prayagraj,Hindu temples near Kumbh Mela,Religious tourism Prayagraj 2025">
</head>

<body>
  

    <!-- Header Section Begin -->
    <x-header />
    <!-- Header Section End -->

    <!-- Listing Section Begin -->
    <section class="listing-hero set-bg" data-setbg="{{asset('storage/temple')}}/{{$temple->photo}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__hero__option">
                        <!-- <div class="listing__hero__icon">
                            <img src="{{asset('master/img/listing/details/ld-icon.png')}}" alt="">
                        </div> -->
                        <div class="listing__hero__text">
                            <h2>{{$temple->name}}</h2>
                            <div class="listing__hero__widget">
                                <div class="listing__hero__widget__rating">
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star-half_alt"></span>
                                </div>
                                <div>{{$temple->rating}}</div>
                            </div>
                            <p><span class="icon_pin_alt"></span> {{$temple->area}}</p>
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
                                <!-- advertisement -->

     <div class="container">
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
 </div>

 <!-- advertisement -->
                            <h4>Overview</h4>
                            <p>{!!$temple->about!!}</p>
                        </div>
                        <div class="listing__details__gallery">
                            <h4>Gallery</h4>
                            <div class="listing__details__gallery__pic">
                                <div class="listing__details__gallery__item">
                                    <img class="listing__details__gallery__item__large"
                                        src="{{asset('storage/temple')}}/{{$temple->photo}}" alt="" id="bigImg">
                                    <!--<span><i class="fa fa-camera"></i> 170 Image</span>-->
                                </div>
                                <div class="listing__details__gallery__slider owl-carousel">
                                    
                                <img class="listing__details__gallery__item__large img-ration"                             
                                        src="{{asset('storage/temple')}}/{{$temple->photo2}}" alt="" onclick="$('#bigImg').attr('src','{{asset('storage/temple')}}/{{$temple->photo2}}')">
                                        <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/temple')}}/{{$temple->photo3}}" alt="" onclick="$('#bigImg').attr('src','{{asset('storage/temple')}}/{{$temple->photo3}}')">
                                        <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/temple')}}/{{$temple->photo4}}" alt="" onclick="$('#bigImg').attr('src','{{asset('storage/temple')}}/{{$temple->photo4}}')">
                                        <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/temple')}}/{{$temple->photo4}}" alt="" onclick="$('#bigImg').attr('src','{{asset('storage/temple')}}/{{$temple->photo4}}')">
                                </div>
                            </div>
                        </div>
                      
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="listing__sidebar">
                        <div class="listing__sidebar__contact">
                            <div class="listing__sidebar__contact__map">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d230661.04484231502!2d81.6367733161178!3d25.402171897790073!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398534c9b20bd49f%3A0xa2237856ad4041a!2sPrayagraj%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1725177357344!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                <img src="{{asset('master/img/listing/details/map-icon.png')}}" alt="">
                            </div>
                            <div class="listing__sidebar__contact__text">
                                <h4>Contacts</h4>
                                <ul>
                                    <li><span class="icon_pin_alt"></span> {{$temple->area}}</li>
                                    <li><span class="icon_phone"></span> 9765456789 </li>
                                    <li><span class="icon_mail_alt"></span> N/A</li>
                                    <li><span class="icon_globe-2"></span> N/A</li>
                                </ul>
                                <div class="listing__sidebar__contact__social">
                                <!-- <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="twitter"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="google"><i class="fab fa-google"></i></a>
                                </div> -->
                            </div>
                        </div>
                        <div class="listing__sidebar__working__hours">
                            <h4>Working Hours</h4>
                            <ul>
                                <li>Monday <span>{{$temple->open}} AM - {{$temple->close}} PM</span></li>
                                <li>Tuesday <span>{{$temple->open}} AM - {{$temple->close}} PM</span></li>
                                <li>Wednesday <span>{{$temple->open}} AM - {{$temple->close}} PM</span></li>
                                <li>Thursday <span>{{$temple->open}} AM - {{$temple->close}} PM</span></li>
                                <li>Friday <span class="opening">Opening</span></li>
                                <li>Saturday <span>{{$temple->open}} AM - {{$temple->close}} PM</span></li>
                                <li>Saturday <span class="closed">Closed</span></li>
                            </ul>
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

    @include('scripts')
</body>

</html>