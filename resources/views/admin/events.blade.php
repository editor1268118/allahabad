<!DOCTYPE html>
<html lang="en">

<head>
    <title>Events</title>
    @include('admin/links')
</head>

<body>
    <div class="wrapper">
        @include('admin/sidebar')
        <div class="main">
            @include('admin/header')

            <main class="content">
                <div class="container-fluid p-0">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h1 class="h3 mb-1">Events</h1>
                            <p class="text-muted mb-0">Create and manage event pages for the CMS.</p>
                        </div>
                        <a class="btn btn-primary" href="{{ route('admin.events.kumbh.create') }}">Create Kumbh Event</a>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <p class="mb-2 text-muted">Kumbh Event Pages</p>
                                            <h3 class="mb-0">{{ $kumbhCount }}</h3>
                                        </div>
                                        <i class="align-middle text-primary" data-feather="calendar"></i>
                                    </div>
                                    <a href="{{ route('admin.events.kumbh.index') }}" class="btn btn-outline-primary btn-sm mt-3">Manage Kumbh</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Latest Kumbh Events</h5>
                            <a href="{{ route('admin.events.kumbh.index') }}" class="btn btn-info btn-sm">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover my-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th class="d-none d-md-table-cell">Area</th>
                                        <th class="d-none d-md-table-cell">Contact</th>
                                        <th class="d-none d-xl-table-cell">Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($latestKumbhs as $kumbh)
                                        <tr>
                                            <td>{{ $kumbh->name }}</td>
                                            <td class="d-none d-md-table-cell">{{ $kumbh->area }}</td>
                                            <td class="d-none d-md-table-cell">{{ $kumbh->contact }}</td>
                                            <td class="d-none d-xl-table-cell">{{ $kumbh->updated_at }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">No Kumbh events found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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
