<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin/links')
    <title>Edit Plan | Admin Dashboard</title>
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
                                    <h4 class="fw-bold mb-4">Edit Plan: {{ $plan->name }}</h4>
                                    
                                    @if ($errors->any())
                                        <div class="alert alert-danger rounded-3">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Plan Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name', $plan->name) }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Price (₹) <span class="text-danger">*</span></label>
                                                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $plan->price) }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Duration (Days) <span class="text-danger">*</span></label>
                                                <input type="number" name="duration_days" class="form-control" value="{{ old('duration_days', $plan->duration_days) }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Features (One per line)</label>
                                            @php
                                                $featuresString = is_array($plan->features) ? implode("\n", $plan->features) : '';
                                            @endphp
                                            <textarea name="features" class="form-control" rows="5">{{ old('features', $featuresString) }}</textarea>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold">Update Plan</button>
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
