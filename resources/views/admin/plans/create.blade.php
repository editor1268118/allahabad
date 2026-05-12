<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin/links')
    <title>Create Plan | Admin Dashboard</title>
</head>
<body>
    <div class="wrapper">
        @include('admin/sidebar')
        <div class="main">
            @include('admin/header')
            <main class="content">
                <div class="container-fluid p-0">
                    <div class="mb-4">
                        <a href="{{ route('admin.plans.index') }}" class="text-muted text-decoration-none">
                            <i class="fa fa-arrow-left me-1"></i> Back to Plans
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-8 mx-auto">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4 p-md-5">
                                    <h4 class="fw-bold mb-4">Create New Plan</h4>
                                    
                                    @if ($errors->any())
                                        <div class="alert alert-danger rounded-3">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <form action="{{ route('admin.plans.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Plan Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g., Premium">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Price (₹) <span class="text-danger">*</span></label>
                                                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" required placeholder="e.g., 999.00">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Duration (Days) <span class="text-danger">*</span></label>
                                                <input type="number" name="duration_days" class="form-control" value="{{ old('duration_days') }}" required placeholder="e.g., 30">
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Features (One per line)</label>
                                            <textarea name="features" class="form-control" rows="5" placeholder="Feature 1&#10;Feature 2&#10;Feature 3">{{ old('features') }}</textarea>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold">Create Plan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            @include('admin/footer')
        </div>
    </div>
    @include('admin/scripts')
</body>
</html>
