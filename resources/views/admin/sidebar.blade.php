<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="{{route('admin.dashboard')}}">
					<span class="align-middle">ThePrayagraj CMS</span>
				</a>

				<ul class="sidebar-nav">
					<li class="sidebar-header">
						Core
					</li>

					<li class="sidebar-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{route('admin.dashboard')}}">
							<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
						</a>
					</li>

					<li class="sidebar-header">
						Content Management
					</li>

					<li class="sidebar-item {{ request()->is('admin/blog*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('admin/blog')}}">
							<i class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Blog Posts</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('news*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('news/view')}}">
							<i class="align-middle" data-feather="file-text"></i> <span class="align-middle">News Articles</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('admin/media-library*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{route('admin.media-library.index')}}">
							<i class="align-middle" data-feather="image"></i> <span class="align-middle">Media Library</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('admin/events*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{route('admin.events.index')}}">
							<i class="align-middle" data-feather="calendar"></i> <span class="align-middle">Events</span>
						</a>
					</li>

					<li class="sidebar-header">
						Directory System
					</li>

					<li class="sidebar-item {{ request()->is('admin/business-listings*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('admin/business-listings')}}">
							<i class="align-middle" data-feather="briefcase"></i> <span class="align-middle">Business Listings</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('admin/categories*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('admin/categories')}}">
							<i class="align-middle" data-feather="grid"></i> <span class="align-middle">Categories</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('admin/locations*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('admin/locations')}}">
							<i class="align-middle" data-feather="map-pin"></i> <span class="align-middle">Locations</span>
						</a>
					</li>

					<li class="sidebar-header">
						User Engagement
					</li>

					<li class="sidebar-item {{ request()->is('admin/leads*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('admin/leads')}}">
							<i class="align-middle" data-feather="users"></i> <span class="align-middle">Lead Management</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('admin/contact-messages*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('admin/contact-messages')}}">
							<i class="align-middle" data-feather="message-square"></i> <span class="align-middle">Contact Form</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('admin/verifications*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('admin/verifications')}}">
							<i class="align-middle" data-feather="check-circle"></i> <span class="align-middle">Verifications</span>
						</a>
					</li>

					<li class="sidebar-header">
						System & Settings
					</li>

					<li class="sidebar-item {{ request()->is('admin/plans*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{url('admin/plans')}}">
							<i class="align-middle" data-feather="credit-card"></i> <span class="align-middle">Subscription Plans</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('admin/pages*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ url('admin/pages') }}">
							<i class="align-middle" data-feather="layout"></i> <span class="align-middle">Static Pages</span>
						</a>
					</li>

					<li class="sidebar-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
						<a class="sidebar-link" href="{{ url('admin/settings') }}">
							<i class="align-middle" data-feather="settings"></i> <span class="align-middle">Site Settings</span>
						</a>
					</li>
				</ul>
			</div>
		</nav>
