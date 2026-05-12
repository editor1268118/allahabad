<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin/links')
    <title>Contact Messages | Admin Dashboard</title>
</head>
<body>
    <div class="wrapper">
        @include('admin/sidebar')
        <div class="main">
            @include('admin/header')
            <main class="content">
                <div class="container-fluid p-0">
                    <h1 class="h3 mb-3">Contact Messages</h1>
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <table class="table table-hover my-0">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($messages as $message)
                                            <tr>
                                                <td>{{ $message->created_at->format('d M Y') }}</td>
                                                <td>{{ $message->name }}</td>
                                                <td>{{ $message->email }}</td>
                                                <td>
                                                    @if($message->status == 'unread')
                                                        <span class="badge bg-danger">Unread</span>
                                                    @elseif($message->status == 'read')
                                                        <span class="badge bg-warning">Read</span>
                                                    @else
                                                        <span class="badge bg-success">Replied</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ url('admin/view-message/'.$message->id) }}" class="btn btn-sm btn-primary">View</a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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
