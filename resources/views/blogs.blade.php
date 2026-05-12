<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Directing Template">
    <meta name="keywords" content="Directing, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blogs - The Prayagraj</title>

    @include('links')
    <style>
        /* Modern Blog Listing CSS */
        :root {
            --primary-color: #066090;
            --primary-light: #e6f0f7;
            --text-dark: #2d3748;
            --text-muted: #718096;
            --bg-light: #f7fafc;
            --card-radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Inter', -apple-system, sans-serif;
        }

        .listing-hero {
            position: relative;
            background-size: cover;
            background-position: center;
            padding: 120px 0 80px;
            margin-bottom: 60px;
        }

        .listing-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(6,96,144,0.85) 0%, rgba(0,0,0,0.6) 100%);
        }

        .listing-hero-text {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
        }

        .listing-hero-text h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #ffffff !important;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }

        .listing-hero-text p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Featured Blog Card */
        .featured-blog-card {
            background: white;
            border-radius: var(--card-radius);
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 40px;
            transition: var(--transition);
            border: 1px solid rgba(0,0,0,0.02);
        }

        .featured-blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(6,96,144,0.1);
        }

        .featured-blog-img {
            height: 400px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .blog-category-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: var(--primary-color);
            color: white;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(6,96,144,0.3);
        }

        .featured-blog-content {
            padding: 40px;
        }

        .featured-blog-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .featured-blog-title a {
            color: inherit;
            text-decoration: none;
            transition: var(--transition);
        }

        .featured-blog-title a:hover {
            color: var(--primary-color);
        }

        .blog-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .blog-meta i {
            color: var(--primary-color);
            margin-right: 6px;
        }

        .featured-blog-desc {
            color: var(--text-muted);
            line-height: 1.7;
            font-size: 1.1rem;
            margin-bottom: 25px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Grid Blog Cards */
        .blog-grid-card {
            background: white;
            border-radius: var(--card-radius);
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            margin-bottom: 30px;
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .blog-grid-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.08);
        }

        .blog-grid-img {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .blog-grid-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .blog-grid-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .read-more-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            margin-top: auto;
            transition: var(--transition);
        }

        .read-more-btn:hover {
            gap: 12px;
            color: #044b70;
        }

        /* Sidebar Styles */
        .modern-sidebar {
            background: white;
            border-radius: var(--card-radius);
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
            margin-bottom: 30px;
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--primary-light);
            position: relative;
        }

        .sidebar-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 40px;
            height: 2px;
            background: var(--primary-color);
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 15px 20px;
            padding-right: 50px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: var(--bg-light);
            transition: var(--transition);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 0 0 3px rgba(6,96,144,0.1);
        }

        .search-box button {
            position: absolute;
            right: 5px;
            top: 5px;
            bottom: 5px;
            width: 45px;
            border: none;
            background: var(--primary-color);
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .search-box button:hover {
            background: #044b70;
        }

        /* Recent Posts List */
        .recent-post-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
            text-decoration: none;
            transition: var(--transition);
        }

        .recent-post-item:hover {
            transform: translateX(5px);
        }

        .recent-post-item:last-child {
            margin-bottom: 0;
        }

        .recent-post-img {
            width: 70px;
            height: 70px;
            border-radius: 10px;
            object-fit: cover;
        }

        .recent-post-info h6 {
            color: var(--text-dark);
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 5px;
            line-height: 1.3;
            transition: var(--transition);
        }

        .recent-post-item:hover .recent-post-info h6 {
            color: var(--primary-color);
        }

        .recent-post-info span {
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        /* Category List */
        .category-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .category-list li {
            margin-bottom: 12px;
        }

        .category-list a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 500;
            transition: var(--transition);
            padding: 8px 12px;
            border-radius: 8px;
        }

        .category-list a:hover {
            background: var(--primary-light);
            color: var(--primary-color);
            padding-left: 15px;
        }

        .category-list a span {
            background: white;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        /* Pagination */
        .modern-pagination {
            margin-top: 40px;
        }
        
        .modern-pagination nav > ul.pagination {
            justify-content: center;
        }

        .modern-pagination .page-item .page-link {
            border: none;
            background: white;
            color: var(--text-dark);
            margin: 0 5px;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: var(--transition);
        }

        .modern-pagination .page-item.active .page-link {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 4px 15px rgba(6,96,144,0.3);
        }

        .modern-pagination .page-item .page-link:hover:not(.active) {
            background: var(--primary-light);
            color: var(--primary-color);
        }
    </style>
</head>

<body>
    <x-header />

    <!-- Hero Section -->
    <section class="listing-hero set-bg" data-setbg="{{asset('storage/place/yamunabridge.jpg')}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="listing-hero-text">
                        <h1>{{ isset($selected_category) ? ucfirst($selected_category) . ' Stories' : 'Discover Stories & Insights' }}</h1>
                        <p>{{ isset($selected_category) ? 'Exploring the latest ' . $selected_category . ' updates and insights from Prayagraj.' : 'Read the latest news, guides, and tips about Prayagraj and beyond.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Advertisement -->
    <div class="container mb-5 text-center">
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4955139289684359" crossorigin="anonymous"></script>
        <ins class="adsbygoogle"
             style="display:inline-block;width:728px;height:90px"
             data-ad-client="ca-pub-4955139289684359"
             data-ad-slot="6488292504"></ins>
        <script>
             (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
    </div>

    <!-- Blog Section -->
    <section class="blog-section mb-5">
        <div class="container">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    
                    @foreach($blogs as $blog)
                    <!-- Featured Post -->
                    <div class="featured-blog-card">
                        <div class="featured-blog-img" style="background-image: url('{{asset('storage/blog')}}/{{$blog->photo1}}');">
                            <a href="{{url('blogs/category')}}/{{$blog->category}}" class="blog-category-badge" style="text-decoration: none; color: white;">{{$blog->category}}</a>
                        </div>
                        <div class="featured-blog-content">
                            <div class="blog-meta">
                                <span><i class="fa fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}</span>
                                <span><i class="fa fa-user-circle"></i> {{$blog->written ?? 'Admin'}}</span>
                            </div>
                            <h2 class="featured-blog-title">
                                <a href="{{url('blog')}}/{{$blog->slug}}">{{$blog->title}}</a>
                            </h2>
                            <div class="featured-blog-desc">
                                {!! strip_tags($blog->description) !!}
                            </div>
                            <a href="{{url('blog')}}/{{$blog->slug}}" class="read-more-btn">
                                Continue Reading <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                   
                    <!-- Recent Posts Grid -->
                    <div class="row">
                        @foreach($recent_blogs as $recent_blog)
                        <div class="col-md-6 mb-4">
                            <div class="blog-grid-card">
                                <div class="blog-grid-img" style="background-image: url('{{asset('storage/blog')}}/{{$recent_blog->photo1}}');">
                                    <a href="{{url('blogs/category')}}/{{$recent_blog->category}}" class="blog-category-badge" style="font-size: 0.75rem; padding: 4px 12px; top: 15px; left: 15px; text-decoration: none; color: white;">{{$recent_blog->category}}</a>
                                </div>
                                <div class="blog-grid-content">
                                    <div class="blog-meta" style="margin-bottom: 10px; font-size: 0.85rem;">
                                        <span><i class="fa fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($recent_blog->created_at)->format('M d, Y') }}</span>
                                    </div>
                                    <h3 class="blog-grid-title">
                                        <a href="{{url('blog')}}/{{$recent_blog->slug}}" style="color: inherit; text-decoration: none;">{{$recent_blog->title}}</a>
                                    </h3>
                                    <a href="{{url('blog')}}/{{$recent_blog->slug}}" class="read-more-btn">
                                        Read Article <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="modern-pagination">
                        {{ $recent_blogs->links('pagination::bootstrap-4') }}
                    </div>
                </div>
               
                <!-- Sidebar -->
                <div class="col-lg-4">
                    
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
                        <h4 class="sidebar-title">Trending Posts</h4>
                        <div class="recent-posts-list">
                            @foreach($newposts as $newpost)
                            <a href="{{url('blog')}}/{{$newpost->slug}}" class="recent-post-item">
                                <img src="{{asset('storage/blog')}}/{{$newpost->photo1}}" alt="{{$newpost->title}}" class="recent-post-img">
                                <div class="recent-post-info">
                                    <h6>{{ Str::limit($newpost->title, 40) }}</h6>
                                    <span><i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($newpost->created_at)->format('M d, Y') }}</span>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                       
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
                    
                </div>
            </div>
        </div>
    </section>

    <x-footer/>

   @include('scripts')
</body>
</html>