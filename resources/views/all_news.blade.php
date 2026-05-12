<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Experience the beauty of Prayagraj City on our dedicated website, where we provide a comprehensive exploration of the cultural and spiritual tapestry of this iconic Indian destination.">
<meta name="keywords" content="Prayagraj, sangam, kumbh mela, allahabad, prayagraj news, prayagraj weather, prayagraj tourist places, naini jail, rrc prayagraj, prayagraj junction, prayagraj airport, mnit allahabad, allahabad university, allahabad bank, iiit, triveni darshan">
    <title>Document</title>
    @include('newslinks')
</head>

<body>

    <x-news-header />

    <div class="container mb-5">
        <div class="row mt-4">
            @foreach($allNews as $allNew)
            <div class="col-md-12 col-lg-12 col-xl-3">
                <div class="card p-2 border-0 shadow">
                    <img class="py-2" src="{{asset('storage/news')}}/{{$allNew->photo}}" alt="">
                    <div class="card-body border">
                        <p class="text-dark"><a class="text-dark" href="{{url('News-details')}}/{{$allNew->id}}"><b>{{$allNew->title}}</b></a> <br>
                        <small>{{Str::limit($allNew->description,50)}}</small>
                    </p>
                        <p> <small class="text-dark d-block"><i
                                    class="fas fa-calendar-alt me-1 text-dark"></i> {{$allNew->created_at->format('d-m-y')}} &emsp;&nbsp;<i class="fa fa-eye"> {{$allNew->view}} Views</i></small>
                                 
                        </p>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>



    @include('newscripts')
   <x-news-footer/>
</body>

</html>