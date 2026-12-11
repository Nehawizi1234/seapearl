@extends('backend.includes.layout')

@section('css')
    <style>
        /* ============================================================
           PAGINATION — THEME OVERRIDE (DEEP)
           ============================================================ */
        body #pagesTable_wrapper .dataTables_paginate {
            padding: 16px 24px !important;
            display: flex !important;
            justify-content: flex-end !important;
        }

        body #pagesTable_wrapper .dataTables_paginate ul.pagination,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination.pagination-primary,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination.no-bg {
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

        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.page-item,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.paginate_button {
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

        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li > a,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li > span,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.page-item > a.page-link,
        body #pagesTable_wrapper .dataTables_paginate .paginate_button > a,
        body #pagesTable_wrapper .dataTables_paginate .paginate_button {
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

        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li > a:hover,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.page-item > a.page-link:hover,
        body #pagesTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: #fdf9f3 !important;
            border-color: #b98432 !important;
            color: #b98432 !important;
        }

        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.active > a,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.active > span,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.page-item.active > a.page-link,
        body #pagesTable_wrapper .dataTables_paginate .paginate_button.current {
            background: #b98432 !important;
            background-image: none !important;
            border-color: #b98432 !important;
            color: #fff !important;
            box-shadow: 0 2px 6px rgba(185, 132, 50, .25) !important;
            font-weight: 600 !important;
        }

        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.disabled > a,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.disabled > span,
        body #pagesTable_wrapper .dataTables_paginate ul.pagination > li.page-item.disabled > a.page-link,
        body #pagesTable_wrapper .dataTables_paginate .paginate_button.disabled {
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

        /* ============================================================
           CONTENT EDITOR MODAL
           ============================================================ */
        #contentModal .modal-dialog {
            max-width: 1100px;
        }

        #contentModal .modal-body {
            background: #f8f9fa;
            padding: 24px;
        }

        .editor-section {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .editor-section-header {
            padding: 14px 20px;
            background: #fafbfc;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .editor-section-header h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #1e1e2d;
        }

        .editor-section-header .section-key {
            font-size: 11px;
            color: #8a8a8a;
            background: #f1f3f5;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }

        .editor-section-body {
            padding: 20px;
        }

        .editor-group {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 16px;
            overflow: hidden;
            transition: all 0.15s ease;
        }

        .editor-group:hover {
            border-color: #d4a359;
            box-shadow: 0 4px 14px rgba(185, 132, 50, 0.08);
        }

        .editor-group-header {
            padding: 12px 18px;
            background: linear-gradient(135deg, #fdf9f3, #faf7f1);
            border-bottom: 1px solid #f1e8d8;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .editor-group-header .group-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: linear-gradient(135deg, #b98432, #d4a359);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .editor-group-header h6 {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            color: #8b5a1f;
        }

        .editor-group-body {
            padding: 18px;
        }

        .editor-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 20px;
        }

        .editor-field.wide {
            grid-column: 1 / -1;
        }

        .editor-field label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .editor-field .form-control {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            font-size: 14px;
            padding: 10px 14px;
            transition: all 0.15s ease;
            width: 100%;
        }

        .editor-field .form-control:focus {
            border-color: #b98432;
            box-shadow: 0 0 0 3px rgba(185, 132, 50, 0.1);
        }

        .editor-field textarea.form-control {
            min-height: 80px;
            resize: vertical;
        }

        .editor-image-box {
            border: 1.5px dashed #d5d8dc;
            border-radius: 10px;
            padding: 14px;
            background: #fafbfc;
            transition: all 0.15s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 140px;
            text-align: center;
            cursor: pointer;
            position: relative;
        }

        .editor-image-box:hover {
            border-color: #b98432;
            background: #fdf9f3;
        }

        .editor-image-box img {
            max-width: 100%;
            max-height: 90px;
            border-radius: 6px;
            margin-bottom: 8px;
            object-fit: contain;
        }

        .editor-image-box .placeholder-icon {
            font-size: 26px;
            color: #c0c4c9;
            margin-bottom: 6px;
        }

        .editor-image-box .placeholder-text {
            font-size: 12px;
            color: #8a8a8a;
        }

        .editor-image-box input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .editor-image-box .upload-hint {
            font-size: 10px;
            color: #adb5bd;
            margin-top: 4px;
        }

        .editor-simple-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 20px;
        }

        @media (max-width: 768px) {

            .editor-grid,
            .editor-simple-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header border-0 pb-0 flex-wrap">
                        <h4 class="fs-20 mb-0">Pages Content</h4>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#pageModal"
                            onclick="openAddPage()">
                            <i class="fas fa-plus me-1"></i> Add New Page
                        </button>
                    </div>

                    <div class="card-body p-0">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mx-3 mt-3 mb-0" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3 mb-0" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table card-table display mb-4 shadow-hover default-table table-responsive-lg"
                                id="pagesTable">
                                <thead>
                                    <tr>
                                        <th class="bg-none" style="width:60px;">S.No</th>
                                        <th>Page</th>
                                        <th>Slug</th>
                                        <th>Sections</th>
                                        <th class="text-center">Status</th>
                                        <th class="bg-none"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pages as $i => $page)
                                        <tr>
                                            <td class="text-muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                            <td>
                                                <div class="concierge-bx d-flex align-items-center">
                                                    <div class="me-3 rounded d-flex align-items-center justify-content-center"
                                                        style="width:42px; height:42px; background: linear-gradient(135deg,#b98432,#d4a359); color:#fff; font-weight:600; font-size:16px;">
                                                        {{ strtoupper(substr($page->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <h5 class="fs-16 mb-0 text-nowrap">
                                                            <a class="text-black" href="javascript:void(0);">
                                                                {{ $page->name }}
                                                            </a>
                                                        </h5>
                                                        <span class="text-muted fs-13">
                                                            {{ $page->sections_count }}
                                                            section{{ $page->sections_count != 1 ? 's' : '' }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge light badge-secondary">{{ $page->slug }}</span></td>
                                            <td><span class="font-w500">{{ $page->sections_count }}
                                                    section{{ $page->sections_count != 1 ? 's' : '' }}</span></td>
                                            <td class="text-center">
                                                @if ($page->is_active)
                                                    <span class="badge light badge-success">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="badge light badge-secondary">
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown dropend">
                                                    <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <svg width="24" height="24" viewBox="0 0 24 24"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z"
                                                                stroke="#262626" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                            <path
                                                                d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z"
                                                                stroke="#262626" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                            <path
                                                                d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z"
                                                                stroke="#262626" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </svg>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item" href="javascript:void(0);"
                                                            onclick="openEditPage({{ $page->id }}, @js($page->name), @js($page->slug), @js($page->meta_title), @js($page->meta_description))">
                                                            <i class="fas fa-pen me-2"></i> Edit Info
                                                        </a>
                                                        <a class="dropdown-item" href="javascript:void(0);"
                                                            onclick="openContentEditor({{ $page->id }}, @js($page->name))">
                                                            <i class="fas fa-cog me-2"></i> Edit Content
                                                        </a>
                                                       
                                                        <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item text-danger" href="javascript:void(0);"
                                                            onclick="if(confirm('Delete this page?')) { document.getElementById('delete-form-{{ $page->id }}').submit(); }">
                                                            <i class="fas fa-trash me-2"></i> Delete
                                                        </a>
                                                    </div>
                                                </div>
                                                <form id="delete-form-{{ $page->id }}"
                                                    action="{{ route('backend.pages.destroy', $page) }}" method="POST"
                                                    style="display:none;">
                                                    @csrf @method('DELETE')
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL 1 — PAGE ADD / EDIT INFO --}}
    <div class="modal fade" id="pageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form method="POST" action="{{ route('backend.pages.store') }}" id="pageForm">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="pageFormMethod">

                    <div class="modal-header">
                        <h5 class="modal-title" id="pageModalTitle">Add New Page</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Page Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="pageName" class="form-control"
                                placeholder="e.g. About Us" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Slug <span class="text-danger">*</span></label>
                            <input type="text" name="slug" id="pageSlug" class="form-control"
                                placeholder="e.g. about-us" required>
                            <small class="text-muted">Lowercase, no spaces.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" id="pageMetaTitle" class="form-control">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" id="pageMetaDesc" rows="3" class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i> Save Page
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL 2 — CONTENT EDITOR --}}
    <div class="modal fade" id="contentModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow" style="max-height: 90vh;">
                <form method="POST" id="contentForm" enctype="multipart/form-data"
                    style="display:flex; flex-direction:column; max-height:90vh;">
                    @csrf @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">
                            Edit Content — <span id="contentModalPageName" class="text-primary"></span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body" id="contentModalBody" style="overflow-y:auto; flex:1;">
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary"></div>
                            <p class="mt-3 text-muted">Loading content...</p>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Content
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        // ==================== DATATABLE INIT ====================
        $(document).ready(function() {
            if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#pagesTable')) {
                $('#pagesTable').DataTable({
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
                        searchPlaceholder: "Search pages...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No pages found",
                        infoFiltered: "(filtered from _MAX_ total)",
                        zeroRecords: "No matching pages",
                        emptyTable: "No pages available",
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

        // ==================== PAGE ADD / EDIT MODAL ====================
        window.openAddPage = function() {
            document.getElementById('pageModalTitle').innerText = 'Add New Page';
            document.getElementById('pageForm').action = "{{ route('backend.pages.store') }}";
            document.getElementById('pageFormMethod').value = 'POST';
            document.getElementById('pageName').value = '';
            document.getElementById('pageSlug').value = '';
            document.getElementById('pageMetaTitle').value = '';
            document.getElementById('pageMetaDesc').value = '';
        };

        window.openEditPage = function(id, name, slug, metaTitle, metaDesc) {
            document.getElementById('pageModalTitle').innerText = 'Edit Page Info';
            document.getElementById('pageForm').action = `/backend/pages/${id}`;
            document.getElementById('pageFormMethod').value = 'PUT';
            document.getElementById('pageName').value = name || '';
            document.getElementById('pageSlug').value = slug || '';
            document.getElementById('pageMetaTitle').value = metaTitle || '';
            document.getElementById('pageMetaDesc').value = metaDesc || '';

            new bootstrap.Modal(document.getElementById('pageModal')).show();
        };

        // ==================== CONTENT EDITOR MODAL ====================
        window.openContentEditor = function(pageId, pageName) {
            document.getElementById('contentModalPageName').innerText = pageName;
            document.getElementById('contentModalBody').innerHTML =
                '<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-3 text-muted">Loading content...</p></div>';

            const modal = new bootstrap.Modal(document.getElementById('contentModal'));
            modal.show();

            fetch(`/backend/pages/${pageId}/content`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => renderContentEditor(data, pageId))
                .catch(err => {
                    console.error(err);
                    document.getElementById('contentModalBody').innerHTML =
                        '<div class="alert alert-danger mb-0">Failed to load content.</div>';
                });
        };

        // ==================== SMART FIELD GROUPING ====================
        function groupFields(fields) {
            const groups = {};
            const ungrouped = [];

            fields.forEach(function(field) {
                const match = field.key.match(/^([a-zA-Z]+?)(\d+)_/);
                if (match) {
                    const groupKey = match[1] + match[2];
                    if (!groups[groupKey]) groups[groupKey] = [];
                    groups[groupKey].push(field);
                } else {
                    ungrouped.push(field);
                }
            });

            return {
                groups,
                ungrouped
            };
        }

        function groupTitle(groupKey) {
            const match = groupKey.match(/^([a-zA-Z]+?)(\d+)$/);
            if (!match) return groupKey;
            const name = match[1].charAt(0).toUpperCase() + match[1].slice(1);
            return name + ' ' + match[2];
        }

        // ==================== RENDER CONTENT EDITOR ====================
        function renderContentEditor(data, pageId) {
            let html = '';

            if (!data.sections || data.sections.length === 0) {
                html = '<div class="alert alert-info mb-0">No sections available for this page.</div>';
            }

            data.sections.forEach(function(section) {
                const {
                    groups,
                    ungrouped
                } = groupFields(section.fields);
                const hasGroups = Object.keys(groups).length > 0;

                html += `<div class="editor-section">`;

                html += `<div class="editor-section-header">
                            <h6>${section.name}</h6>
                            <span class="section-key">${section.key}</span>
                         </div>`;

                html += `<div class="editor-section-body">`;

                if (hasGroups) {
                    Object.keys(groups).forEach(function(groupKey, idx) {
                        const groupFields = groups[groupKey];
                        const num = idx + 1;

                        html += `<div class="editor-group">`;
                        html += `<div class="editor-group-header">
                                    <span class="group-num">${num}</span>
                                    <h6>${groupTitle(groupKey)}</h6>
                                 </div>`;
                        html += `<div class="editor-group-body">`;
                        html += `<div class="editor-grid">`;
                        groupFields.forEach(field => html += renderField(field));
                        html += `</div></div></div>`;
                    });
                }

                if (ungrouped.length > 0) {
                    html += `<div class="editor-group">`;
                    html += `<div class="editor-group-header" style="background:#f8f9fa; border-bottom-color:#e9ecef;">
                                <h6 style="color:#495057;">General Settings</h6>
                             </div>`;
                    html += `<div class="editor-group-body">`;
                    html += `<div class="editor-grid">`;
                    ungrouped.forEach(field => html += renderField(field));
                    html += `</div></div></div>`;
                }

                html += `</div></div>`;
            });

            document.getElementById('contentModalBody').innerHTML = html;
            document.getElementById('contentForm').action = `/backend/pages/${pageId}/content`;
        }

        // ==================== RENDER SINGLE FIELD ====================
        function renderField(field) {
            const currentVal = (field.value !== null && field.value !== '') ?
                field.value :
                (field.default_value || '');

            const isWide = ['textarea', 'richtext', 'image'].includes(field.type) ||
                field.key === 'map_embed' ||
                (currentVal && currentVal.length > 80);

            const wideClass = isWide ? 'wide' : '';
            let html = `<div class="editor-field ${wideClass}">`;
            html += `<label>${field.label}</label>`;

            if (field.type === 'image') {
                const src = currentVal ?
                    (currentVal.startsWith('uploads/') ? `/storage/${currentVal}` : `/${currentVal}`) :
                    null;

                html += `<div class="editor-image-box">`;
                if (src) {
                    html += `<img src="${src}" alt="">`;
                    html += `<div class="placeholder-text">Click to change image</div>`;
                } else {
                    html += `<div class="placeholder-icon"><i class="fas fa-cloud-upload-alt"></i></div>`;
                    html += `<div class="placeholder-text">Click to upload image</div>`;
                }
                html += `<div class="upload-hint">PNG, JPG, WEBP — max 4MB</div>`;
                html += `<input type="file" name="fields[${field.id}]" accept="image/*">`;
                html += `</div>`;

            } else if (field.type === 'textarea' || field.type === 'richtext') {
                html += `<textarea name="fields[${field.id}]" class="form-control">${escapeHtml(currentVal)}</textarea>`;

            } else if (field.type === 'url') {
                html +=
                    `<input type="text" name="fields[${field.id}]" class="form-control" value="${escapeHtml(currentVal)}" placeholder="https://...">`;

            } else {
                html +=
                    `<input type="text" name="fields[${field.id}]" class="form-control" value="${escapeHtml(currentVal)}">`;
            }

            html += `</div>`;
            return html;
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    </script>
@endsection