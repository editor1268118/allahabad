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
                    <h3 class="fw-bold mb-4" style="color: #323232;">Profile Settings</h3>
                    
                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-4" style="background: #e8f5e9; color: #2e7d32;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-4" style="background: #ffebee; color: #c62828;">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.dashboard.profile.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control rounded-3" value="{{ old('email', $user->email) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="text" name="phone" class="form-control rounded-3" value="{{ old('phone', $user->phone) }}">
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">
                        
                        <h5 class="fw-bold mb-3" style="color: #323232;">Change Password</h5>
                        <p class="text-muted small mb-4">Leave blank if you don't want to change it.</p>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">New Password</label>
                                <input type="password" name="password" class="form-control rounded-3">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control rounded-3">
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">Save Profile Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
