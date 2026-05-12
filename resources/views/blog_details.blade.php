<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Directing Template">
    <meta name="keywords" content="Directing, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$blog->title}} - The Prayagraj</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    @include('links')
    
    <style>
        /* Modern Blog Details CSS */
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

        .blog-hero-text {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
        }

        .blog-hero-category {
            display: inline-block;
            background: var(--primary-color);
            color: white;
            padding: 6px 20px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .blog-hero-text h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            color: #ffffff !important;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }

        .blog-hero-meta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .blog-hero-meta i {
            margin-right: 8px;
        }

        .blog-details-content {
            background: white;
            border-radius: var(--card-radius);
            padding: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }

        .blog-main-img {
            width: 100%;
            border-radius: 12px;
            margin-bottom: 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .blog-body-text {
            font-size: 1.15rem;
            line-height: 1.8;
            color: var(--text-dark);
            margin-bottom: 40px;
        }

        .blog-body-text p {
            margin-bottom: 20px;
        }
        
        .blog-body-text h2, .blog-body-text h3 {
            margin-top: 40px;
            margin-bottom: 20px;
            font-weight: 700;
            color: #1a202c;
        }

        .blog-body-text img {
            max-width: 100%;
            border-radius: 10px;
            margin: 20px 0;
        }

        .video-responsive {
            position: relative;
            overflow: hidden;
            padding-top: 56.25%; /* 16:9 Aspect Ratio */
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            margin-top: 40px;
        }

        .video-responsive iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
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

        /* Related Posts */
        .related-posts-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin: 50px 0 30px;
            color: var(--text-dark);
            border-bottom: 2px solid var(--primary-light);
            padding-bottom: 15px;
            position: relative;
        }
        
        .related-posts-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 60px;
            height: 2px;
            background: var(--primary-color);
        }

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
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .blog-category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--primary-color);
            color: white;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .blog-grid-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .blog-grid-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .blog-grid-title a {
            color: inherit;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .blog-hero-text h1 { font-size: 2.2rem; }
            .blog-details-content { padding: 30px 20px; }
            .listing-hero { padding: 100px 0 60px; }
        }
    </style>
</head>

<body>
    <x-header />

    <!-- Hero Section Begin -->
    <section class="listing-hero set-bg" data-setbg="{{asset('storage/place/yamunabridge.jpg')}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="blog-hero-text">
                        <a href="{{url('blogs/category')}}/{{$blog->category}}" class="blog-hero-category" style="text-decoration: none; color: white;">{{$blog->category}}</a>
                        <h1>{{$blog->title}}</h1>
                        <div class="blog-hero-meta">
                            <span><i class="fa fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($blog->created_at)->format('F d, Y') }}</span>
                            <span><i class="fa fa-user-circle"></i> {{$blog->written ?? 'Admin'}}</span>
                            <span><i class="fa fa-eye"></i> {{$blog->view ?? 0}} Views</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Blog Details Section Begin -->
    <section class="blog-details mb-5">
        <div class="container">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="blog-details-content">
                        @if($blog->photo1)
                        <img src="{{asset('storage/blog')}}/{{$blog->photo1}}" alt="{{$blog->title}}" class="blog-main-img">
                        @endif

                        <!-- advertisement -->
                        <div class="text-center mb-5">
                            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3421730213118812" crossorigin="anonymous"></script>
                            <ins class="adsbygoogle"
                                 style="display:block"
                                 data-ad-format="fluid"
                                 data-ad-layout-key="-fb+5w+4e-db+86"
                                 data-ad-client="ca-pub-3421730213118812"
                                 data-ad-slot="1534079145"></ins>
                            <script>
                                 (adsbygoogle = window.adsbygoogle || []).push({});
                            </script>
                        </div>
                        <!-- /advertisement -->

                        <div class="blog-body-text">
                            {!!$blog->description!!}
                        </div>

                        <!-- youtube start here -->
                        @if($blog->video)
                        <div class="video-responsive">
                            <iframe src="https://www.youtube.com/embed/{{$blog->video}}?autoplay=1&mute=1" frameborder="0" allowfullscreen></iframe>
                        </div>
                        @endif
                        <!-- youtube end here -->
                    </div>

                    <!-- Related Posts -->
                    <h3 class="related-posts-title">Related Posts</h3>
                    <div class="row">
                        @foreach($newposts as $newpost)
                        <div class="col-md-6 mb-4">
                            <div class="blog-grid-card">
                                <div class="blog-grid-img" style="background-image: url('{{asset('storage/blog')}}/{{$newpost->photo1}}');">
                                    <a href="{{url('blogs/category')}}/{{$newpost->category ?? $newpost->sub_title}}" class="blog-category-badge" style="text-decoration: none; color: white;">{{$newpost->category ?? $newpost->sub_title}}</a>
                                </div>
                                <div class="blog-grid-content">
                                    <h4 class="blog-grid-title">
                                        <a href="{{url('blog')}}/{{$newpost->slug}}">{{$newpost->title}}</a>
                                    </h4>
                                    <div class="mt-auto" style="color: var(--text-muted); font-size: 0.85rem;">
                                        <i class="fa fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($newpost->created_at)->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="blog-sidebar">
                        <x-sidebar-blog />
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Details Section End -->

    <x-footer />

    @include('scripts')
</body>
</html>