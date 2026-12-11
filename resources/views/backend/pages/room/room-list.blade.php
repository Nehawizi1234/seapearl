@extends('backend.includes.layout')

@section('css')
    <style>
        /* ============================================================
                       PAGINATION — THEME OVERRIDE (DEEP)
                       ============================================================ */
        body #roomsTable_wrapper .dataTables_paginate,
        body #bookingsTable_wrapper .dataTables_paginate {
            padding: 16px 24px !important;
            display: flex !important;
            justify-content: flex-end !important;
        }

        body #roomsTable_wrapper .dataTables_paginate ul.pagination,
        body #bookingsTable_wrapper .dataTables_paginate ul.pagination {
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

        body #roomsTable_wrapper .dataTables_paginate ul.pagination>li,
        body #bookingsTable_wrapper .dataTables_paginate ul.pagination>li {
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
        }

        body #roomsTable_wrapper .dataTables_paginate .paginate_button,
        body #bookingsTable_wrapper .dataTables_paginate .paginate_button {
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
            cursor: pointer !important;
            box-sizing: border-box !important;
        }

        body #roomsTable_wrapper .dataTables_paginate .paginate_button:hover,
        body #bookingsTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: #fdf9f3 !important;
            border-color: #b98432 !important;
            color: #b98432 !important;
        }

        body #roomsTable_wrapper .dataTables_paginate .paginate_button.current,
        body #bookingsTable_wrapper .dataTables_paginate .paginate_button.current {
            background: #b98432 !important;
            border-color: #b98432 !important;
            color: #fff !important;
            font-weight: 600 !important;
        }

        body #roomsTable_wrapper .dataTables_paginate .paginate_button.disabled,
        body #bookingsTable_wrapper .dataTables_paginate .paginate_button.disabled {
            background: #f8f9fa !important;
            border-color: #e1e4e8 !important;
            color: #adb5bd !important;
            opacity: .6 !important;
            cursor: not-allowed !important;
        }

        /* DataTables clean layout */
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

        :root {
            --room-gold: #b98432;
            --room-gold-dark: #9b6820;
        }

        .room-table thead th {
            background: #fafafa;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #495057;
            padding: 14px 16px;
            border-bottom: 1px solid #eaeaea;
        }

        .room-table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #f4f4f4;
        }

        .room-table tbody tr:hover {
            background: #fafafa;
        }

        /* FORM */
        .form-section {
            background: #fff;
            border: 1px solid #f1f3f5;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 18px;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #1e1e2d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f3f5;
        }

        .form-section-title i {
            color: var(--room-gold);
            font-size: 16px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 8px;
            display: block;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1.5px solid #e1e4e8;
            font-size: 14px;
            padding: 10px 14px;
            transition: all 0.2s ease;
            background: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--room-gold);
            box-shadow: 0 0 0 4px rgba(185, 132, 50, 0.1);
            outline: none;
        }

        /* Upload Area */
        .upload-area {
            display: block;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 32px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: #fafbfc;
            margin-bottom: 12px;
        }

        .upload-area:hover {
            border-color: var(--room-gold);
            background: #fdf9f3;
        }

        .upload-area-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .upload-area-content i {
            font-size: 32px;
            color: var(--room-gold);
            margin-bottom: 4px;
        }

        .upload-title {
            font-size: 14px;
            font-weight: 600;
            color: #343a40;
        }

        .upload-hint {
            font-size: 12px;
            color: #8a8a8a;
        }

        /* Existing Images */
        .existing-images-box {
            background: #f0f9f4;
            border: 1px solid #d1f0d8;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 14px;
        }

        .existing-images-header {
            font-size: 13px;
            font-weight: 600;
            color: #156f2a;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .existing-images-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .existing-image-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .existing-image-item img {
            width: 100px;
            height: 75px;
            object-fit: cover;
            display: block;
        }

        .image-badge {
            position: absolute;
            top: 4px;
            left: 4px;
            background: var(--room-gold);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            letter-spacing: 0.3px;
        }

        .image-remove-btn {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(220, 53, 69, 0.95);
            color: #fff;
            border: 2px solid #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
            transition: all 0.15s;
            padding: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .image-remove-btn:hover {
            background: #dc3545;
            transform: scale(1.1);
        }

        /* Preview Grid (with remove button) */
        .preview-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid var(--room-gold);
            box-shadow: 0 2px 8px rgba(185, 132, 50, 0.2);
            background: #fff;
        }

        .preview-item img {
            width: 100px;
            height: 75px;
            object-fit: cover;
            display: block;
        }

        /* Repeater */
        .repeater-row {
            background: #fafbfc;
            border: 1.5px solid #f1f3f5;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 12px;
            transition: all 0.2s;
        }

        .repeater-row:hover {
            border-color: #e1e4e8;
            background: #fff;
        }

        .repeater-row .form-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .repeater-row .form-control {
            background: #fff;
            font-size: 13px;
            padding: 8px 12px;
        }

        .remove-row {
            color: #dc3545;
            cursor: pointer;
            font-size: 16px;
            padding: 6px 10px;
            border-radius: 6px;
            transition: all 0.15s;
        }

        .remove-row:hover {
            background: #fde8ea;
            color: #a71d2a;
        }

        .add-row-btn {
            border: 1.5px dashed var(--room-gold);
            color: var(--room-gold);
            background: #fdf9f3;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .add-row-btn:hover {
            background: var(--room-gold);
            color: #fff;
            border-color: var(--room-gold);
        }

        .room-thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eaeaea;
        }

        .badge-status-active {
            background: #d1f0d8;
            color: #156f2a;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-status-inactive {
            background: #f0e1e1;
            color: #8a3535;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Modal */
        #addRoomModal .modal-content,
        #editRoomModal .modal-content {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .15);
            overflow: hidden;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
        }

        #addRoomModal .modal-header,
        #editRoomModal .modal-header {
            padding: 20px 28px;
            background: linear-gradient(135deg, #fafbfc 0%, #f5f6f8 100%);
            border-bottom: 1px solid #e9ecef;
            flex-shrink: 0;
        }

        #addRoomModal .modal-title,
        #editRoomModal .modal-title {
            font-size: 17px;
            font-weight: 700;
            color: #1e1e2d;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #addRoomModal .modal-body,
        #editRoomModal .modal-body {
            padding: 20px 24px;
            overflow-y: auto;
            flex: 1;
            background: #f8f9fa;
        }

        #addRoomModal .modal-footer,
        #editRoomModal .modal-footer {
            padding: 16px 24px;
            background: #fff;
            border-top: 1px solid #f1f3f5;
            flex-shrink: 0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        #addRoomModal .modal-footer .btn,
        #editRoomModal .modal-footer .btn {
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
        }

        #addRoomModal .modal-footer .btn-primary,
        #editRoomModal .modal-footer .btn-primary {
            background: var(--room-gold);
            border-color: var(--room-gold);
            box-shadow: 0 2px 8px rgba(185, 132, 50, 0.3);
        }

        #addRoomModal .modal-footer .btn-primary:hover,
        #editRoomModal .modal-footer .btn-primary:hover {
            background: var(--room-gold-dark);
            border-color: var(--room-gold-dark);
            transform: translateY(-1px);
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h4 class="mb-1" style="font-size:18px; font-weight:600;">Rooms</h4>
                            <p class="mb-0 text-muted" style="font-size:13px;">
                                Manage room types, rate plans, amenities and total inventory
                            </p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal"
                            style="background:#b98432; border-color:#b98432;">
                            <i class="fas fa-plus me-1"></i> Add New Room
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
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Table --}}
        <div class="row">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table room-table display mb-0" id="roomsTable">
                                <thead>
                                    <tr>
                                        <th style="width:60px;">#</th>
                                        <th style="width:100px;">Image</th>
                                        <th style="width:210px;">Room</th>
                                        <th style="width:110px;">Total Rooms</th>
                                        <th style="width:110px;">Base Adults</th>
                                        <th style="width:110px;">Max Guests</th>
                                        <th style="width:100px;">Rate Plans</th>
                                        <th style="width:100px;">Status</th>
                                        <th style="width:150px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rooms as $i => $room)
                                       @php
    $firstImg = $room->featured_image ?? ($room->images[0] ?? null);
    $imgSrc = $firstImg
        ? (str_starts_with($firstImg, 'uploads/')
            ? asset('storage/' . $firstImg)
            : asset($firstImg))
        : asset('assets/images/resources/about1.png');
