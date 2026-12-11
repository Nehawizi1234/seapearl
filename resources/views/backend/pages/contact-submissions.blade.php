@extends('backend.includes.layout')

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <style>
        body #submissionsTable_wrapper .dataTables_paginate {
            padding: 16px 24px !important;
            display: flex !important;
            justify-content: flex-end !important;
        }

        body #submissionsTable_wrapper .dataTables_paginate ul.pagination {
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

        body #submissionsTable_wrapper .dataTables_paginate ul.pagination>li {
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

        body #submissionsTable_wrapper .dataTables_paginate ul.pagination>li>a,
        body #submissionsTable_wrapper .dataTables_paginate ul.pagination>li>span,
        body #submissionsTable_wrapper .dataTables_paginate .paginate_button {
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

        body #submissionsTable_wrapper .dataTables_paginate .paginate_button:hover {
            background: #fdf9f3 !important;
            border-color: #b98432 !important;
            color: #b98432 !important;
        }

        body #submissionsTable_wrapper .dataTables_paginate ul.pagination>li.active>a,
        body #submissionsTable_wrapper .dataTables_paginate ul.pagination>li.active>span,
        body #submissionsTable_wrapper .dataTables_paginate .paginate_button.current {
            background: #b98432 !important;
            background-image: none !important;
            border-color: #b98432 !important;
            color: #fff !important;
            box-shadow: 0 2px 6px rgba(185, 132, 50, .25) !important;
            font-weight: 600 !important;
        }

        body #submissionsTable_wrapper .dataTables_paginate .paginate_button.disabled {
            background: #f8f9fa !important;
            background-image: none !important;
            border-color: #e1e4e8 !important;
            color: #adb5bd !important;
            opacity: .6 !important;
            cursor: not-allowed !important;
            box-shadow: none !important;
        }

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

        .dataTables_wrapper .row:last-child>div {
            width: auto !important;
            max-width: none !important;
            flex: 0 0 auto !important;
            padding: 0 !important;
        }

        .dataTables_wrapper .row:last-child>div:first-child {
            flex: 1 1 auto !important;
        }

        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            padding: 20px 30px;
            border-bottom: 1px solid #f5f5f5;
        }

        .filter-bar .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-bar label {
            font-size: 14px;
            color: #6E6E6E;
            font-weight: 500;
            margin: 0;
        }

        .filter-bar select {
            border: 1px solid #E2E2E2;
            border-radius: 8px;
            height: 42px;
            padding: 0 32px 0 14px;
            font-size: 14px;
            background: #fff;
            color: #495057;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%236c757d'%3e%3cpath d='M4.646 6.646a.5.5 0 01.708 0L8 9.293l2.646-2.647a.5.5 0 01.708.708l-3 3a.5.5 0 01-.708 0l-3-3a.5.5 0 010-.708z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 14px;
            cursor: pointer;
            min-width: 170px;
        }

        .filter-bar select:focus {
            border-color: #b98432;
            box-shadow: 0 0 0 3px rgba(185, 132, 50, .1);
            outline: none;
        }

        .filter-bar .btn-reset {
            padding: 0 20px;
            height: 42px;
            border-radius: 8px;
            border: 1px solid #E2E2E2;
            background: #fff;
            color: #495057;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-bar .btn-reset:hover {
            border-color: #b98432;
            color: #b98432;
        }

        .page-header-box {
            padding: 22px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f5f5f5;
        }

        .page-header-box h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #000;
        }

        .page-header-box .btn-back {
            padding: 8px 18px;
            border-radius: 8px;
            background: #f8f8f8;
            color: #6E6E6E;
            font-size: 14px;
            font-weight: 500;
            border: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .page-header-box .btn-back:hover {
            background: #eee;
            color: #000;
        }

        table.dataTable {
            border-collapse: collapse !important;
            width: 100% !important;
            margin: 0 !important;
        }

        table.dataTable thead th {
            background: #fafafa !important;
            color: #495057 !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            padding: 16px 22px !important;
            border-bottom: 1px solid #eaeaea !important;
            border-top: 0 !important;
            white-space: nowrap;
            text-align: left;
        }

        table.dataTable thead th::before,
        table.dataTable thead th::after {
            display: none !important;
        }

        table.dataTable tbody td {
            padding: 18px 22px !important;
            border-bottom: 1px solid #f4f4f4 !important;
            vertical-align: middle !important;
            background: #fff !important;
            font-size: 14px;
        }

        table.dataTable tbody tr:last-child td {
            border-bottom: 0 !important;
        }

        table.dataTable tbody tr:hover td {
            background: #fafafa !important;
        }

        table.dataTable thead .sorting,
        table.dataTable thead .sorting_asc,
        table.dataTable thead .sorting_desc {
            background-image: none !important;
            position: relative;
            cursor: pointer;
        }

        table.dataTable thead .sorting::after {
            content: "⇅";
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #b5b5b5;
            font-size: 11px;
            opacity: 0.6;
        }

        table.dataTable thead .sorting_asc::after {
            content: "▲";
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #b98432;
            font-size: 9px;
        }

        table.dataTable thead .sorting_desc::after {
            content: "▼";
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #b98432;
            font-size: 9px;
        }

        .dataTables_wrapper table.dataTable tbody td,
        .dataTables_wrapper table.dataTable tbody td .dropdown,
        .dataTables_wrapper table.dataTable tbody td .dropdown-menu {
            overflow: visible !important;
        }

        .dataTables_wrapper .dropdown-menu {
            z-index: 1050 !important;
            border-radius: 10px;
            border: 1px solid #e9ecef;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            padding: 6px;
            min-width: 180px;
            max-width: 220px;
        }

        .dataTables_wrapper .dropdown-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #495057;
            transition: all 0.12s;
            line-height: 1.3;
        }

        .dataTables_wrapper .dropdown-menu .dropdown-item i {
            width: 14px;
            text-align: center;
            font-size: 12px;
            color: #8a8a8a;
            flex-shrink: 0;
        }

        .dataTables_wrapper .dropdown-menu .dropdown-item:hover {
            background: #f8f9fa;
            color: #1e1e2d;
        }

        .dataTables_wrapper .dropdown-menu .dropdown-item:hover i {
            color: #b98432;
        }

        .dataTables_wrapper .dropdown-menu .dropdown-divider {
            margin: 4px 6px;
            border-color: #f1f3f5;
        }

        .dataTables_wrapper .dropdown-menu .dropdown-item.text-danger {
            color: #dc3545;
        }

        .dataTables_wrapper .dropdown-menu .dropdown-item.text-danger i {
            color: #dc3545;
        }

        .dataTables_wrapper .dropdown-menu .dropdown-item.text-danger:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        #viewModal .modal-dialog {
            max-width: 720px;
        }

        .msg-header-box {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: linear-gradient(135deg, #fdf9f3, #faf7f1);
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #f1e8d8;
        }

        .msg-header-avatar {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: linear-gradient(135deg, #b98432, #d4a359);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .msg-header-info h5 {
            margin: 0 0 4px;
            font-size: 16px;
            font-weight: 600;
            color: #1e1e2d;
        }

        .msg-header-info p {
            margin: 0;
            font-size: 13px;
            color: #8a8a8a;
        }

        .msg-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 20px;
            margin-bottom: 20px;
        }

        .msg-detail-item {
            display: block;
            text-align: left;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f3f5;
        }

        .msg-detail-item .label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #8a8a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 6px 0;
            text-align: left;
        }

        .msg-detail-item .value {
            display: block;
            font-size: 14px;
            color: #1e1e2d;
            font-weight: 500;
            text-align: left;
            line-height: 1.5;
            word-break: break-word;
            margin: 0;
        }

        .msg-detail-item .value a {
            color: #b98432;
            text-decoration: none;
        }

        .msg-detail-item .value a:hover {
            text-decoration: underline;
        }

        .msg-message-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 16px 18px;
            font-size: 14px;
            color: #333;
            line-height: 1.7;
            white-space: pre-wrap;
            text-align: left;
            word-break: break-word;
        }

        .msg-message-box .label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #8a8a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 10px 0;
            text-align: left;
        }

        @media (max-width: 576px) {
            .msg-detail-grid {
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
                    {{-- HEADER BAR --}}
                    <div class="page-header-box">
                        <h4>{{ $pageTitle }}</h4>
                        <a href="{{ route('backend.dashboard') }}" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show mx-3 mt-3 mb-0" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- FILTER BAR --}}
                    <div class="filter-bar">
                        <div class="filter-group">
                            <label>Status:</label>
                            <select id="statusFilter">
                                <option value="">All Messages</option>
                                <option value="unread">Unread Only</option>
                                <option value="read">Read Only</option>
                            </select>
                        </div>

                        <button type="button" class="btn-reset" id="resetFilters">
                            <i class="fas fa-redo-alt"></i> Reset
                        </button>
                    </div>

                    {{-- TABLE --}}
                    <div class="table-responsive" style="overflow: visible !important;">
                        <table class="table display" id="submissionsTable" style="width:100%;">
                            <thead>
                                <tr>
                                    <th style="width:20px;">#</th>
                                    <th>From</th>
                                    <th>Contact</th>
                                    <th>Subject</th>
                                    <th class="text-center">Status</th>
                                    <th style="width:200px;">Date</th>
                                    <th style="width:30px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($submissions as $i => $s)
                                    <tr>
                                        <td class="text-muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3 rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width:42px; height:42px; background: linear-gradient(135deg,#b98432,#d4a359); color:#fff; font-weight:600; font-size:15px; flex-shrink:0;">
                                                    {{ strtoupper(substr($s->name ?? 'U', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div style="font-weight:600; color:#1e1e2d; font-size:14px;">
                                                        {{ $s->name ?? 'Unknown' }}
                                                    </div>
                                                    <div style="font-size:12px; color:#8a8a8a;">
                                                        {{ $s->email ?? '—' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div style="font-size:13px;">
                                                <div>
                                                    <i class="fas fa-envelope me-2" style="color:#8a8a8a; width:14px;"></i>
                                                    {{ $s->email ?? '—' }}
                                                </div>
                                                @if ($s->phone)
                                                    <div class="mt-1">
                                                        <i class="fas fa-phone me-2" style="color:#8a8a8a; width:14px;"></i>
                                                        {{ $s->phone }}
                                                    </div>
                                                @endif
                                            </div>
                                        </td>

                                        <td style="font-weight:500;">
                                            {{ \Illuminate\Support\Str::limit($s->subject ?? '—', 40) }}
                                        </td>

                                        <td class="text-center">
                                            @if ($s->is_read)
                                                <span
                                                    style="background:#e3f2e3; color:#1e5e3a; padding:5px 14px; border-radius:20px; font-size:13px; display:inline-flex; align-items:center; gap:5px;">
                                                    <i class="fa fa-check-circle"></i> Read
                                                </span>
                                            @else
                                                <span
                                                    style="background:#fff4e0; color:#b26a00; padding:5px 14px; border-radius:20px; font-size:13px; display:inline-flex; align-items:center; gap:5px;">
                                                    <i class="fa fa-circle"></i> Unread
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div style="font-size:13px; font-weight:500;">
                                                {{ $s->created_at->format('d M Y') }}
                                            </div>
                                            <div style="font-size:12px; color:#8a8a8a;">
                                                {{ $s->created_at->format('h:i A') }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dropdown dropend">
                                                <a href="javascript:void(0);" class="btn-link" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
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
                                                        onclick="showMessageModal({{ $s->id }}); return false;">
                                                        <i class="fas fa-eye"></i> View Message
                                                    </a>
                                                    <a class="dropdown-item" href="mailto:{{ $s->email }}">
                                                        <i class="fas fa-reply"></i> Reply via Email
                                                    </a>
                                                  
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-danger" href="javascript:void(0);"
                                                        onclick="deleteMessage({{ $s->id }}); return false;">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </div>
                                            </div>

                                            <form id="delete-form-{{ $s->id }}"
                                                action="{{ route('backend.contact-submissions.destroy', $s) }}"
                                                method="POST" style="display:none;">
                                                @csrf
                                                @method('DELETE')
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

    {{-- VIEW MODAL --}}
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow" style="max-height: 90vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Message Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="viewModalBody" style="overflow-y:auto;">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        window.showMessageModal = function(id) {
            const modalEl = document.getElementById('viewModal');
            if (!modalEl) return;

            const bodyEl = document.getElementById('viewModalBody');
            bodyEl.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';

            let shown = false;
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                try {
                    if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    } else {
                        new bootstrap.Modal(modalEl).show();
                    }
                    shown = true;
                } catch (e) {
                    console.warn(e);
                }
            }
            if (!shown && typeof jQuery !== 'undefined' && jQuery.fn.modal) {
                jQuery(modalEl).modal('show');
                shown = true;
            }
            if (!shown) {
                modalEl.style.display = 'block';
                modalEl.classList.add('show');
                modalEl.style.backgroundColor = 'rgba(0,0,0,0.5)';
                document.body.classList.add('modal-open');
            }

            fetch(`/backend/contact-submissions/${id}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    const initial = (data.name || 'U').charAt(0).toUpperCase();
                    const source = (data.source || '').toLowerCase();
                    const subject = (data.subject || '');

                    let extraInfo = '';
                    let mainMessage = data.message || '—';

                    const cleanedMessage = (data.message || '')
                        .replace(/^CAB BOOKING REQUEST\s*/i, '')
                        .replace(/^FERRY BOOKING REQUEST\s*/i, '')
                        .trim();

                    if (source === 'cab' || subject.toLowerCase().includes('cab booking')) {
                        const cabMatch = subject.match(/Cab Booking — (.+)/i);
                        const dateMatch = cleanedMessage.match(/Travel Date: (.+)/i);
                        const timeMatch = cleanedMessage.match(/Pickup Time: (.+)/i);
                        const pickupMatch = cleanedMessage.match(/Pickup Point: (.+)/i);
                        const msgMatch = cleanedMessage.match(/Message: ([\s\S]*)/i);

                        extraInfo = `
                            <div class="msg-detail-grid" style="margin-top:8px;">
                                ${cabMatch ? `<div class="msg-detail-item"><span class="label">Cab Type</span><span class="value">${escapeHtml(cabMatch[1].trim())}</span></div>` : ''}
                                ${dateMatch ? `<div class="msg-detail-item"><span class="label">Travel Date</span><span class="value">${escapeHtml(dateMatch[1].trim())}</span></div>` : ''}
                                ${timeMatch ? `<div class="msg-detail-item"><span class="label">Pickup Time</span><span class="value">${escapeHtml(timeMatch[1].trim())}</span></div>` : ''}
                                ${pickupMatch ? `<div class="msg-detail-item"><span class="label">Pickup Point</span><span class="value">${escapeHtml(pickupMatch[1].trim())}</span></div>` : ''}
                            </div>
                        `;

                        mainMessage = (msgMatch && msgMatch[1]) ? msgMatch[1].trim() : '—';
                    } else if (source === 'ferry' || subject.toLowerCase().includes('ferry booking')) {
                        const ferryMatch = subject.match(/Ferry Booking — (.+?)(?:\s\(|$)/i);
                        const tripMatch = subject.match(/\((One Way|Round Trip)\)/i);
                        const tripType = tripMatch ? tripMatch[1].trim() : 'One Way';

                        let legsHtml = '';
                        if (tripType === 'Round Trip') {
                            const legsRegex =
                                /LEG\s+(\d+)\s+From:\s*(.+?)\s+To:\s*(.+?)\s+Date:\s*(.+?)(?=\s+LEG|\s+Route|\s+Passengers|$)/gis;
                            let match;
                            let legIndex = 0;

                            while ((match = legsRegex.exec(cleanedMessage)) !== null) {
                                legIndex++;
                                legsHtml += `
                                    <div style="border: 1px solid #e4e6eb; border-radius: 8px; padding: 12px 16px; margin-bottom: 8px; background: #fafbfc;">
                                        <div style="font-size: 11px; font-weight: 700; color: #b98432; text-transform: uppercase; margin-bottom: 6px;">
                                            Leg ${match[1]} ${legIndex === 1 ? '— Departure' : (match[1] === '3' ? '— Return' : '')}
                                        </div>
                                        <div style="font-size: 13px; color: #1e1e2d;">
                                            <strong>${escapeHtml(match[2].trim())}</strong> → <strong>${escapeHtml(match[3].trim())}</strong>
                                            <span style="color: #8a8a8a; margin-left: 10px;">• ${escapeHtml(match[4].trim())}</span>
                                        </div>
                                    </div>
                                `;
                            }
                        }

                        const routeMatch = cleanedMessage.match(/Route\/Points:\s*(.+)/i);
                        const paxMatch = cleanedMessage.match(/Passengers:\s*(.+)/i);
                        const childMatch = cleanedMessage.match(/Children:\s*(.+)/i);
                        const msgMatch = cleanedMessage.match(/Message:\s*([\s\S]*)/i);

                        extraInfo = `
                            <div class="msg-detail-grid" style="margin-top:8px;">
                                ${ferryMatch ? `<div class="msg-detail-item"><span class="label">Ferry</span><span class="value">${escapeHtml(ferryMatch[1].trim())}</span></div>` : ''}
                                <div class="msg-detail-item"><span class="label">Trip Type</span><span class="value">${escapeHtml(tripType)}</span></div>
                                ${routeMatch ? `<div class="msg-detail-item"><span class="label">Route / Points</span><span class="value">${escapeHtml(routeMatch[1].trim())}</span></div>` : ''}
                                ${paxMatch ? `<div class="msg-detail-item"><span class="label">Passengers</span><span class="value">${escapeHtml(paxMatch[1].trim())}</span></div>` : ''}
                                ${childMatch ? `<div class="msg-detail-item"><span class="label">Children</span><span class="value">${escapeHtml(childMatch[1].trim())}</span></div>` : ''}
                            </div>
                            ${legsHtml ? `<div style="margin-top: 14px;"><div style="font-size: 11px; font-weight: 700; color: #b98432; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">Trip Itinerary</div>${legsHtml}</div>` : ''}
                        `;

                        mainMessage = (msgMatch && msgMatch[1]) ? msgMatch[1].trim() : '—';
                    }

                    bodyEl.innerHTML = `
                        <div class="msg-header-box">
                            <div class="msg-header-avatar">${initial}</div>
                            <div class="msg-header-info">
                                <h5>${escapeHtml(data.name ?? 'Unknown')}</h5>
                                <p>${escapeHtml(data.created_at ?? '')}</p>
                            </div>
                        </div>
                        <div class="msg-detail-grid">
                            <div class="msg-detail-item">
                                <span class="label">Email</span>
                                <span class="value"><a href="mailto:${escapeHtml(data.email)}">${escapeHtml(data.email ?? '—')}</a></span>
                            </div>
                            <div class="msg-detail-item">
                                <span class="label">Phone</span>
                                <span class="value">${escapeHtml(data.phone ?? '—')}</span>
                            </div>
                            <div class="msg-detail-item">
                                <span class="label">Subject</span>
                                <span class="value">${escapeHtml(data.subject ?? '—')}</span>
                            </div>
                            <div class="msg-detail-item">
                                <span class="label">Source</span>
                                <span class="value">${escapeHtml(data.source ?? '—')}</span>
                            </div>
                        </div>
                        ${extraInfo}
                        ${mainMessage && mainMessage !== '—' ? `
                                <div class="msg-message-box" style="margin-top: 16px;">
                                    <span class="label">Message / Special Request</span>
                                    ${escapeHtml(mainMessage)}
                                </div>
                            ` : ''}
                    `;
                })
                .catch(err => {
                    console.error(err);
                    bodyEl.innerHTML = '<div class="alert alert-danger mb-0">Failed to load message.</div>';
                });
        };

        window.deleteMessage = function(id) {
            if (confirm('Delete this message?')) {
                const form = document.getElementById('delete-form-' + id);
                if (form) form.submit();
            }
        };

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    </script>

    <script>
        $(document).ready(function() {
            if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#submissionsTable')) {
                $('#submissionsTable').DataTable({
                    responsive: false,
                    autoWidth: false,
                    order: [
                        [5, 'desc']
                    ],
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    pagingType: 'full_numbers',
                    dom: '<"row mb-3"<"col-md-6"l><"col-md-6"f>>' +
                        '<"row"<"col-md-12"tr>>' +
                        '<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
                    language: {
                        search: "",
                        searchPlaceholder: "Search messages...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No messages found",
                        infoFiltered: "(filtered from _MAX_ total)",
                        zeroRecords: "No matching messages",
                        emptyTable: "No messages available",
                        paginate: {
                            first: "«",
                            previous: "‹",
                            next: "›",
                            last: "»"
                        }
                    },
                    columnDefs: [{
                        orderable: false,
                        targets: [6]
                    }]
                });
            }

            $.fn.dataTable.ext.search.push(function(settings, data) {
                if (settings.nTable.id !== 'submissionsTable') return true;

                const statusFilter = $('#statusFilter').val();
                if (statusFilter) {
                    const statusCell = (data[4] || '').toLowerCase();
                    if (statusFilter === 'unread' && statusCell.indexOf('unread') === -1) return false;
                    if (statusFilter === 'read' && statusCell.indexOf('unread') !== -1) return false;
                }
                return true;
            });

            $('#statusFilter').on('change', function() {
                if ($.fn.DataTable.isDataTable('#submissionsTable')) {
                    $('#submissionsTable').dataTable().api().draw();
                }
            });

            $('#resetFilters').on('click', function() {
                $('#statusFilter').val('');
                if ($.fn.DataTable.isDataTable('#submissionsTable')) {
                    $('#submissionsTable').DataTable().search('').draw();
                }
            });
        });
    </script>
@endsection
