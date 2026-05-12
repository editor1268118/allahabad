<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Dashboard | ThePrayagraj.in' }}</title>

    @include('links')
    
    <style>
        body {
            font-family: 'Nunito Sans', sans-serif !important;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Nunito', sans-serif !important;
            font-weight: 800;
        }
        .sidebar-nav .list-group-item {
            border: none;
            padding: 15px 20px;
            font-weight: 700;
            color: var(--muted);
            transition: all 0.3s;
            border-radius: 12px;
            margin-bottom: 5px;
        }
        .sidebar-nav .list-group-item:hover {
            background: var(--red-light);
            color: var(--red);
        }
        .sidebar-nav .list-group-item.active {
            background: var(--red) !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(232, 35, 42, 0.2);
        }
        .card {
            border-radius: 20px;
            box-shadow: var(--shadow);
            border: 1.5px solid var(--border);
        }
    </style>
    @yield('styles')
</head>

<body style="background-color: #f8fafc;">
    <x-header />

    <div class="main-content" style="min-height: 80vh;">
        @yield('content')
    </div>

    <x-footer />
    @include('scripts')
    @yield('scripts')
</body>

</html>
