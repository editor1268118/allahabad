<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin/links')
    <title>Message Details | Admin Dashboard</title>
</head>
<body>
    <div class="wrapper">
        @include('admin/sidebar')
        <div class="main">
            @include('admin/header')
            <main class="content">
                <div class="container-fluid p-0">
                    <h1 class="h3 mb-3">Message Details</h1>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">From: {{ $message->name }}</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>Email:</strong> {{ $message->email }}</p>
                                    <p><strong>Phone:</strong> {{ $message->phone }}</p>
                                    <p><strong>Date:</strong> {{ $message->created_at->format('d M Y, h:i A') }}</p>
                                    <hr>
                                    <h5>Message:</h5>
                                    <p class="text-muted">{{ $message->message }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Reply to this message</h5>
                                </div>
                                <div class="card-body">
                                    @if($message->status == 'replied')
                                        <div class="alert alert-info">
                                            <strong>Previously Replied on {{ $message->replied_at->format('d M Y') }}:</strong>
                                            <p class="mb-0 mt-2">{{ $message->reply }}</p>
                                        </div>
                                    @endif

                                    <form action="{{ url('admin/reply-message/'.$message->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">Your Reply</label>
                                            <textarea name="reply" id="summernote" class="form-control" rows="10" placeholder="Type your reply here..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-success">Send Reply</button>
                                        <a href="{{ url('admin/contact-messages') }}" class="btn btn-secondary">Back</a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            @include('admin/footer')
        </div>
    </div>
    @include('admin/scripts')
</body>
</html>
