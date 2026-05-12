<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @include('links')
</head>
<body>
     <!-- header start -->
     <div class="div">
     <x-header/> 
        <img src="{{asset('master/img/blog/details/blog-hero.jpg')}}" alt="">
    </div>
   <!-- header end -->
   
   <div class="container mt-4 px-5">
        <div class="row">
         
            <div class="col-12">
          
                    <center><h2 class="mt-2 mb-3">Recent Review's</h2></center>
                    @foreach($reviews as  $review)
                    <div class="card shadow mb-1">
                    <div class="card-body">
                        <p><span style="background-color: #26a541;color:white;padding:2px;">5 <i class="fas fa-star"></i></span> &nbsp;<small>{{$review->name}}</small><br>{{$review->review}}</p>
                    </div>
                    </div>
                    @endforeach
                    
                </div>
           
        </div>
    </div>
    
    <x-footer/>
    @include('scripts')
</body>
</html>