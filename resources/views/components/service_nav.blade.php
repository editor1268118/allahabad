<div class="services-subnav" style="background: #fff; border-bottom: 1px solid #e2e8f0; padding: 15px 0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap gap-2">
                <!-- Home Services -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-toggle="dropdown" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-home"></i> Home Services
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ url('service-category/plumbers') }}">Plumbers</a>
                        <a class="dropdown-item" href="{{ url('service-category/electricians') }}">Electricians</a>
                        <a class="dropdown-item" href="{{ url('service-category/ac-repair') }}">AC Repair</a>
                        <a class="dropdown-item" href="{{ url('service-category/pest-control') }}">Pest Control</a>
                    </div>
                </div>

                <!-- Health -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-toggle="dropdown" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-heartbeat"></i> Health
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ url('service-category/hospitals') }}">Hospitals</a>
                        <a class="dropdown-item" href="{{ url('service-category/doctors') }}">Doctors</a>
                    </div>
                </div>

                <!-- Education -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-toggle="dropdown" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-graduation-cap"></i> Education
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ url('service-category/schools') }}">Schools</a>
                        <a class="dropdown-item" href="{{ url('service-category/colleges') }}">Colleges</a>
                        <a class="dropdown-item" href="{{ url('service-category/driving-schools') }}">Driving Schools</a>
                    </div>
                </div>

                <!-- Real Estate -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-toggle="dropdown" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-building"></i> Real Estate
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ url('service-category/real-estate-agents') }}">Agents</a>
                        <a class="dropdown-item" href="{{ url('service-category/interior-designers') }}">Interior Designers</a>
                        <a class="dropdown-item" href="{{ url('service-category/painters') }}">Painters</a>
                    </div>
                </div>

                <!-- Lifestyle -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-toggle="dropdown" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-star"></i> Lifestyle
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ url('service-category/beauty-parlours') }}">Beauty Parlours</a>
                        <a class="dropdown-item" href="{{ url('service-category/gyms') }}">Gyms</a>
                        <a class="dropdown-item" href="{{ url('service-category/wedding-photographers') }}">Photographers</a>
                    </div>
                </div>
            </div>

            <div class="flex-grow-1" style="max-width: 400px;">
                <form action="{{ url('all-services') }}" method="GET" class="position-relative">
                    <i class="fa fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                    <input type="text" id="subnavSearch" class="form-control" placeholder="Search services..." style="border-radius: 50px; padding-left: 40px; background: #f8fafc; border: 1px solid #e2e8f0;">
                </form>
            </div>
        </div>
    </div>
</div>
