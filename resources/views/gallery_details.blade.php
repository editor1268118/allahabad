<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Directing Template">
    <meta name="keywords" content="Directing, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!--<title>Directing | Template</title>-->

    @include('links')
</head>

<body style="background-color:#F7F7F7;">
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <x-header />
    <!-- Header Section End -->

    <!-- Listing Section Begin -->
    <section class="listing-hero set-bg" data-setbg="{{asset('master/img/listing/details/listing-hero.jpg')}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing__hero__option">
                        <!-- <div class="listing__hero__icon">
                            <img src="{{asset('master/img/listing/details/ld-icon.png')}}" alt="">
                        </div> -->
                        <div class="listing__hero__text">
                            <h2>PHOTOGRAPHY</h2>
                            <!-- <div class="listing__hero__widget">
                                <div class="listing__hero__widget__rating">
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star-half_alt"></span>
                                </div>
                                <div>120 Review</div>
                            </div> -->
                            <!-- <p><span class="icon_pin_alt"></span> 1012 Vesper Dr. Columbus, Georgia, United States</p> -->
                        </div>
                    </div>
                </div>
                <!-- <div class="col-lg-4">
                    <div class="listing__hero__btns">
                        <a href="#" class="primary-btn share-btn"><i class="fa fa-mail-reply"></i> Share</a>
                        <a href="#" class="primary-btn"><i class="fa fa-bookmark"></i> Bookmark</a>
                    </div>
                </div> -->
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
                            <!-- <h4>Overview</h4> -->

                        </div>
                        <div class="listing__details__gallery">
                            <h3>Gallery</h3>
                            <div class="listing__details__gallery__pic">
                                <div class="listing__details__gallery__item">
                                    <img class="listing__details__gallery__item__large"
                                        src="{{asset('storage/gallery')}}/{{$gallery->photo1}}" alt="">
                                    <span><i class="fa fa-camera"></i> 170 Image</span>
                                </div>
                                <div class="listing__details__gallery__slider owl-carousel">
                                    <img data-imgbigurl="{{asset('master/img/listing/details/listing-details-1.jpg')}}"
                                        src="{{asset('storage/gallery')}}/{{$gallery->photo2}}" alt=""
                                        style="height:140px;">
                                    <img data-imgbigurl="{{asset('master/img/listing/details/listing-details-1.jpg')}}"
                                        src="{{asset('storage/gallery')}}/{{$gallery->photo3}}" alt=""
                                        style="height:140px;">
                                    <img data-imgbigurl="{{asset('master/img/listing/details/listing-details-1.jpg')}}"
                                        src="{{asset('storage/gallery')}}/{{$gallery->photo4}}" alt=""
                                        style="height:140px;">
                                    <img data-imgbigurl="{{asset('master/img/listing/details/listing-details-1.jpg')}}"
                                        src="{{asset('storage/gallery')}}/{{$gallery->photo5}}" alt=""
                                        style="height:150px;">
                                </div>

                            </div>
                        </div>
                        <!-- <div class="listing__details__amenities">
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
                        </div> -->
                        <!-- <div class="listing__details__rating">
                            <h4>Rate</h4>
                            <div class="listing__details__rating__overall">
                                <h2>4.7</h2>
                                <div class="listing__details__rating__star">
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                    <span class="icon_star"></span>
                                </div>
                                <span>(120 Rating)</span>
                            </div>
                            <div class="listing__details__rating__bar">
                                <div class="listing__details__rating__bar__item">
                                    <span>4.4</span>
                                    <div id="bar1" class="barfiller">
                                        <span class="fill" data-percentage="100"></span>
                                    </div>
                                    <span class="right">Quality</span>
                                </div>
                                <div class="listing__details__rating__bar__item">
                                    <span>3.9</span>
                                    <div id="bar2" class="barfiller">
                                        <span class="fill" data-percentage="75"></span>
                                    </div>
                                    <span class="right">Price</span>
                                </div>
                                <div class="listing__details__rating__bar__item">
                                    <span>4.2</span>
                                    <div id="bar3" class="barfiller">
                                        <span class="fill" data-percentage="80"></span>
                                    </div>
                                    <span class="right">Space</span>
                                </div>
                                <div class="listing__details__rating__bar__item">
                                    <span>4.8</span>
                                    <div id="bar4" class="barfiller">
                                        <span class="fill" data-percentage="80"></span>
                                    </div>
                                    <span class="right">Service</span>
                                </div>
                                <div class="listing__details__rating__bar__item">
                                    <span>4.0</span>
                                    <div id="bar5" class="barfiller">
                                        <span class="fill" data-percentage="85"></span>
                                    </div>
                                    <span class="right">Location</span>
                                </div>
                            </div>
                        </div>
                        <div class="listing__details__comment">
                            <h4>Comment</h4>
                            <div class="listing__details__comment__item">
                                <div class="listing__details__comment__item__pic">
                                    <img src="{{asset('master/img/listing/details/comment.png')}}" alt="">
                                </div>
                                <div class="listing__details__comment__item__text">
                                    <div class="listing__details__comment__item__rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <span>March 22, 2019</span>
                                    <h5>Marry Jane</h5>
                                    <p>From ships to airports, museums to burger vans, from revered Michelin star
                                        establish to the fleeting dynamism of pop-ups.</p>
                                    <ul>
                                        <li><i class="fa fa-hand-o-right"></i> Like</li>
                                        <li><i class="fa fa-share-square-o"></i> Reply</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="listing__details__comment__item">
                                <div class="listing__details__comment__item__pic">
                                    <img src="{{asset('master/img/listing/details/comment.png')}}" alt="">
                                </div>
                                <div class="listing__details__comment__item__text">
                                    <div class="listing__details__comment__item__rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <span>March 22, 2019</span>
                                    <h5>Marry Jane</h5>
                                    <p>From ships to airports, museums to burger vans, from revered Michelin star
                                        establish to the fleeting dynamism of pop-ups.</p>
                                    <ul>
                                        <li><i class="fa fa-hand-o-right"></i> Like</li>
                                        <li><i class="fa fa-share-square-o"></i> Reply</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="listing__details__comment__item">
                                <div class="listing__details__comment__item__pic">
                                    <img src="{{asset('master/img/listing/details/comment.png')}}" alt="">
                                </div>
                                <div class="listing__details__comment__item__text">
                                    <div class="listing__details__comment__item__rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <span>March 22, 2019</span>
                                    <h5>Marry Jane</h5>
                                    <p>From ships to airports, museums to burger vans, from revered Michelin star
                                        establish to the fleeting dynamism of pop-ups.</p>
                                    <ul>
                                        <li><i class="fa fa-hand-o-right"></i> Like</li>
                                        <li><i class="fa fa-share-square-o"></i> Reply</li>
                                    </ul>
                                </div>
                            </div>
                        </div> -->
                        <!-- <div class="listing__details__review">
                            <h4>Add Review</h4>
                            <form action="#">
                                <input type="text" placeholder="Name">
                                <input type="text" placeholder="Email">
                                <textarea placeholder="Review"></textarea>
                                <button type="submit" class="site-btn">Submit Now</button>
                            </form>
                        </div> -->
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="listing__sidebar">
                        <div class="listing__sidebar__contact">

                            <div class="listing__sidebar__contact__text">

                                <ul>

                                    <p> <span>Name</span>: &nbsp;<small>{{$gallery->name}}</small></p>
                                    <p> <span>Categorie</span>: &nbsp;<small>Animal Photography</small></p>
                                    <p> <span>Clicked By</span>: &nbsp;<small>{{$gallery->user}}</small></p>
                                    <p> <span>Tags</span>: &nbsp;<small>animals,dogs,photography</small></p>
                                    <p> <span>Date</span>: &nbsp;<small>09/17/22</small></p>



                                    <!-- <li><span class="icon_phone"></span> (+12) 345-678-910</li> -->

                                    <p style="font-size:12px;">{{$gallery->about}}</p>
                                </ul>
                                <!-- <div class="listing__sidebar__contact__social">
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#" class="linkedin"><i class="fa fa-linkedin"></i></a>
                                    <a href="#" class="twitter"><i class="fa fa-twitter"></i></a>
                                    <a href="#" class="google"><i class="fa fa-google"></i></a>
                                </div> -->

                            </div>

                        </div>


                    </div>
                    <center>
                        <h3 class="mt-2 mb-3">Recent Review's</h3>
                    </center>

                    @foreach($galleryreviews as $galleryreview)
                    <div class="card shadow mb-1">
                        <div class="card-body">
                            <p><span style="background-color: #26a541;color:white;padding:2px;">{{$galleryreview->rating}}<i
                                        class="fas fa-star"></i></span> &nbsp;<small>{{$galleryreview->name}}</small>
                            </p>
                            {{$galleryreview->review}}
                        </div>
                    </div>
                    @endforeach

                    <center>
                        <h3 class="mt-4">Submit Review</h3>
                    </center>
                    <div class="card shadow mt-2">
                        <div class="card-body">
                            <form action="" method="POST">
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

                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>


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