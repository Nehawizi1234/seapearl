@extends('backend.includes.layout')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h4 class="mb-1" style="font-size:18px; font-weight:600;">Gallery Images</h4>
                            <p class="mb-0 text-muted" style="font-size:13px;">
                                Manage all images shown on the frontend gallery page
                            </p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                            <i class="fas fa-upload me-1"></i> Upload Image
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- FLASH --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- GALLERY GRID --}}
        <div class="row">
            @forelse ($galleries as $g)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="overflow:hidden; border-radius:12px;">
                        <div style="position:relative; height:220px; overflow:hidden; background:#f8f9fa;">
                            @php
                                $imgSrc = str_starts_with($g->image, 'uploads/')
                                    ? asset('storage/' . $g->image)
                                    : asset($g->image);
                            @endphp
                            <img src="{{ $imgSrc }}" alt="{{ $g->title }}"
                                style="width:100%; height:100%; object-fit:cover;">

                            <span
                                style="position:absolute; top:10px; left:10px; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600;
                                background:{{ $g->is_active ? '#e3f2e3' : '#f5f5f5' }};
                                color:{{ $g->is_active ? '#1e5e3a' : '#666' }};">
                                {{ $g->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="card-body" style="padding:14px 16px;">
                            <div style="font-weight:600; color:#1e1e2d; font-size:14px; margin-bottom:4px;">
                                {{ $g->title ?? 'Untitled' }}
                            </div>
                            @if ($g->category)
                                <div style="font-size:12px; color:#8a8a8a;">
                                    {{ $g->category }}
                                </div>
                            @endif

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button class="btn btn-sm btn-outline-primary"
                                    onclick="openEditModal({{ $g->id }}, @js($g->title), @js($g->category), {{ $g->sort_order }}, {{ $g->is_active ? 1 : 0 }})">
                                    <i class="fas fa-pen"></i> Edit
                                </button>

                                <form action="{{ route('backend.gallery.destroy', $g) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete this image?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-image" style="font-size:48px; color:#ddd;"></i>
                            <p class="text-muted mt-3 mb-0">No images yet. Click <strong>Upload Image</strong> to add.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- UPLOAD MODAL --}}
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form method="POST" action="{{ route('backend.gallery.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Upload New Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label"><strong>Image</strong> <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                            <small class="text-muted">JPG, PNG, WEBP — max 5MB</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Title (optional)</strong></label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Reception Area">
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Category (optional)</strong></label>
                            <input type="text" name="category" class="form-control" placeholder="e.g. Rooms">
                        </div>

                        <div class="mb-0">
                            <label class="form-label"><strong>Sort Order</strong></label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-1"></i> Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT MODAL --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form method="POST" id="editForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label"><strong>Replace Image (optional)</strong></label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Leave empty to keep existing image</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Title</strong></label>
                            <input type="text" name="title" id="editTitle" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Category</strong></label>
                            <input type="text" name="category" id="editCategory" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Sort Order</strong></label>
                            <input type="number" name="sort_order" id="editSortOrder" class="form-control">
                        </div>

                        <div class="form-check">
                            <input type="checkbox" name="is_active" id="editIsActive" class="form-check-input"
                                value="1">
                            <label class="form-check-label" for="editIsActive">Active (shown on frontend)</label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function openEditModal(id, title, category, sortOrder, isActive) {
            document.getElementById('editForm').action = `/backend/gallery/${id}`;
            document.getElementById('editTitle').value = title || '';
            document.getElementById('editCategory').value = category || '';
            document.getElementById('editSortOrder').value = sortOrder || 0;
            document.getElementById('editIsActive').checked = isActive === 1;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>
@endsection
