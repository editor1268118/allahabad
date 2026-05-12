<!-- Search Widget -->
<div class="modern-sidebar">
    <h4 class="sidebar-title">Search</h4>
    <div class="search-box">
        <form action="#">
            <input type="text" placeholder="Search articles...">
            <button type="submit"><i class="fa fa-search"></i></button>
        </form>
    </div>
</div>

<!-- Recent Posts Widget -->
<div class="modern-sidebar">
    <h4 class="sidebar-title">Recent Posts</h4>
    <div class="recent-posts-list">
        @foreach($recents as $recent)
        <a href="{{url('blog')}}/{{$recent->slug}}" class="recent-post-item">
            <img src="{{asset('storage/blog')}}/{{$recent->photo1}}" alt="{{$recent->title}}" class="recent-post-img">
            <div class="recent-post-info">
                <h6>{{ Str::limit($recent->title, 40) }}</h6>
                <span><i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($recent->created_at)->format('M d, Y') }}</span>
            </div>
        </a>
        @endforeach
    </div>
</div>

<!-- Categories Widget -->
<div class="modern-sidebar">
    <h4 class="sidebar-title">Explore Topics</h4>
    <ul class="category-list">
        @php
            $blog_categories = \App\Models\Blog::pluck('category')->unique()->filter()->toArray();
        @endphp
        @foreach($blog_categories as $cat)
            <li><a href="{{url('blogs/category')}}/{{$cat}}">{{ ucfirst($cat) }} <span><i class="fa fa-angle-right"></i></span></a></li>
        @endforeach
    </ul>
</div>