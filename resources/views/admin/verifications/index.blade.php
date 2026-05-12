<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin/links')
    <style>
        .verification-card {
            transition: all 0.3s ease;
        }
        .verification-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .doc-preview {
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        @include('admin/sidebar')
        <div class="main">
            @include('admin/header')

            <main class="content">
                <div class="container-fluid p-0">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="h3 mb-0"><strong>Business</strong> Verifications</h1>
                        <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">{{ $verifications->total() }} Total Requests</span>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Business Details</th>
                                            <th>Owner / User</th>
                                            <th>Document</th>
                                            <th>Status</th>
                                            <th>Submitted At</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($verifications as $v)
                                            <tr>
                                                <td>
                                                    <div class="fw-bold text-dark h6 mb-1">{{ $v->business_name }}</div>
                                                    <div class="small text-muted">{{ $v->category->name }}</div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold">{{ $v->claimedByUser->name ?? 'N/A' }}</div>
                                                    <div class="small text-muted">{{ $v->claimedByUser->email ?? 'N/A' }}</div>
                                                </td>
                                                <td>
                                                    @if($v->verification_document)
                                                        @php $ext = pathinfo($v->verification_document, PATHINFO_EXTENSION); @endphp
                                                        @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                                            <img src="{{ asset('storage/' . $v->verification_document) }}" class="doc-preview" data-bs-toggle="modal" data-bs-target="#docModal{{ $v->id }}">
                                                        @else
                                                            <a href="{{ asset('storage/' . $v->verification_document) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                <i class="fa fa-file-pdf-o me-1"></i> View PDF
                                                            </a>
                                                        @endif
                                                    @else
                                                        <span class="text-muted small">No Document</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($v->verification_status == 'pending')
                                                        <span class="badge bg-warning text-dark">Pending</span>
                                                    @elseif($v->verification_status == 'verified')
                                                        <span class="badge bg-success">Verified</span>
                                                    @elseif($v->verification_status == 'rejected')
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="small">{{ $v->updated_at->format('M d, Y') }}</div>
                                                    <div class="small text-muted">{{ $v->updated_at->format('h:i A') }}</div>
                                                </td>
                                                <td class="text-end">
                                                    @if($v->verification_status == 'pending')
                                                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#actionModal{{ $v->id }}" data-action="approve">
                                                            Approve
                                                        </button>
                                                        <button class="btn btn-sm btn-danger ms-1" data-bs-toggle="modal" data-bs-target="#actionModal{{ $v->id }}" data-action="reject">
                                                            Reject
                                                        </button>
                                                    @else
                                                        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#actionModal{{ $v->id }}">
                                                            Update
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>

                                            <!-- Document Modal -->
                                            <div class="modal fade" id="docModal{{ $v->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Verification Document: {{ $v->business_name }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <img src="{{ asset('storage/' . $v->verification_document) }}" class="img-fluid rounded">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Action Modal -->
                                            <div class="modal fade" id="actionModal{{ $v->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ url('admin/verify-action/' . $v->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Review Verification</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Decision</label>
                                                                    <select name="action" class="form-select" required>
                                                                        <option value="approve" {{ $v->verification_status == 'verified' ? 'selected' : '' }}>Approve & Verify</option>
                                                                        <option value="reject" {{ $v->verification_status == 'rejected' ? 'selected' : '' }}>Reject Verification</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Internal Notes / Reason for Rejection</label>
                                                                    <textarea name="notes" class="form-control" rows="3" placeholder="Enter notes for the owner...">{{ $v->verification_notes }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5 text-muted">
                                                    No verification requests found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-4">
                                {{ $verifications->links() }}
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
