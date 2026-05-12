@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            @include('user.dashboard.sidebar')
        </div>
        <div class="col-md-9">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0" style="color: #323232;">Edit Business Listing</h3>
                        <a href="{{ route('user.dashboard.index') }}" class="btn btn-light rounded-pill px-3 fw-bold border"><i class="fa fa-arrow-left me-1"></i> Back</a>
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-4" style="background: #e8f5e9; color: #2e7d32;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('user.dashboard.update', $listing->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Business Name</label>
                                    <input type="text" name="business_name" class="form-control rounded-3" value="{{ old('business_name', $listing->business_name) }}" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">About the Business</label>
                                    <textarea name="description" class="form-control rounded-3" rows="5" placeholder="Tell customers about your services...">{{ old('description', $listing->description) }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label fw-bold">Phone Number</label>
                                        <input type="text" name="phone" class="form-control rounded-3" value="{{ old('phone', $listing->phone) }}" required>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label fw-bold">WhatsApp (Optional)</label>
                                        <input type="text" name="whatsapp" class="form-control rounded-3" value="{{ old('whatsapp', $listing->whatsapp) }}">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Full Address / Location</label>
                                    <input type="text" name="address" class="form-control rounded-3" value="{{ old('address', $listing->address) }}" required>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Business Photo</label>
                                    <div class="mb-3">
                                        @if($listing->photo)
                                            <img src="{{ asset('storage/business_listings/'.$listing->photo) }}" class="img-fluid rounded-4 mb-3 border" id="photo-preview" style="width: 100%; height: 200px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-4 d-flex align-items-center justify-content-center border" style="height: 200px;" id="photo-preview">
                                                <i class="fa fa-image fa-3x text-muted" style="opacity: 0.2;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <input type="file" name="photo" class="form-control rounded-3" onchange="previewImage(this)">
                                    <small class="text-muted">Max size: 2MB. Format: JPG, PNG.</small>
                                </div>

                                <div class="card border-0 rounded-4" style="background: #f8fafc;">
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-3">Listing Info</h6>
                                        <ul class="list-unstyled mb-0" style="font-size: 0.9rem;">
                                            <li class="mb-2 d-flex justify-content-between">
                                                <span class="text-muted">Category:</span>
                                                <span class="fw-bold">{{ $listing->category->name }}</span>
                                            </li>
                                            <li class="mb-2 d-flex justify-content-between">
                                                <span class="text-muted">Verification:</span>
                                                @if($listing->is_verified)
                                                    <span class="text-success fw-bold">Verified</span>
                                                @else
                                                    <span class="text-warning fw-bold">Pending Review</span>
                                                @endif
                                            </li>
                                            <li class="d-flex justify-content-between">
                                                <span class="text-muted">Rating:</span>
                                                <span class="fw-bold">{{ $listing->rating_avg ?? '0' }} ⭐</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">Save All Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('photo-preview');
                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-fluid rounded-4 mb-3 border';
                    img.id = 'photo-preview';
                    img.style = 'width: 100%; height: 200px; object-fit: cover;';
                    preview.replaceWith(img);
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