@endphp
                                        <tr>
                                            <td class="text-muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                            <td><img src="{{ $imgSrc }}" class="room-thumb" alt=""></td>
                                            <td>
                                                <strong style="color:#1e1e2d;">{{ $room->name }}</strong>
                                                @if ($room->price)
                                                    <div style="font-size:12px; color:#8a8a8a;">{{ $room->price }} / night
                                                    </div>
                                                @endif
                                            </td>
                                            <td><span class="badge bg-primary">{{ $room->total_rooms }} rooms</span></td>
                                            <td>{{ $room->base_adults }}</td>
                                            <td>{{ $room->max_guests }}</td>
                                            <td><span class="badge bg-info">{{ $room->ratePlans->count() }} plans</span>
                                            </td>
                                            <td>
                                                @if ($room->is_active)
                                                    <span class="badge-status-active">Active</span>
                                                @else
                                                    <span class="badge-status-inactive">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    onclick="openEditRoom({{ $room->id }})">
                                                    <i class="fas fa-pen"></i>
                                                </button>
                                                <form action="{{ route('backend.rooms.destroy', $room) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Delete this room?')">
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
                                            <td colspan="9" class="text-center py-5 text-muted">
                                                No rooms yet. Click "Add New Room" to create one.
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
    <div class="modal fade" id="addRoomModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <form method="POST" action="{{ route('backend.rooms.store') }}" enctype="multipart/form-data"
                    style="display:flex; flex-direction:column; max-height:92vh;" id="addRoomForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle" style="color:#b98432;"></i>
                            Add New Room
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @include('backend.pages.room._form', ['room' => null, 'prefix' => 'add'])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Room
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT MODAL --}}
    <div class="modal fade" id="editRoomModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <form method="POST" id="editRoomForm" enctype="multipart/form-data"
                    style="display:flex; flex-direction:column; max-height:92vh;">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit" style="color:#b98432;"></i>
                            Edit Room
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="editRoomBody"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cancel</button>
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
        // =====================================================
        // PREVIEW IMAGES (Add modal) — PARALLEL ADD
        // =====================================================
        function previewRoomImages(event) {
            const preview = document.getElementById('roomImagesPreview');
            if (!preview) return;

            const files = Array.from(event.target.files);
            if (files.length === 0) return;

            // Append new images to existing preview (parallel add)
            files.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'preview-item';
                    div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="image-remove-btn" 
                        onclick="this.closest('.preview-item').remove(); syncFileInput();" 
                        title="Remove">✕</button>
                `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });


            syncFileInput();
        }

        // Track all selected files across multiple selections
        let allSelectedFiles = [];

        function handleImagesSelect(event) {
            const input = event.target;
            const newFiles = Array.from(input.files);

            // Add to allSelectedFiles
            newFiles.forEach(file => {
                allSelectedFiles.push(file);
            });

            // Render preview for NEW files only (append)
            const preview = document.getElementById('roomImagesPreview');
            newFiles.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'preview-item';
                    div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="image-remove-btn" 
                        onclick="removeSelectedImage(this, '${file.name}', ${file.size});" 
                        title="Remove">✕</button>
                `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });

            // Reset input value so same file can be selected again
            input.value = '';
        }

        // Remove image from preview + allSelectedFiles
        function removeSelectedImage(btnElement, fileName, fileSize) {
            // Remove from DOM
            btnElement.closest('.preview-item').remove();

            // Remove from allSelectedFiles
            const idx = allSelectedFiles.findIndex(f => f.name === fileName && f.size === fileSize);
            if (idx > -1) allSelectedFiles.splice(idx, 1);
        }

        // Before form submit — inject allSelectedFiles into the input via DataTransfer
        function syncFilesBeforeSubmit(formElement) {
            const input = formElement.querySelector('input[name="images[]"]');
            if (!input) return;

            const dt = new DataTransfer();
            allSelectedFiles.forEach(file => {
                dt.items.add(file);
            });
            input.files = dt.files;
        }

        // Reset allSelectedFiles when add modal opens
        document.addEventListener('DOMContentLoaded', function() {
            const addModal = document.getElementById('addRoomModal');
            if (addModal) {
                addModal.addEventListener('show.bs.modal', function() {
                    allSelectedFiles = [];
                    const preview = document.getElementById('roomImagesPreview');
                    if (preview) preview.innerHTML = '';
                });
            }
        });

        // =====================================================
        // EDIT MODAL — Existing image delete tracking
        // =====================================================
        let deletedImages = [];
        let editSelectedFiles = [];

        function removeExistingImage(btnElement, imagePath) {
            // Add to deleted list
            deletedImages.push(imagePath);

            // Remove from DOM with fade
            const item = btnElement.closest('.existing-image-item');
            item.style.transition = 'all 0.3s';
            item.style.opacity = '0';
            item.style.transform = 'scale(0.7)';
            setTimeout(() => item.remove(), 300);

            // Add hidden input with deleted path
            const form = document.getElementById('editRoomForm');
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'deleted_images[]';
            input.value = imagePath;
            input.className = 'deleted-image-input';
            form.appendChild(input);
        }

        // =====================================================
        // REPEATER HELPERS
        // =====================================================
        function addRatePlanRow(containerId, data = {}) {
            const c = document.getElementById(containerId);
            if (!c) return;
            const idx = c.querySelectorAll('.repeater-row').length;
            const html = `
            <div class="repeater-row">
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label">Plan Name</label>
                        <input type="text" name="rate_plans[${idx}][name]" class="form-control"
                            value="${data.name || ''}" placeholder="e.g. Room With Breakfast">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Badge (optional)</label>
                        <input type="text" name="rate_plans[${idx}][badge]" class="form-control"
                            value="${data.badge || ''}" placeholder="Most Booked">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="rate_plans[${idx}][price]" class="form-control"
                            value="${data.price || ''}" placeholder="₹2,500">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <i class="fas fa-trash remove-row" onclick="this.closest('.repeater-row').remove()"></i>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Old Price</label>
                        <input type="text" name="rate_plans[${idx}][old_price]" class="form-control"
                            value="${data.old_price || ''}" placeholder="₹3,125">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Offer</label>
                        <input type="text" name="rate_plans[${idx}][offer]" class="form-control"
                            value="${data.offer || ''}" placeholder="20% OFF">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">Features (one per line)</label>
                        <textarea name="rate_plans[${idx}][features]" class="form-control" rows="2"
                            placeholder="Breakfast included&#10;Free cancellation">${(data.features || []).join('\n')}</textarea>
                    </div>
                </div>
            </div>`;
            c.insertAdjacentHTML('beforeend', html);
        }

        function addAmenityRow(containerId, data = {}, type = 'amenity') {
            const c = document.getElementById(containerId);
            if (!c) return;
            const idx = c.querySelectorAll('.repeater-row').length;
            const label = type === 'amenity' ? 'Amenity' : 'Service';
            const fieldName = type === 'amenity' ? 'amenities' : 'services';

            const html = `
            <div class="repeater-row">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Icon Class</label>
                        <input type="text" name="${fieldName}[${idx}][icon]" class="form-control"
                            value="${data.icon || ''}" placeholder="fas fa-wifi">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">${label} Name</label>
                        <input type="text" name="${fieldName}[${idx}][name]" class="form-control"
                            value="${data.name || ''}" placeholder="Free Wi-Fi">
                    </div>
                    <div class="col-md-1 text-end">
                        <i class="fas fa-trash remove-row" onclick="this.closest('.repeater-row').remove()"></i>
                    </div>
                </div>
            </div>`;
            c.insertAdjacentHTML('beforeend', html);
        }

        // =====================================================
        // INIT
        // =====================================================
        document.addEventListener('DOMContentLoaded', function() {
            addRatePlanRow('addRatePlansContainer');
            addAmenityRow('addAmenitiesContainer', {}, 'amenity');
            addAmenityRow('addServicesContainer', {}, 'service');

            // Hook add form submit
            const addForm = document.getElementById('addRoomForm');
            if (addForm) {
                addForm.addEventListener('submit', function() {
                    syncFilesBeforeSubmit(addForm);
                });
            }
            const editForm = document.getElementById('editRoomForm');
            if (editForm) {
                editForm.addEventListener('submit', function() {
                    syncEditFilesBeforeSubmit(editForm);
                });
            }
        });

        // =====================================================
        // OPEN EDIT ROOM
        // =====================================================
        function openEditRoom(roomId) {
            deletedImages = []; // reset
            editSelectedFiles = [];

            fetch(`/backend/rooms/${roomId}/edit-data`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    const form = document.getElementById('editRoomForm');
                    form.action = `/backend/rooms/${roomId}`;

                    // Remove old deleted images hidden inputs
                    form.querySelectorAll('.deleted-image-input').forEach(el => el.remove());

                    const body = document.getElementById('editRoomBody');
                    body.innerHTML = buildEditFormHTML(data);
                    // Reset new-image preview
                    const previewEl = document.getElementById('editImagesPreview');
                    if (previewEl) previewEl.innerHTML = ''; // ← NAYA reset

                    const rpCont = document.getElementById('editRatePlansContainer');
                    const amCont = document.getElementById('editAmenitiesContainer');
                    const svCont = document.getElementById('editServicesContainer');

                    rpCont.innerHTML = '';
                    amCont.innerHTML = '';
                    svCont.innerHTML = '';

                    (data.rate_plans || []).forEach(p => addRatePlanRow('editRatePlansContainer', p));
                    (data.amenities || []).forEach(a => addAmenityRow('editAmenitiesContainer', a, 'amenity'));
                    (data.services || []).forEach(s => addAmenityRow('editServicesContainer', s, 'service'));

                    if (!data.rate_plans || data.rate_plans.length === 0) addRatePlanRow('editRatePlansContainer');
                    if (!data.amenities || data.amenities.length === 0) addAmenityRow('editAmenitiesContainer', {},
                        'amenity');
                    if (!data.services || data.services.length === 0) addAmenityRow('editServicesContainer', {},
                        'service');

                    new bootstrap.Modal(document.getElementById('editRoomModal')).show();
                })
                .catch(err => {
                    console.error(err);
                    alert('Failed to load room data.');
                });
        }

        // Preview new images in edit modal (PARALLEL)
        function previewEditImages(event) {
            const input = event.target;
            const preview = document.getElementById('editImagesPreview');
            if (!preview) return;

            const newFiles = Array.from(input.files);
            if (newFiles.length === 0) return;

            // Accumulate into editSelectedFiles
            newFiles.forEach(file => editSelectedFiles.push(file));

            // Render preview for new files only (append)
            newFiles.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'preview-item';
                    div.innerHTML = `
                <img src="${e.target.result}" alt="New Preview">
                <button type="button" class="image-remove-btn"
                    onclick="removeEditPreview(this, '${file.name}', ${file.size});"
                    title="Remove">✕</button>
            `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });

            // Reset UI input so same file can be re-selected
            input.value = '';
        }

        function removeEditPreview(btnElement, fileName, fileSize) {
            btnElement.closest('.preview-item').remove();
            const idx = editSelectedFiles.findIndex(f => f.name === fileName && f.size === fileSize);
            if (idx > -1) editSelectedFiles.splice(idx, 1);
        }

        function syncEditFilesBeforeSubmit(formElement) {
            const realInput = formElement.querySelector('#editRealImagesInput');
            if (!realInput) return;

            const dt = new DataTransfer();
            editSelectedFiles.forEach(file => dt.items.add(file));
            realInput.files = dt.files;
        }
        // =====================================================
        // BUILD EDIT FORM HTML
        // =====================================================
        function buildEditFormHTML(d) {
                        const existingImages = (d.images || []).map((img, idx) => {
                const src = img.startsWith('uploads/') ? '/storage/' + img : '/' + img;
                return `
                <div class="existing-image-item" data-path="${img}">
                    <img src="${src}" alt="" 
                        onerror="this.parentElement.style.background='#f0f0f0'; this.style.opacity='0.3';">
                    <button type="button" class="image-remove-btn" 
                        onclick="removeExistingImage(this, '${img}')" 
                        title="Remove image">✕</button>
                </div>
            `;
            }).join('');

            return `
            {{-- SECTION 1: BASIC INFO --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-info-circle"></i> Basic Information
                </div>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Room Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="${d.name || ''}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Total Rooms <span class="text-danger">*</span></label>
                        <input type="number" name="total_rooms" class="form-control" value="${d.total_rooms || 1}" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="price" class="form-control" value="${d.price || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Old Price</label>
                        <input type="text" name="old_price" class="form-control" value="${d.old_price || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Offer</label>
                        <input type="text" name="offer" class="form-control" value="${d.offer || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">View</label>
                        <input type="text" name="view" class="form-control" value="${d.view || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Rating</label>
                        <input type="text" name="rating" class="form-control" value="${d.rating || '4.8'}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Reviews</label>
                        <input type="text" name="reviews" class="form-control" value="${d.reviews || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Room Size</label>
                        <input type="text" name="size" class="form-control" value="${d.size || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Bed Type</label>
                        <input type="text" name="bed" class="form-control" value="${d.bed || ''}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Short Description</label>
                        <textarea name="description" rows="2" class="form-control">${d.description || ''}</textarea>
                    </div>
                </div>
            </div>
            {{-- SECTION: FEATURED IMAGE --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-star"></i> Featured Image
                    <span class="badge bg-danger ms-2" style="font-size:10px;">MAIN IMAGE</span>
                </div>
                <p class="text-muted" style="font-size:13px; margin-bottom:16px;">
                    Ye image room card aur room detail page ke top pe dikhegi. Ek hi image select karo.
                </p>

                ${d.featured_image ? `
                    <div class="existing-images-box" style="background:#fff8e6; border-color:#ffe9a8;">
                        <div class="existing-images-header" style="color:#8a4a12;">
                            <i class="fas fa-star"></i> Current Featured Image
                        </div>
                        <div class="existing-images-grid">
                            <div class="existing-image-item" style="border-color:#b98432;">
                                <img src="${d.featured_image.startsWith('uploads/') ? '/storage/' + d.featured_image : '/' + d.featured_image}"
                                    alt="Featured" style="border:2px solid #b98432;">
                                <span class="image-badge" style="background:#b98432;">FEATURED</span>
                            </div>
                        </div>
                    </div>
                ` : ''}

                <label class="upload-area" for="editFeaturedImageInput">
                    <input type="file" id="editFeaturedImageInput" name="featured_image" accept="image/*"
                        style="display:none;" onchange="previewEditFeaturedImage(event)">
                    <div class="upload-area-content">
                        <i class="fas fa-star"></i>
                        <div class="upload-title">${d.featured_image ? 'Replace Featured Image' : 'Upload Featured Image'}</div>
                        <div class="upload-hint">Single image — JPG, PNG, WEBP — max 5MB</div>
                    </div>
                </label>

                <div id="editFeaturedImagePreview" class="preview-grid"></div>
            </div>
            {{-- SECTION 2: IMAGES --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-images"></i> Room Images
                    <span class="badge bg-warning text-dark ms-2" style="font-size:10px;">Multiple Allowed</span>
                </div>

                ${d.images && d.images.length > 0 ? `
                                    <div class="existing-images-box">
                                        <div class="existing-images-header">
                                            <i class="fas fa-check-circle"></i>
                                            Existing Images (${d.images.length})
                                           
                                        </div>
                                        <div class="existing-images-grid" id="existingImagesGrid">
                                            ${existingImages}
                                        </div>
                                    </div>
                                ` : ''}

                {{-- Hidden REAL input — yahi form ke saath submit hoga --}}
<input type="file" id="editRealImagesInput" name="images[]" accept="image/*" multiple style="display:none;">

{{-- UI input — user isse click karega, ye real input me files bhejega --}}
<label class="upload-area" for="editImagesUIInput">
    <input type="file" id="editImagesUIInput" accept="image/*" multiple
        style="display:none;" onchange="previewEditImages(event)">
    <div class="upload-area-content">
        <i class="fas fa-cloud-upload-alt"></i>
        <div class="upload-title">Click to add more images</div>
        <div class="upload-hint">You can select multiple at once</div>
    </div>
</label>

                <div id="editImagesPreview" class="preview-grid"></div>
            </div>

            {{-- SECTION 3: ROOM DETAILS --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-align-left"></i> Room Details
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">About Paragraph 1</label>
                        <textarea name="about_1" rows="3" class="form-control">${d.about_1 || ''}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">About Paragraph 2</label>
                        <textarea name="about_2" rows="3" class="form-control">${d.about_2 || ''}</textarea>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Guests (display)</label>
                        <input type="text" name="guests" class="form-control" value="${d.guests || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="${d.sort_order || 0}">
                    </div>
                </div>
            </div>

            {{-- SECTION 4: OCCUPANCY --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-users"></i> Occupancy Rules
                    <span class="badge bg-danger ms-2" style="font-size:10px;">Booking Logic</span>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Base Adults</label>
                        <input type="number" name="base_adults" class="form-control" value="${d.base_adults || 2}" min="1">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Max Guests</label>
                        <input type="number" name="max_guests" class="form-control" value="${d.max_guests || 4}" min="1">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Free Children</label>
                        <input type="number" name="free_children" class="form-control" value="${d.free_children || 0}" min="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Child Free Max Age</label>
                        <input type="number" name="child_free_max_age" class="form-control" value="${d.child_free_max_age || 5}" min="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Max Extra Adults</label>
                        <input type="number" name="max_extra_adults" class="form-control" value="${d.max_extra_adults || 0}" min="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Extra Adult Price (₹)</label>
                        <input type="number" name="extra_adult_price" class="form-control" value="${d.extra_adult_price || 500}" min="0">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" name="is_featured" class="form-check-input" value="1" ${d.is_featured ? 'checked' : ''}>
                            <label class="form-check-label">Featured</label>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" value="1" ${d.is_active ? 'checked' : ''}>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECTION 5: RATE PLANS --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-tags"></i> Rate Plans
                </div>
                <div id="editRatePlansContainer"></div>
                <button type="button" class="add-row-btn" onclick="addRatePlanRow('editRatePlansContainer')">
                    <i class="fas fa-plus"></i> Add Rate Plan
                </button>
            </div>

            {{-- SECTION 6: AMENITIES --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-concierge-bell"></i> Room Amenities
                </div>
                <div id="editAmenitiesContainer"></div>
                <button type="button" class="add-row-btn" onclick="addAmenityRow('editAmenitiesContainer', {}, 'amenity')">
                    <i class="fas fa-plus"></i> Add Amenity
                </button>
            </div>

            {{-- SECTION 7: SERVICES --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-bell"></i> Room Services
                </div>
                <div id="editServicesContainer"></div>
                <button type="button" class="add-row-btn" onclick="addAmenityRow('editServicesContainer', {}, 'service')">
                    <i class="fas fa-plus"></i> Add Service
                </button>
            </div>

            {{-- SECTION 8: SEO --}}
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fas fa-search"></i> SEO
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="${d.meta_title || ''}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" rows="2" class="form-control">${d.meta_description || ''}</textarea>
                    </div>
                </div>
            </div>
        `;
        }
        // =====================================================
        // FEATURED IMAGE PREVIEW — ADD FORM
        // =====================================================
        function previewFeaturedImage(event) {
            const preview = document.getElementById('featuredImagePreview');
            if (!preview) return;
            preview.innerHTML = '';

            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.style.borderColor = '#b98432';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Featured Preview" style="border:2px solid #b98432;">
                    <button type="button" class="image-remove-btn"
                        onclick="clearFeaturedImage(this)"
                        title="Remove">✕</button>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }

        function clearFeaturedImage(btn) {
            btn.closest('.preview-item').remove();
            const input = document.getElementById('featuredImageInput');
            if (input) input.value = '';
        }
        // =====================================================
        // FEATURED IMAGE PREVIEW — EDIT FORM
        // =====================================================
        function previewEditFeaturedImage(event) {
            const preview = document.getElementById('editFeaturedImagePreview');
            if (!preview) return;
            preview.innerHTML = '';

            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.style.borderColor = '#b98432';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Featured Preview" style="border:2px solid #b98432;">
                    <button type="button" class="image-remove-btn"
                        onclick="clearEditFeaturedImage(this)"
                        title="Remove">✕</button>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }

        function clearEditFeaturedImage(btn) {
            btn.closest('.preview-item').remove();
            const input = document.getElementById('editFeaturedImageInput');
            if (input) input.value = '';
        }

        // ==================== DATATABLE INIT (ROOMS) ====================
        $(document).ready(function() {
            if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#roomsTable')) {
                $('#roomsTable').DataTable({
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
                        searchPlaceholder: "Search rooms...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No rooms found",
                        infoFiltered: "(filtered from _MAX_ total)",
                        zeroRecords: "No matching rooms",
                        emptyTable: "No rooms available",
                        paginate: {
                            first: "«",
                            previous: "‹",
                            next: "›",
                            last: "»"
                        }
                    },
                    columnDefs: [{
                        orderable: false,
                        targets: [8]
                    }]
                });
            }
        });
    </script>
@endsection
