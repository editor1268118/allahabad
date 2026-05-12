<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard | ThePrayagraj.in</title>
    @include('links')
    <style>
        .vendor-sidebar { 
            background: var(--ink); 
            min-height: 100vh; 
            color: #fff; 
            padding: 40px 0;
            position: fixed;
            width: inherit;
            max-width: inherit;
        }
        .v-link { 
            color: rgba(255,255,255,0.6); 
            padding: 14px 30px; 
            display: flex; 
            align-items: center; 
            gap: 12px;
            text-decoration: none; 
            transition: 0.3s; 
            font-weight: 600;
            font-size: 14px;
        }
        .v-link:hover, .v-link.active { 
            background: rgba(255,255,255,0.05); 
            color: var(--red); 
            border-left: 4px solid var(--red); 
        }
        .v-card { 
            background: #fff; 
            border-radius: 20px; 
            padding: 30px; 
            border: 1.5px solid var(--border);
            box-shadow: var(--shadow);
        }
        .v-lead { 
            background: #fff; 
            border-radius: 16px; 
            padding: 24px; 
            border: 1.5px solid var(--border); 
            margin-bottom: 20px; 
            transition: 0.2s;
        }
        .v-lead:hover { border-color: var(--red); box-shadow: var(--shadow-lg); }
    </style>
</head>
<body style="background: #f8fafc;">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 p-0">
                <div class="vendor-sidebar h-100">
                    <div class="px-4 mb-5">
                        <div class="logo text-white">The<span style="color: var(--red);">Prayagraj</span></div>
                        <div class="small opacity-50 mt-1">Vendor Panel</div>
                    </div>
                    <a href="{{url('vendor/dashboard')}}" class="v-link active"><i class="fa fa-dashboard"></i> Dashboard</a>
                    <a href="{{url('vendor/listing')}}" class="v-link"><i class="fa fa-building"></i> My Listing</a>
                    <a href="{{url('/')}}" class="v-link"><i class="fa fa-globe"></i> View Website</a>
                    <div class="mt-5 pt-5 border-top border-secondary">
                        <a href="{{url('logout')}}" class="v-link text-danger"><i class="fa fa-sign-out"></i> Logout</a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-10 p-5">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <div>
                        <h2 style="font-weight: 900; color: var(--ink);">Welcome, {{ Auth::user()->name }}</h2>
                        <p class="text-muted m-0">Here's what's happening with your business today.</p>
                    </div>
                    <a href="{{url('add-listing')}}" class="btn-red">+ New Listing</a>
                </div>

                <div class="row mb-5">
                    <div class="col-md-4">
                        <div class="v-card">
                            <span class="stat-label">Total Leads Received</span>
                            <div class="stat-value mt-2">{{ count($leads) }}</div>
                            <div class="small text-success mt-2 font-weight-bold">Active Connections</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <h4 class="section-title-alt m-0">Recent Customer Leads</h4>
                    <div style="flex-grow: 1; height: 1px; background: var(--border); margin-left: 20px;"></div>
                </div>

                <div class="row">
                    @forelse($leads as $assignment)
                        <div class="col-md-6">
                            <div class="v-lead">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 style="font-weight: 800; color: var(--ink); margin: 0;">{{ $assignment->lead->customer_name }}</h5>
                                    <span class="lc-tag" style="background: var(--red-light); color: var(--red);">New Inquiry</span>
                                </div>
                                <div class="mb-3">
                                    <a href="tel:{{ $assignment->lead->customer_phone }}" class="text-decoration-none d-flex align-items-center gap-2" style="color: var(--ink2); font-weight: 700;">
                                        <i class="fa fa-phone text-red"></i> {{ $assignment->lead->customer_phone }}
                                    </a>
                                </div>
                                <div class="p-3 bg-light rounded-3 italic small text-muted mb-3" style="border-left: 3px solid var(--border);">
                                    "{{ $assignment->lead->message }}"
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top small text-muted">
                                    <span><i class="fa fa-calendar mr-1"></i> {{ $assignment->created_at->format('d M, Y') }}</span>
                                    <span>{{ $assignment->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <div class="p-5 bg-white border rounded-4">
                                <i class="fa fa-inbox fa-4x text-muted mb-3"></i>
                                <h5 class="fw-bold">No leads received yet</h5>
                                <p class="text-muted">Once customers inquire about your services, they will appear here.</p>
                                <a href="{{ url('/') }}" class="see-all justify-content-center">Promote your listing →</a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @include('scripts')
</body>
</html>
