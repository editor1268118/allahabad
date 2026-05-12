<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Listing | Vendor Dashboard</title>
    @include('links')
    <style>
        .sidebar { background: #0f172a; min-height: 100vh; color: #fff; padding: 30px 0; }
        .sidebar-link { color: #94a3b8; padding: 12px 25px; display: block; text-decoration: none; transition: 0.3s; }
        .sidebar-link:hover, .sidebar-link.active { background: #1e293b; color: #fff; border-left: 4px solid #3b82f6; }
        .listing-card { background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    </style>
</head>
<body style="background: #f8fafc;">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 sidebar">
                <div class="px-4 mb-5">
                    <img src="{{asset('master/img/pryj.png')}}" style="filter: brightness(0) invert(1); width: 120px;">
                </div>
                <a href="{{url('vendor/dashboard')}}" class="sidebar-link"><i class="fa fa-dashboard mr-2"></i> Dashboard</a>
                <a href="{{url('vendor/listing')}}" class="sidebar-link active"><i class="fa fa-building mr-2"></i> My Listing</a>
                <a href="{{url('logout')}}" class="sidebar-link"><i class="fa fa-sign-out mr-2"></i> Logout</a>
            </div>

            <!-- Content -->
            <div class="col-lg-10 p-5">
                <h2 style="font-weight: 800; margin-bottom: 30px;">Manage Your Business</h2>

                @if($business)
                    <div class="listing-card">
                        <div class="row">
                            <div class="col-md-4">
                                @if($business->photo)
                                    <img src="{{ asset('storage/business_listings/'.$business->photo) }}" class="img-fluid rounded-lg" style="width: 100%; height: 250px; object-fit: cover; border-radius: 12px;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px; border-radius: 12px;">
                                        <i class="fa fa-building fa-4x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h3 style="font-weight: 800;">{{ $business->business_name }}</h3>
                                    <div>
                                        @if($business->status == 'approved')
                                            <span class="badge badge-success">Approved & Live</span>
                                        @else
                                            <span class="badge badge-warning">Pending Approval</span>
                                        @endif
                                        @if($business->is_featured)
                                            <span class="badge badge-primary ml-2">Featured Listing</span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-muted mb-4">
                                    {{ Str::limit($business->description, 150) }}
                                    @if(strlen($business->description) > 150)
                                        <a href="{{ url('business/'.$business->slug) }}" class="small fw-bold">Read More</a>
                                    @endif
                                </p>
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <label class="small font-weight-bold text-uppercase text-muted d-block">Category</label>
                                        <span>{{ $business->category->name }}</span>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label class="small font-weight-bold text-uppercase text-muted d-block">Location</label>
                                        <span>{{ $business->location->name ?? 'Allahabad' }}</span>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label class="small font-weight-bold text-uppercase text-muted d-block">Phone</label>
                                        <span>{{ $business->phone }}</span>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label class="small font-weight-bold text-uppercase text-muted d-block">WhatsApp</label>
                                        <span>{{ $business->whatsapp ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-top">
                                    <a href="{{ url('business/'.$business->slug) }}" class="btn btn-primary" target="_blank">View Live Page</a>
                                    <button class="btn btn-outline-secondary ml-2" onclick="alert('Editing feature coming soon!')">Edit Listing</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5 bg-white rounded-lg shadow-sm border">
                        <i class="fa fa-plus-circle fa-4x text-muted mb-3"></i>
                        <h4>No business listing found</h4>
                        <p>You haven't listed your business yet. Start growing today!</p>
                        <a href="{{ url('add-listing') }}" class="btn btn-primary mt-3">Create Listing</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @include('scripts')
</body>
</html>
