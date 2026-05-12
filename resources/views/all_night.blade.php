<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Prayagraj night market at civil lines road near company garden.">
    <meta name="keywords" content="Allahabad Night Market, Prayagraj Market, Night Out Place, Restraunts, Stalls, Civil Lines">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!--<title>Directing | Template</title>-->
    @include('links')
    
    <style>
      .img-ration{
          aspect-ratio : 3/2;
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
</head>

<body>
  

    <!-- Header Section Begin -->
    <x-header/>
    <!-- Header Section End -->

    <!-- Listing Section Begin -->
    <section class="listing-hero set-bg" data-setbg="{{asset('storage/night')}}/{{$nightmarket->banner}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__hero__option">
                        <!-- <div class="listing__hero__icon">
                            <img src="{{asset('master/img/listing/details/ld-icon.png')}}" alt="">
                        </div> -->
                        <div class="listing__hero__text">
                            <h2>{{$nightmarket->name}}</h2>
                            <div class="listing__hero__widget">
                                <div class="listing__hero__widget__rating">
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star-half_alt"></span>
                                </div>
                               
                            </div>
                            <p><span class="icon_pin_alt"></span> {{$nightmarket->area}}</p>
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
    
    
    
       <!-- advertisement -->
<center>
     <div class="container mt-5">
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
</center>
 <!-- advertisement -->
    
          
  

    <!-- Listing Details Section Begin -->
    <section class="listing-details spad">
        <div class="container"  style="margin-top:-100px;">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__details__text">
                        <div class="listing__details__about">
                            <h4>Overview</h4>
                            <p>{!!$nightmarket->about!!}</p>
                           
                        </div>
                        <div class="listing__details__gallery">
                            <h4>Gallery</h4>
                            <div class="listing__details__gallery__pic">
                                <div class="listing__details__gallery__item">
                                    <img class="listing__details__gallery__item__large"
                                        src="{{asset('storage/night')}}/{{$nightmarket->photo4}}" alt="{{$nightmarket->name}}" id="bigImg">
                                    <!--<span><i class="fa fa-camera"></i> 170 Image</span>-->
                                </div>
                                <div class="listing__details__gallery__slider owl-carousel">
                                <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/night')}}/{{$nightmarket->photo2}}" alt="{{$nightmarket->name}}" onclick="$('#bigImg').attr('src','{{asset('storage/night')}}/{{$nightmarket->photo2}}')">
                                        <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/night')}}/{{$nightmarket->photo3}}" alt="{{$nightmarket->name}}" onclick="$('#bigImg').attr('src','{{asset('storage/night')}}/{{$nightmarket->photo3}}')">
                                        <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/night')}}/{{$nightmarket->photo4}}" alt="{{$nightmarket->name}}" onclick="$('#bigImg').attr('src','{{asset('storage/night')}}/{{$nightmarket->photo4}}')">
                                        <img class="listing__details__gallery__item__large img-ration"
                                        src="{{asset('storage/night')}}/{{$nightmarket->photo5}}" alt="{{$nightmarket->name}}" onclick="$('#bigImg').attr('src','{{asset('storage/night')}}/{{$nightmarket->photo5}}')">
                                </div>
                            </div>
                        </div>
                      
                      
                        <hr>
                     <!--youtube video-->
                    @if($nightmarket->video)
                         <div class="container">
                             <div class="video-responsive">
                                 <iframe src="https://www.youtube.com/embed/{{$nightmarket->video}}?autoplay=1&mute=1"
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
                                <div class="col-lg-3 col-md-3 col-6">
                                    <div class="listing__details__amenities__item">
                                        <img src="{{asset('master/img/listing/details/amenities/ame-3.png')}}" alt="">
                                        <h6>Smoking Area</h6>
                                    </div>
                                </div>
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
                                    <li><span class="icon_pin_alt"></span> {{$nightmarket->area}}</li>
                                    <li><span class="icon_phone"></span> NightMarket</li>
                                    <li><span class="icon_mail_alt"></span> nightmarket@gmail.com</li>
                                    <li><span class="icon_globe-2"></span> www.nightmarket.com</li>
                                </ul>
                                <!-- <div class="listing__sidebar__contact__social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="twitter"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="google"><i class="fab fa-google"></i></a>
                                </div>
                            </div> -->
                        </div>
                        <div class="listing__sidebar__working__hours">
                            <h4>Working Hours</h4>
                            <ul>
                                <li>Monday <span>{{$nightmarket->open}} PM - {{$nightmarket->close}} PM</span></li>
                                <li>Tuesday <span>{{$nightmarket->open}} PM - {{$nightmarket->close}} PM</span></li>
                                <li>Wednesday <span>{{$nightmarket->open}} PM - {{$nightmarket->close}} PM</span></li>
                                <li>Thursday <span>{{$nightmarket->open}} PM - {{$nightmarket->close}} PM</span></li>
                                     <li>Friday <span>{{$nightmarket->open}} PM - {{$nightmarket->close}} PM</span></li>
                                <li>Saturday <span>{{$nightmarket->open}} PM - {{$nightmarket->close}} PM</span></li>
                                   <li>Sunday <span>{{$nightmarket->open}} PM - {{$nightmarket->close}} PM</span></li>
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


    <div class="container-fluid mt-4 px-4">
        <div class="row">
            <div class="col-md-12 col-lg-7">

                <center class="mb-3">
                    <h3>Recent Review's</h3>
                </center>
             @foreach($nightreviews as   $nightreview)
                <div class="card shadow mb-2">
                    <div class="card-body">
                        <p><span style="background-color: #26a541;color:white;padding:2px;">{{ $nightreview->rating}}<i
                                    class="fas fa-star"></i></span>
                            &nbsp;<small>{{ $nightreview->name}}</small><br>{{ $nightreview->review}}</p>
                    </div>
                </div>
           @endforeach
                <a href="" class="btn btn-danger btn-sm w-25 mb-2 ms-5">Read More</a>
            </div>


            <div class="col-md-12 col-lg-5">
                <center class="mb-2">
                    <h3 class="mt-2">Submit Review</h3>
                </center>
                <div class="card shadow">


                    <div class="card-body">

                        <form action="{{url('all-night/{id}')}}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="exampleInputEmail1">Name</label>
                                <input type="text" class="form-control" name="name">
                            </div>

                            <div class="form-group">
                                <label for="exampleFormControlSelect1">Rating</label>
                                <select class="form-control w-100" name="rating">
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleFormControlTextarea1">Review</label>
                                <textarea class="form-control" name="review" rows="3"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary mt-2">Submit</button>
                        </form>
                    </div>
                </div>
              
            </div>
        </div>
    </div>




    <!-- Footer Section Begin -->
            <x-footer/>
    <!-- Footer Section End -->

    <script type="text/javascript"
        src="https://platform-api.sharethis.com/js/sharethis.js#property=65ad1095f771bd00123745e2&product=sticky-share-buttons&source=platform"
        async="async"></script>
    @include('scripts')
</body>

</html>