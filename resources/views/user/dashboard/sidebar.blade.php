<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4 text-center border-bottom">
        <div class="bg-red-light text-red rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem; font-weight: 900; background: var(--red-light) !important; color: var(--red) !important;">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <h5 class="fw-bold mb-0" style="color: var(--ink);">{{ auth()->user()->name }}</h5>
        <small class="text-muted">Business Owner</small>
    </div>
    <div class="sidebar-nav p-2">
        <a href="{{ route('user.dashboard.index') }}" class="list-group-item list-group-item-action border-0 {{ request()->routeIs('user.dashboard.index') ? 'active' : '' }}">
            <i class="fa fa-th-large me-2"></i> My Businesses
        </a>
        <a href="{{ route('user.dashboard.leads') }}" class="list-group-item list-group-item-action border-0 {{ request()->routeIs('user.dashboard.leads') ? 'active' : '' }}">
            <i class="fa fa-envelope-open me-2"></i> Leads & Inquiries
        </a>
        <a href="{{ route('user.dashboard.profile') }}" class="list-group-item list-group-item-action border-0 {{ request()->routeIs('user.dashboard.profile') ? 'active' : '' }}">
            <i class="fa fa-user me-2"></i> Profile Settings
        </a>
        <form action="/logout" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="list-group-item list-group-item-action border-0 text-danger w-100 text-start bg-transparent">
                <i class="fa fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>
</div>
