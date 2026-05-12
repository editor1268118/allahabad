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

      <!-- Most Search hotel Section Begin -->
      <section class="most-search spad">
          <div class="container" style="margin-top:-100px;">
              <div class="row">

                  <div class="col-lg-12">
                      <div class="section-title">
                          <h2>Worth your penny hotels</h2>
                          <p>"Experience comfort and luxury without breaking the bank. Our hotels offer exceptional
                            value, making every penny spent worthwhile."</p>
                      </div>
                  </div>
              </div>
              <div class="row">
                  <div class="col-lg-12">

                      <div class="tab-content">
                          <div class="tab-pane active" id="tabs-1" role="tabpanel">
                              <div class="row">
                                  @foreach($results as $result)
                                <a href="{{url('hotel')}}/{{$result->slug}}">
                                <div class="col-lg-4 col-md-6">
                                      <div class="listing__item">
                                          <div class="listing__item__pic set-bg" data-setbg="{{asset('storage/hotel')}}/{{$result->photo}}">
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
                                                      <li><span class="fa-regular fa-clock"></span>{{$result->open}}am -
                                                          {{$result->close}}pm</li>
                                                      <li><span
                                                              class="fa-solid fa-sterling-sign"></span>{{$result->price}}
                                                      </li>
                                                      <li><span class=""></span></li>
                                                      <li><span class="fa-solid fa-globe"></span>{{$result->website}}
                                                      </li>
                                                  </ul>
                                              </div>
                                              <div class="listing__item__text__info">
                                                  <!-- <div class="listing__item__text__info__left">
                                                    <img src="{{asset('master/img/listing/list_small_icon-4.png')}}" alt="">
                                                    <span>Shopping</span>
                                                </div> -->
                                                  <div class="listing__item__text__info__right"><a class="text-dark"
                                                          href="{{url('all-hotel')}}/{{$result->slug}}">View details</a>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                </a>
                                  @endforeach
                              </div>
                          </div>



                      </div>
                      <center><a class="btn btn-danger" href="{{url('fetch-hotel')}}">View More</a></center>
                  </div>

              </div>
          </div>

      </section>
      <!-- Most Search hotel Section End -->



























      <x-footer />

      @include('scripts')
  </body>

  </html>