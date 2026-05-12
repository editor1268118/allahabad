<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin/links')
    <title>Manage Plans | Admin Dashboard</title>
</head>
<body>
    <div class="wrapper">
        @include('admin/sidebar')
        <div class="main">
            @include('admin/header')
            <main class="content">
                <div class="container-fluid p-0">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="h3 mb-0"><strong>Manage</strong> Plans</h1>
                        <a href="{{ route('admin.plans.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="fa fa-plus me-1"></i> Add New Plan
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Name</th>
                                            <th>Price</th>
                                            <th>Duration (Days)</th>
                                            <th>Features</th>
                                            <th class="text-end pe-4">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($plans as $plan)
                                        <tr>
                                            <td class="ps-4 fw-bold text-dark">{{ $plan->name }}</td>
                                            <td>₹{{ number_format($plan->price, 2) }}</td>
                                            <td>{{ $plan->duration_days }} days</td>
                                            <td>
                                                @if(is_array($plan->features))
                                                    <ul class="mb-0 ps-3">
                                                        @foreach($plan->features as $feature)
                                                            <li>{{ $feature }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="{{ route('admin.plans.edit', $plan->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                                    <form action="{{ route('admin.plans.destroy', $plan->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
