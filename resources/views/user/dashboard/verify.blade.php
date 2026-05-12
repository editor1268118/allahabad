@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            @include('user.dashboard.sidebar')
        </div>
        <div class="col-md-9">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle mb-4" style="width: 80px; height: 80px;">
                            <i class="fa fa-shield fa-3x text-primary"></i>
                        </div>
                        <h2 class="fw-bold" style="color: #0f172a;">Business Verification</h2>
                        <p class="text-muted">Verify <strong>{{ $listing->business_name }}</strong> to build trust with customers.</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger border-0 rounded-3 mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="bg-light p-4 rounded-4 mb-5 border border-dashed border-2">
                                <h5 class="fw-bold mb-3"><i class="fa fa-info-circle text-primary me-2"></i> Why verify?</h5>
                                <ul class="small text-muted mb-0 ps-3">
                                    <li class="mb-2">Get the <strong>Verified Business</strong> badge on your profile.</li>
                                    <li class="mb-2">Rank higher in search results.</li>
                                    <li class="mb-0">Attract 5x more leads from potential customers.</li>
                                </ul>
                            </div>

                            <form action="{{ route('user.dashboard.verify.submit', $listing->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label fw-bold h6 mb-3">Upload ID Proof / Business Document</label>
                                    <div class="upload-zone p-5 border border-2 border-dashed rounded-4 text-center position-relative" style="background: #f8fafc; cursor: pointer;">
                                        <input type="file" name="document" class="position-absolute w-100 h-100 top-0 start-0 opacity-0" style="cursor: pointer;" accept=".pdf,.jpg,.jpeg,.png" required onchange="updateFileName(this)">
                                        <div id="upload-placeholder">
                                            <i class="fa fa-cloud-upload fa-3x text-muted mb-3"></i>
                                            <p class="mb-1 fw-bold text-dark">Click to upload or drag & drop</p>
                                            <p class="small text-muted">PDF, PNG, JPG or JPEG (Max 5MB)</p>
                                        </div>
                                        <div id="file-name" class="d-none">
                                            <i class="fa fa-file-text fa-3x text-primary mb-3"></i>
                                            <p class="mb-1 fw-bold text-primary" id="name-text"></p>
                                            <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="resetUpload()">Change File</button>
                                        </div>
                                    </div>
                                    @error('document')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="alert alert-warning border-0 rounded-3 mb-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-exclamation-triangle me-3 fa-lg"></i>
                                        <div class="small">
                                            Please ensure the document is clear and readable. Verification typically takes 24-48 hours.
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm">Submit for Verification</button>
                                    <a href="{{ route('user.dashboard.index') }}" class="btn btn-link text-muted" style="text-decoration: none;">Cancel and Go Back</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('upload-placeholder').classList.add('d-none');
            document.getElementById('file-name').classList.remove('d-none');
            document.getElementById('name-text').innerText = input.files[0].name;
        }
    }

    function resetUpload() {
        document.querySelector('input[name="document"]').value = '';
        document.getElementById('upload-placeholder').classList.remove('d-none');
        document.getElementById('file-name').classList.add('d-none');
    }
</script>

<style>
    .upload-zone:hover {
        background: #f1f5f9 !important;
        border-color: #3b82f6 !important;
    }
</style>
@endsection
