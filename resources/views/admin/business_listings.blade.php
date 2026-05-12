<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin/links')
    <title>Business Listings | Admin Dashboard</title>
</head>
<body>
    <div class="wrapper">
        @include('admin/sidebar')
        <div class="main">
            @include('admin/header')
            <main class="content">
                <div class="container-fluid p-0">
                <div class="container-fluid p-0">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="h3 mb-0"><strong>Manage</strong> Businesses</h1>
                        <a href="{{ url('admin/add-listing') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="fa fa-plus me-1"></i> Add New Business
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Filters Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <form action="{{ url('admin/business-listings') }}" method="GET" class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Search</label>
                                    <input type="text" name="search" class="form-control rounded-3" placeholder="Business name or phone..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold">Category</label>
                                    <select name="category" class="form-select rounded-3">
                                        <option value="">All Categories</option>
                                        @foreach(\App\Models\Category::all() as $cat)
                                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold">Location</label>
                                    <select name="location" class="form-select rounded-3">
                                        <option value="">All Locations</option>
                                        @foreach(\App\Models\Location::all() as $loc)
                                            <option value="{{ $loc->id }}" {{ request('location') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold">Status</label>
                                    <select name="status" class="form-select rounded-3">
                                        <option value="">All Status</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-dark w-100 rounded-3 fw-bold">Filter</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Business & Category</th>
                                            <th>Location</th>
                                            <th>Owner / Claim</th>
                                            <th>Verification</th>
                                            <th>Status</th>
                                            <th class="text-end pe-4">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($listings as $listing)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    @if($listing->photo)
                                                        <img src="{{ asset('storage/business_listings/'.$listing->photo) }}" class="rounded-3 me-3" width="40" height="40" style="object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded-3 me-3 d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px;">
                                                            <i class="fa fa-building"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $listing->business_name }}</div>
                                                        <small class="text-muted">{{ $listing->category->name ?? 'Uncategorized' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $listing->location->name ?? 'Prayagraj' }}</td>
                                            <td>
                                                @if($listing->is_claimed && $listing->claimedByUser)
                                                    <div class="small fw-bold">{{ $listing->claimedByUser->name }}</div>
                                                    <div class="small text-muted">{{ $listing->claimedByUser->email }}</div>
                                                @else
                                                    <span class="badge bg-light text-muted border">Unclaimed</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($listing->verification_status == 'verified')
                                                    <span class="badge bg-success rounded-pill px-3"><i class="fa fa-check-circle me-1"></i> Verified</span>
                                                @elseif($listing->verification_status == 'pending')
                                                    <span class="badge bg-warning text-dark rounded-pill px-3"><i class="fa fa-clock me-1"></i> Review</span>
                                                @elseif($listing->verification_status == 'rejected')
                                                    <span class="badge bg-danger rounded-pill px-3"><i class="fa fa-times-circle me-1"></i> Rejected</span>
                                                @else
                                                    <span class="text-muted small">None</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($listing->status == 'approved')
                                                    <span class="badge bg-primary rounded-pill px-3">Live</span>
                                                @else
                                                    <span class="badge bg-warning text-dark rounded-pill px-3">Pending</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                        <li><a class="dropdown-item" href="/business/{{ $listing->slug }}" target="_blank"><i class="fa fa-eye me-2"></i> View Profile</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="fa fa-edit me-2"></i> Edit Listing</a></li>
                                                        @if($listing->status == 'pending')
                                                            <li>
                                                                <form action="{{ url('admin/approve-business/'.$listing->id) }}" method="POST">
                                                                    @csrf
                                                                    <button type="submit" class="dropdown-item text-success"><i class="fa fa-check me-2"></i> Approve Live</button>
                                                                </form>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <form action="{{ url('admin/toggle-featured/'.$listing->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item {{ $listing->is_featured ? 'text-danger' : 'text-primary' }}">
                                                                    <i class="fa fa-star me-2"></i> {{ $listing->is_featured ? 'Remove Featured' : 'Mark Featured' }}
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ url('admin/delete-business/'.$listing->id) }}" method="POST" onsubmit="return confirm('Delete this business permanently?')">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item text-danger"><i class="fa fa-trash me-2"></i> Delete</button>
                                                            </form>
                                                        </li>
                                                    </ul>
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
