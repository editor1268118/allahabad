

<div class="bg-light rounded p-4 my-4">
    <h4 class="mb-4">Leave A Comment</h4>
    <form action="{{url('inbox')}}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-lg-6">
                <input type="text" name="name" class="form-control py-3" placeholder="Full Name">
            </div>
            <div class="col-lg-6">
                <input type="email" name="email" class="form-control py-3" placeholder="Email Address">
            </div>
            <div class="col-12">
                <textarea class="form-control" name="description" id="" cols="30" rows="7"
                    placeholder="Write Your Comment Here"></textarea>
            </div>
            <div class="col-12">
                <button class="form-control btn btn-primary py-3" type="submit">Submit Now</button>
            </div>
        </div>
    </form>
</div>