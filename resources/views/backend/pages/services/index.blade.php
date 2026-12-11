@extends('backend.includes.layout')

@section('css')
    <style>
         /* ============================================================
           PAGINATION — THEME OVERRIDE (DEEP)
           ============================================================ */
        body #blogsTable_wrapper .dataTables_paginate,
        body #servicesTable_wrapper .dataTables_paginate {
            padding: 16px 24px !important;
            display: flex !important;
            justify-content: flex-end !important;
        }

        body #blogsTable_wrapper .dataTables_paginate ul.pagination,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination.pagination-primary,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination.no-bg,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination.pagination-primary,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination.no-bg {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 4px !important;
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
        }

        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.page-item,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.paginate_button,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.page-item,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.paginate_button {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 36px !important;
            height: 36px !important;
            padding: 0 !important;
            margin: 0 !important;
            list-style: none !important;
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            position: static !important;
        }

        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li > a,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li > span,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.page-item > a.page-link,
        body #blogsTable_wrapper .dataTables_paginate .paginate_button > a,
        body #blogsTable_wrapper .dataTables_paginate .paginate_button,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li > a,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li > span,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.page-item > a.page-link,
        body #servicesTable_wrapper .dataTables_paginate .paginate_button > a,
        body #servicesTable_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 36px !important;
            height: 36px !important;
            padding: 0 12px !important;
            margin: 0 !important;
            border-radius: 8px !important;
            border: 1px solid #e1e4e8 !important;
            background: #fff !important;
            background-image: none !important;
            color: #495057 !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            line-height: 1 !important;
            text-decoration: none !important;
            text-shadow: none !important;
            box-shadow: none !important;
            cursor: pointer !important;
            transition: all .15s ease !important;
            box-sizing: border-box !important;
            outline: none !important;
        }

        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li > a:hover,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.page-item > a.page-link:hover,
        body #blogsTable_wrapper .dataTables_paginate .paginate_button:hover,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li > a:hover,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.page-item > a.page-link:hover,
        body #servicesTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: #fdf9f3 !important;
            border-color: #b98432 !important;
            color: #b98432 !important;
        }

        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.active > a,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.active > span,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.page-item.active > a.page-link,
        body #blogsTable_wrapper .dataTables_paginate .paginate_button.current,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.active > a,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.active > span,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.page-item.active > a.page-link,
        body #servicesTable_wrapper .dataTables_paginate .paginate_button.current {
            background: #b98432 !important;
            background-image: none !important;
            border-color: #b98432 !important;
            color: #fff !important;
            box-shadow: 0 2px 6px rgba(185, 132, 50, .25) !important;
            font-weight: 600 !important;
        }

        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.disabled > a,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.disabled > span,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li.page-item.disabled > a.page-link,
        body #blogsTable_wrapper .dataTables_paginate .paginate_button.disabled,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.disabled > a,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.disabled > span,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li.page-item.disabled > a.page-link,
        body #servicesTable_wrapper .dataTables_paginate .paginate_button.disabled {
            background: #f8f9fa !important;
            background-image: none !important;
            border-color: #e1e4e8 !important;
            color: #adb5bd !important;
            opacity: .6 !important;
            cursor: not-allowed !important;
            box-shadow: none !important;
            transform: none !important;
        }

        /* ============================================================
           DATATABLE — CLEAN LAYOUT
           ============================================================ */
        .dataTables_wrapper .dataTables_length {
            padding: 16px 24px 8px;
            font-size: 13px;
            color: #6c757d;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #e1e4e8;
            border-radius: 6px;
            padding: 4px 24px 4px 10px;
            font-size: 13px;
            margin: 0 6px;
        }

        .dataTables_wrapper .dataTables_filter {
            padding: 16px 24px 8px;
            text-align: right;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e1e4e8;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 13px;
            min-width: 220px;
            transition: all .15s ease;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #b98432;
            box-shadow: 0 0 0 3px rgba(185, 132, 50, .1);
            outline: none;
        }

        .dataTables_wrapper .dataTables_info {
            padding: 20px 24px !important;
            font-size: 13.5px;
            color: #7e7e7e;
        }

        .dataTables_wrapper .row:last-child {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center !important;
            justify-content: space-between;
            margin: 0 !important;
        }

        .dataTables_wrapper .row:last-child > div {
            width: auto !important;
            max-width: none !important;
            flex: 0 0 auto !important;
            padding: 0 !important;
        }

        .dataTables_wrapper .row:last-child > div:first-child {
            flex: 1 1 auto !important;
        }
        .service-table thead th {
            background: #fafafa;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #495057;
            padding: 14px 16px;
            border-bottom: 1px solid #eaeaea;
        }

        .service-table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #f4f4f4;
        }

        .service-table tbody tr:hover {
            background: #fafafa;
        }

        .form-section {
            border-bottom: 1px solid #f1f3f5;
            padding: 20px 0;
        }

        .form-section:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .form-section-title {
            font-size: 13px;
            font-weight: 700;
            color: #b98432;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-section-title::before {
            content: "";
            width: 3px;
            height: 16px;
            background: #b98432;
            border-radius: 2px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e1e4e8;
            font-size: 14px;
            padding: 9px 14px;
        }

        .form-control:focus {
            border-color: #b98432;
            box-shadow: 0 0 0 3px rgba(185, 132, 50, .1);
        }

        #addModal .modal-content,
        #editModal .modal-content {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .15);
            overflow: hidden;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
        }

        #addModal .modal-header,
        #editModal .modal-header {
            padding: 20px 28px;
            background: linear-gradient(135deg, #fafbfc 0%, #f5f6f8 100%);
            border-bottom: 1px solid #e9ecef;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        #addModal .modal-title,
        #editModal .modal-title {
            font-size: 17px;
            font-weight: 700;
            color: #1e1e2d;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #addModal .modal-body,
        #editModal .modal-body {
            padding: 24px 28px 8px;
            overflow-y: auto;
            flex: 1;
            background: #fff;
        }

        #addModal .modal-footer,
        #editModal .modal-footer {
            padding: 18px 28px;
            background: #fafbfc;
            border-top: 1px solid #e9ecef;
            flex-shrink: 0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            position: sticky;
            bottom: 0;
            z-index: 10;
        }

        #addModal .modal-footer .btn,
        #editModal .modal-footer .btn {
            padding: 9px 22px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
        }

        #addModal .modal-footer .btn-primary,
        #editModal .modal-footer .btn-primary {
            background: #b98432;
            border-color: #b98432;
            box-shadow: 0 2px 6px rgba(185, 132, 50, .25);
        }

        #addModal .modal-footer .btn-primary:hover,
        #editModal .modal-footer .btn-primary:hover {
            background: #a67328;
            border-color: #a67328;
            transform: translateY(-1px);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h4 class="mb-1" style="font-size:18px; font-weight:600;">Services</h4>
                            <p class="mb-0 text-muted" style="font-size:13px;">
                                Manage Cab & Ferry services shown on frontend
                            </p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"
                            style="background:#b98432; border-color:#b98432;">
                            <i class="fas fa-plus me-1"></i> Add New Service
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                           <table class="table service-table display mb-0" id="servicesTable">
                                <thead>
                                    <tr>
                                        <th style="width:60px;">#</th>
                                        <th style="width:90px;">Image</th>
                                        <th>Title</th>
                                        <th style="width:110px;">Category</th>
                                        <th style="width:100px;">Status</th>
                                        <th style="width:140px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($services as $i => $s)
                                        @php
                                            $imgSrc = str_starts_with($s->image, 'uploads/')
                                                ? asset('storage/' . $s->image)
                                                : asset($s->image);
                                        @endphp
                                        <tr>
                                            <td class="text-muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                            <td>
                                                <img src="{{ $imgSrc }}" alt=""
                                                    style="width:70px; height:50px; object-fit:cover; border-radius:6px;">
                                            </td>
                                            <td>
                                                <strong style="color:#1e1e2d;">{{ $s->title }}</strong>
                                                @if ($s->description)
                                                    <div style="font-size:12px; color:#8a8a8a;">
                                                        {{ \Illuminate\Support\Str::limit($s->description, 70) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $s->category == 'cab' ? 'primary' : 'info' }}">
                                                    {{ strtoupper($s->category) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($s->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    onclick="openEditModal(
                                                    {{ $s->id }},
                                                    @js($s->category),
                                                    @js($s->title),
                                                    @js($s->description),
                                                    @js($s->icon),
                                                    @js($s->button_text),
                                                    @js($s->button_modal),
                                                    {{ $s->sort_order }},
                                                    {{ $s->is_active ? 1 : 0 }},
                                                    @js($s->image ? (str_starts_with($s->image, 'uploads/') ? asset('storage/' . $s->image) : asset($s->image)) : '')
                                                )">
                                                    <i class="fas fa-pen"></i>
                                                </button>

                                                <form action="{{ route('backend.services.destroy', $s) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Delete this service?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                No services yet. Click "Add New Service" to create one.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ADD MODAL --}}
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <form method="POST" action="{{ route('backend.services.store') }}" enctype="multipart/form-data"
                    id="addForm" style="display:flex; flex-direction:column; max-height:92vh;">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle" style="color:#b98432;"></i>
                            Add New Service
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="form-section">
                            <div class="form-section-title">Basic Information</div>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" placeholder="e.g. Hatchback"
                                        required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <select name="category" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="cab">Cab</option>
                                        <option value="ferry">Ferry</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Image <span class="text-danger">*</span></label>
                                    <input type="file" name="image" class="form-control" accept="image/*" required
                                        onchange="previewImage(event, 'addPreview')">
                                    <small class="text-muted">JPG, PNG, WEBP — max 5MB</small>

                                    <div id="addPreviewWrapper" style="margin-top:12px; display:none;">
                                        <img id="addPreview" src="" alt="Preview"
                                            style="max-width:100%; max-height:150px; border-radius:8px; border:1px solid #e1e4e8; padding:4px; background:#fafbfc;">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Icon Class</label>
                                    <input type="text" name="icon" class="form-control"
                                        placeholder="e.g. icon-taxi">
                                    <small class="text-muted">Optional</small>
                                </div>

                                <div class="col-md-12 mb-0">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" rows="3" class="form-control" placeholder="Short description shown on card"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Call To Action</div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" name="button_text" class="form-control" value="Book Now">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Modal Target</label>
                                    <select name="button_modal" class="form-control">
                                        <option value="cabBookingModal">Cab Booking Modal</option>
                                        <option value="ferryBookingModal">Ferry Booking Modal</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Settings</div>
                            <div class="row">
                                <div class="col-md-6 mb-0">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" name="sort_order" class="form-control" value="0">
                                    <small class="text-muted">Lower = earlier position</small>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Service
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT MODAL --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <form method="POST" id="editForm" enctype="multipart/form-data"
                    style="display:flex; flex-direction:column; max-height:92vh;">

                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit" style="color:#b98432;"></i>
                            Edit Service
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="form-section">
                            <div class="form-section-title">Basic Information</div>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" id="eTitle" class="form-control">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Category</label>
                                    <select name="category" id="eCategory" class="form-control">
                                        <option value="cab">Cab</option>
                                        <option value="ferry">Ferry</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Current Image</label>
                                    <div id="editCurrentImageWrapper" style="margin-bottom:10px;">
                                        <img id="editCurrentImage" src="" alt="Current"
                                            style="max-width:100%; max-height:150px; border-radius:8px; border:1px solid #e1e4e8; padding:4px; background:#fafbfc;">
                                    </div>

                                    <label class="form-label">Replace Image (optional)</label>
                                    <input type="file" name="image" class="form-control" accept="image/*"
                                        onchange="previewImage(event, 'editPreview')">

                                    <div id="editPreviewWrapper" style="margin-top:12px; display:none;">
                                        <img id="editPreview" src="" alt="New Preview"
                                            style="max-width:100%; max-height:150px; border-radius:8px; border:1px solid #b98432; padding:4px; background:#fdf9f3;">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Icon Class</label>
                                    <input type="text" name="icon" id="eIcon" class="form-control">
                                </div>

                                <div class="col-md-12 mb-0">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" id="eDesc" rows="3" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Call To Action</div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" name="button_text" id="eBtnText" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Modal Target</label>
                                    <select name="button_modal" id="eBtnModal" class="form-control">
                                        <option value="cabBookingModal">Cab Booking Modal</option>
                                        <option value="ferryBookingModal">Ferry Booking Modal</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">Settings</div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" name="sort_order" id="eSortOrder" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" id="eIsActive" class="form-check-input"
                                            value="1">
                                        <label class="form-check-label" for="eIsActive">
                                            Active (shown on frontend)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function previewImage(event, previewId) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
                document.getElementById(previewId + 'Wrapper').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        function openEditModal(id, category, title, description, icon, buttonText, buttonModal,
            sortOrder, isActive, currentImageUrl) {

            document.getElementById('editForm').action = `/backend/services/${id}`;
            document.getElementById('eCategory').value = category || 'cab';
            document.getElementById('eTitle').value = title || '';
            document.getElementById('eDesc').value = description || '';
            document.getElementById('eIcon').value = icon || '';
            document.getElementById('eBtnText').value = buttonText || 'Book Now';
            document.getElementById('eBtnModal').value = buttonModal || 'cabBookingModal';
            document.getElementById('eSortOrder').value = sortOrder || 0;
            document.getElementById('eIsActive').checked = isActive === 1;

            const currentImg = document.getElementById('editCurrentImage');
            const currentWrapper = document.getElementById('editCurrentImageWrapper');
            if (currentImageUrl) {
                currentImg.src = currentImageUrl;
                currentWrapper.style.display = 'block';
            } else {
                currentWrapper.style.display = 'none';
            }

            document.getElementById('editPreviewWrapper').style.display = 'none';
            document.getElementById('editPreview').src = '';

            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
        $(document).ready(function() {
            if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#servicesTable')) {
                $('#servicesTable').DataTable({
                    responsive: true,
                    autoWidth: false,
                    order: [
                        [0, 'asc']
                    ],
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    pagingType: 'full_numbers',
                    dom: '<"row mb-3"<"col-md-6"l><"col-md-6"f>>' +
                        '<"row"<"col-md-12"tr>>' +
                        '<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
                    language: {
                        search: "",
                        searchPlaceholder: "Search services...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No services found",
                        infoFiltered: "(filtered from _MAX_ total)",
                        zeroRecords: "No matching services",
                        emptyTable: "No services available",
                        paginate: {
                            first: "«",
                            previous: "‹",
                            next: "›",
                            last: "»"
                        }
                    },
                    columnDefs: [{
                        orderable: false,
                        targets: [5]
                    }]
                });
            }
        });
    </script>
@endsection
