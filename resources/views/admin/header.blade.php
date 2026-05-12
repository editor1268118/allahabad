<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>

    <div class="ms-2">
        <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold border-0" style="background: rgba(67, 107, 230, 0.05);">
            <i class="align-middle me-1" data-feather="external-link"></i> View Website
        </a>
    </div>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                    <i class="align-middle" data-feather="settings"></i>
                </a>

                <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                    <i class="align-middle me-1" data-feather="user"></i>
                    <span class="text-dark">
                        @auth
                            {{ Auth::user()->name }}
                        @endauth
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow border-0">
                    <a class="dropdown-item" href="{{ url('profile') }}">
                        <i class="align-middle me-1" data-feather="user"></i> My Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ url('logout') }}" method="GET">
                        <button type="submit" class="dropdown-item text-danger fw-bold">
                            <i class="align-middle me-1" data-feather="log-out"></i> Log out
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>