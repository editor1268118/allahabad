

<!DOCTYPE html>
  <html lang="zxx">

  <head>
      @include('links')



  </head>

  <body style="background-color:#F7F7F7;">
      <!-- Page Preloder -->
      <div id="preloder">
          <div class="loader"></div>
      </div>
      <x-header />






      <!-- Hero Section Begin -->
      <section class="hero set-bg" data-setbg="{{asset('master/img/hero/hero-bg.jpg')}}">
          <div class="container">
              <div class="row">
                  <div class="col-lg-12">
                      <div class="hero__text">
                          <div class="section-title">
                              <h2>Discover The Best Services Near You</h2>
                              <p>1.118.940.376 The best service package is waiting for you</p>
                          </div>
                          <div class="hero__search__form">
                              <form action="{{ url('search') }}" method="GET">
                                  <input type="text" name="search" placeholder="Search...">

                                  <div class="select__option">
                                      <select name="category">
                                          <option value="">Choose Categories</option>
                                          <option value="hotel">Hotel</option>
                                          <option value="school">School</option>
                                          <option value="place">Place</option>
                                          <option value="restaurant">Restaurant</option>
                                          <option value="hospital">Hospital</option>
                                          <option value="shopping">Shopping</option>
                                          <option value="beauty">Beauty</option>
                                          <!-- Add more options if needed -->
                                      </select>
                                  </div>

                                  <div class="select__option">
                                      <select name="location">
                                          <option value="">Choose Location</option>
                                          <!-- Add location options if needed -->
                                      </select>
                                  </div>

                                  <button type="submit">Explore Now</button>
                              </form>


                          </div>
                          <ul class="hero__categories__tags">
                              <li><a href="#"><img src="{{asset('master/img/hero/cat-2.png')}}" alt=""> Food & Drink</a>
                              </li>
                              <li><a href="{{url('fetch-restaurant')}}"><img
                                          src="{{asset('master/img/hero/cat-1.png')}}" alt=""> Restaurent</a>
                              </li>
                              <li><a href="{{url('fetch-shopping')}}"><img src="{{asset('master/img/hero/cat-3.png')}}"
                                          alt=""> Shopping</a></li>
                              <li><a href="{{url('fetch-beauty')}}"><img src="{{asset('master/img/hero/cat-4.png')}}"
                                          alt=""> Beauty</a></li>
                              <li><a href="{{url('fetch-hotel')}}"><img src="{{asset('master/img/hero/cat-5.png')}}"
                                          alt=""> Hotels</a></li>
                              <li><a href="#"><img src="{{asset('master/img/hero/cat-6.png')}}" alt=""> All
                                      Categories</a>
                              </li>
                          </ul>
                      </div>
                  </div>
              </div>
          </div>
      </section>
      <!-- Hero Section End -->


      <div class="container-fluid mt-4">
        <div class="card shadow">
            <div class="card-body">
            <center><h2 class="mt-1">Sorry, No Results Found</h2>
      <p><a style="color:black" href="{{ url()->previous() }}">Go back</a></p>
    </center>
     
            </div>
        </div>
      </div>



  
    



























      <x-footer />

      @include('scripts')
  </body>

  </html>