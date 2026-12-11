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
        body #servicesTable_wrapper .dataTables_paginate ul.pagination {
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
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li {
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
        }

        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li > a,
        body #blogsTable_wrapper .dataTables_paginate ul.pagination > li > span,
        body #blogsTable_wrapper .dataTables_paginate .paginate_button,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li > a,
        body #servicesTable_wrapper .dataTables_paginate ul.pagination > li > span,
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
            text-decoration: none !important;
            cursor: pointer !important;
            box-sizing: border-box !important;
        }

        body #blogsTable_wrapper .dataTables_paginate .paginate_button:hover,
        body #servicesTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: #fdf9f3 !important;
            border-color: #b98432 !important;
            color: #b98432 !important;
        }

        body #blogsTable_wrapper .dataTables_paginate .paginate_button.current,
        body #servicesTable_wrapper .dataTables_paginate .paginate_button.current {
            background: #b98432 !important;
            border-color: #b98432 !important;
            color: #fff !important;
            font-weight: 600 !important;
        }

        body #blogsTable_wrapper .dataTables_paginate .paginate_button.disabled,
        body #servicesTable_wrapper .dataTables_paginate .paginate_button.disabled {
            background: #f8f9fa !important;
            border-color: #e1e4e8 !important;
            color: #adb5bd !important;
            opacity: .6 !important;
        }

        /* DataTables Clean Layout */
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

        /* ============================================================
           CKEditor
           ============================================================ */
        .ck-editor__editable_inline {
            min-height: 220px;
            border-radius: 0 0 8px 8px !important;
            font-size: 14px;
            line-height: 1.6;
        }

        .ck-toolbar {
            border-radius: 8px 8px 0 0 !important;
            background: #fafbfc !important;
            border-color: #e1e4e8 !important;
        }

        .ck.ck-editor__main>.ck-editor__editable {
            border-color: #e1e4e8 !important;
        }

        .ck.ck-editor__main>.ck-editor__editable:focus {
            border-color: #b98432 !important;
            box-shadow: 0 0 0 3px rgba(185, 132, 50, 0.1) !important;
        }

        /* ============================================================
           FORM & MODAL
           ============================================================ */
        .form-section {
            background: #fafbfc;
            border: 1px solid #f1f3f5;
            border-radius: 10px;
            padding: 20px 22px;
            margin-bottom: 18px;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .form-section-title {
            font-size: 13px;
            font-weight: 700;
            color: #b98432;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 18px;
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
            box-shadow: 0 0 0 3px rgba(185, 132, 50, 0.1);
            outline: none;
        }

        textarea.form-control {
            height: auto !important;
            min-height: 80px;
        }

        #addModal .modal-content,
        #editModal .modal-content {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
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
        }

        #addModal .modal-footer .btn-primary:hover,
        #editModal .modal-footer .btn-primary:hover {
            background: #a67328;
            border-color: #a67328;
        }

        /* ============================================================
           TABLE STYLING
           ============================================================ */
        .blog-table thead th {
            background: #fafafa;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #495057;
            padding: 14px 16px;
            border-bottom: 1px solid #eaeaea;
        }

        .blog-table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #f4f4f4;
        }

        .blog-table tbody tr:hover {
            background: #fafafa;
        }

        @media (max-width: 768px) {

            #addModal .modal-header,
            #editModal .modal-header,
            #addModal .modal-footer,
            #editModal .modal-footer {
                padding: 16px 20px;
            }

            #addModal .modal-body,
            #editModal .modal-body {
                padding: 18px 20px 4px;
            }

            .form-section {
                padding: 16px 18px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        {{-- HEADER BAR --}}
        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h4 class="mb-1" style="font-size:18px; font-weight:600;">Blog Posts</h4>
                            <p class="mb-0 text-muted" style="font-size:13px;">
                                Manage all blog articles shown on the frontend
                            </p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"
                            style="background:#b98432; border-color:#b98432;">
                            <i class="fas fa-plus me-1"></i> Add New Blog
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

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TABLE --}}
        <div class="row">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table blog-table display mb-0" id="blogsTable">
                                <thead>
                                    <tr>
                                        <th style="width:60px;">#</th>
                                        <th style="width:100px;">Image</th>
                                        <th>Title</th>
                                        <th style="width:130px;">Published</th>
                                        <th style="width:110px;">Status</th>
                                        <th style="width:140px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($blogs as $i => $b)
                                        @php
                                            $imgSrc = str_starts_with($b->featured_image, 'uploads/')
                                                ? asset('storage/' . $b->featured_image)
                                                : asset($b->featured_image);
                                        @endphp
                                        <tr>
                                            <td class="text-muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                            <td>
                                                <img src="{{ $imgSrc }}" alt=""
                                                    style="width:70px; height:50px; object-fit:cover; border-radius:6px;">
                                            </td>
                                            <td>
                                                <strong style="color:#1e1e2d;">
                                                    {{ \Illuminate\Support\Str::limit($b->title, 60) }}
                                                </strong>
                                            </td>
                                            <td>
                                                <span style="font-size:13px;">
                                                    {{ $b->published_at ? $b->published_at->format('d M Y') : '—' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($b->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    onclick="openEditModal(
                                                        {{ $b->id }},
                                                        @js($b->title),
                                                        @js($b->short_description),
                                                        @js($b->content),
                                                        @js($b->content_2),
                                                        @js($b->published_at ? $b->published_at->format('Y-m-d') : ''),
                                                        {{ $b->sort_order }},
                                                        {{ $b->is_active ? 1 : 0 }},
                                                        @js(str_starts_with($b->featured_image, 'uploads/') ? asset('storage/' . $b->featured_image) : asset($b->featured_image))
                                                    )">
                                                    <i class="fas fa-pen"></i>
                                                </button>

                                                <form action="{{ route('backend.blogs.destroy', $b) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Delete this blog?')">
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
                                                No blogs yet. Click "Add New Blog" to create one.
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

    {{-- ================================================================
         ADD MODAL
         ================================================================ --}}
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow" style="max-height:92vh;">
                <form method="POST" action="{{ route('backend.blogs.store') }}" enctype="multipart/form-data"
                    id="addForm" style="display:flex; flex-direction:column; max-height:92vh;">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle me-2" style="color:#b98432;"></i>
                            Add New Blog
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body" style="overflow-y:auto; flex:1;">

                        {{-- BASIC INFO --}}
                        <div class="form-section">
                            <div class="form-section-title">Basic Information</div>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control"
                                        placeholder="e.g. Relaxing & travel in our hotel" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Featured Image <span class="text-danger">*</span></label>
                                    <input type="file" name="featured_image" class="form-control" accept="image/*"
                                        required onchange="previewImage(event, 'addPreview')">
                                    <small class="text-muted">JPG, PNG, WEBP — max 5MB</small>
                                    <div id="addPreviewWrapper" style="margin-top:12px; display:none;">
                                        <img id="addPreview" src="" alt="Preview"
                                            style="max-width:100%; max-height:180px; border-radius:8px; border:1px solid #e1e4e8; padding:4px; background:#fafbfc;">
                                    </div>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Published Date</label>
                                    <input type="date" name="published_at" class="form-control"
                                        value="{{ date('Y-m-d') }}">
                                </div>

                                <div class="col-md-12 mb-0">
                                    <label class="form-label">Short Description</label>
                                    <textarea name="short_description" rows="2" class="form-control"
                                        placeholder="Brief summary shown on blog cards"></textarea>
                                </div>
                            </div>
                        </div>

                        {{-- MAIN CONTENT --}}
                        <div class="form-section">
                            <div class="form-section-title">Main Content</div>
                            <textarea name="content" id="contentAdd" rows="8" class="form-control"></textarea>
                        </div>

                        {{-- SECOND CONTENT --}}
                        <div class="form-section">
                            <div class="form-section-title">Content 2 (Optional)</div>
                            <textarea name="content_2" id="content2Add" rows="6" class="form-control"></textarea>
                        </div>

                        {{-- SETTINGS --}}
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
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Blog
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ================================================================
         EDIT MODAL
         ================================================================ --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow" style="max-height:92vh;">
                <form method="POST" id="editForm" enctype="multipart/form-data"
                    style="display:flex; flex-direction:column; max-height:92vh;">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit me-2" style="color:#b98432;"></i>
                            Edit Blog
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body" style="overflow-y:auto; flex:1;">

                        {{-- BASIC INFO --}}
                        <div class="form-section">
                            <div class="form-section-title">Basic Information</div>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" id="eTitle" class="form-control">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Current Featured Image</label>
                                    <div id="editCurrentImageWrapper" style="margin-bottom:10px;">
                                        <img id="editCurrentImage" src="" alt="Current"
                                            style="max-width:100%; max-height:180px; border-radius:8px; border:1px solid #e1e4e8; padding:4px; background:#fafbfc;">
                                    </div>

                                    <label class="form-label">Replace Image (optional)</label>
                                    <input type="file" name="featured_image" class="form-control" accept="image/*"
                                        onchange="previewImage(event, 'editPreview')">
                                    <small class="text-muted">Leave empty to keep existing image</small>

                                    <div id="editPreviewWrapper" style="margin-top:12px; display:none;">
                                        <img id="editPreview" src="" alt="New Preview"
                                            style="max-width:100%; max-height:180px; border-radius:8px; border:1px solid #b98432; padding:4px; background:#fdf9f3;">
                                    </div>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Published Date</label>
                                    <input type="date" name="published_at" id="ePublished" class="form-control">
                                </div>

                                <div class="col-md-12 mb-0">
                                    <label class="form-label">Short Description</label>
                                    <textarea name="short_description" id="eShort" rows="2" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>

                        {{-- MAIN CONTENT --}}
                        <div class="form-section">
                            <div class="form-section-title">Main Content</div>
                            <textarea name="content" id="contentEdit" rows="8" class="form-control"></textarea>
                        </div>

                        {{-- SECOND CONTENT --}}
                        <div class="form-section">
                            <div class="form-section-title">Content 2 (Optional)</div>
                            <textarea name="content_2" id="content2Edit" rows="6" class="form-control"></textarea>
                        </div>

                        {{-- SETTINGS --}}
                        <div class="form-section">
                            <div class="form-section-title">Settings</div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" name="sort_order" id="eSortOrder" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" id="eIsActive"
                                            class="form-check-input" value="1">
                                        <label class="form-check-label" for="eIsActive">
                                            Active (shown on frontend)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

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
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <script>
        // ==================== DATATABLE ====================
        $(document).ready(function() {
            if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#blogsTable')) {
                $('#blogsTable').DataTable({
                    responsive: true,
                    autoWidth: false,
                    order: [[0, 'asc']],
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    pagingType: 'full_numbers',
                    dom: '<"row mb-3"<"col-md-6"l><"col-md-6"f>>' +
                         '<"row"<"col-md-12"tr>>' +
                         '<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
                    language: {
                        search: "",
                        searchPlaceholder: "Search blogs...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No blogs found",
                        infoFiltered: "(filtered from _MAX_ total)",
                        zeroRecords: "No matching blogs",
                        emptyTable: "No blogs available",
                        paginate: {
                            first: "«",
                            previous: "‹",
                            next: "›",
                            last: "»"
                        }
                    },
                    columnDefs: [{
                        orderable: false,
                        targets: [5]   // ✅ FIXED — Last column (Actions) = index 5
                    }]
                });
            }
        });

        // ==================== Custom Upload Adapter ====================
        class MyUploadAdapter {
            constructor(loader) {
                this.loader = loader;
            }
            upload() {
                return this.loader.file.then(file => new Promise((resolve, reject) => {
                    const data = new FormData();
                    data.append('upload', file);
                    fetch('{{ route('backend.blogs.upload-image') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: data,
                        })
                        .then(res => res.json())
                        .then(result => {
                            if (result.url) resolve({ default: result.url });
                            else reject(result.error?.message || 'Upload failed');
                        })
                        .catch(() => reject('Upload failed'));
                }));
            }
            abort() {}
        }

        function MyCustomUploadAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new MyUploadAdapter(loader);
            };
        }

        // ==================== CKEditor Config ====================
        const editorConfig = {
            extraPlugins: [MyCustomUploadAdapterPlugin],
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', 'link', '|',
                'fontColor', 'fontBackgroundColor', '|',
                'bulletedList', 'numberedList', '|',
                'outdent', 'indent', '|',
                'blockQuote', 'insertTable', '|',
                'imageUpload', 'mediaEmbed', '|',
                'removeFormat', '|',
                'undo', 'redo'
            ],
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                    { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                    { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                    { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' },
                ]
            },
            fontColor: {
                colors: [
                    { color: '#000000', label: 'Black' },
                    { color: '#343a40', label: 'Dark Gray' },
                    { color: '#6c757d', label: 'Gray' },
                    { color: '#b98432', label: 'Gold (Primary)' },
                    { color: '#dc3545', label: 'Red' },
                    { color: '#28a745', label: 'Green' },
                    { color: '#007bff', label: 'Blue' },
                ]
            },
            fontBackgroundColor: {
                colors: [
                    { color: '#fdf9f3', label: 'Cream' },
                    { color: '#f8f9fa', label: 'Light Gray' },
                    { color: '#fff3cd', label: 'Light Yellow' },
                    { color: '#d1ecf1', label: 'Light Blue' },
                ]
            },
            table: {
                contentToolbar: [
                    'tableColumn', 'tableRow', 'mergeTableCells',
                    'tableProperties', 'tableCellProperties'
                ]
            }
        };

        // ==================== Editors ====================
        let addEditor = null, addEditor2 = null;
        ClassicEditor.create(document.querySelector('#contentAdd'), editorConfig)
            .then(ed => addEditor = ed).catch(e => console.error(e));
        ClassicEditor.create(document.querySelector('#content2Add'), editorConfig)
            .then(ed => addEditor2 = ed).catch(e => console.error(e));

        let editEditor = null, editEditor2 = null;
        ClassicEditor.create(document.querySelector('#contentEdit'), editorConfig)
            .then(ed => editEditor = ed).catch(e => console.error(e));
        ClassicEditor.create(document.querySelector('#content2Edit'), editorConfig)
            .then(ed => editEditor2 = ed).catch(e => console.error(e));

        // ==================== Sync Before Submit ====================
        document.querySelector('#addForm').addEventListener('submit', function() {
            if (addEditor) document.querySelector('#contentAdd').value = addEditor.getData();
            if (addEditor2) document.querySelector('#content2Add').value = addEditor2.getData();
        });

        document.querySelector('#editForm').addEventListener('submit', function() {
            if (editEditor) document.querySelector('#contentEdit').value = editEditor.getData();
            if (editEditor2) document.querySelector('#content2Edit').value = editEditor2.getData();
        });

        // ==================== Image Preview ====================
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

        // ==================== Open Edit Modal ====================
        function openEditModal(id, title, shortDesc, content, content2,
            publishedAt, sortOrder, isActive, currentImageUrl) {

            document.getElementById('editForm').action = `/backend/blogs/${id}`;
            document.getElementById('eTitle').value = title || '';
            document.getElementById('eShort').value = shortDesc || '';
            document.getElementById('ePublished').value = publishedAt || '';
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

            if (editEditor) editEditor.setData(content || '');
            if (editEditor2) editEditor2.setData(content2 || '');

            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>
@endsection