@extends('backend.includes.layout')

@section('css')
    <style>
        .coupon-table thead th {
            background: #fafafa;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #495057;
            padding: 14px 16px;
            border-bottom: 1px solid #eaeaea;
        }

        .coupon-table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #f4f4f4;
        }

        .coupon-table tbody tr:hover {
            background: #fafafa;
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

        .code-badge {
            background: #fdf9f3;
            color: #b98432;
            border: 1px dashed #b98432;
            padding: 5px 12px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 13px;
            font-weight: 700;
        }

        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-active {
            background: #d1f0d8;
            color: #156f2a;
        }

        .badge-inactive {
            background: #f0e1e1;
            color: #8a3535;
        }

        .badge-type {
            background: #cfe2ff;
            color: #084298;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        /* ============================================================
           MODAL — SCROLLABLE + FIXED HEADER/FOOTER
           ============================================================ */
        #addModal .modal-dialog,
        #editModal .modal-dialog {
            max-height: 92vh;
            margin-top: 40px;
            margin-bottom: 40px;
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
            padding: 18px 26px;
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
            padding: 22px 26px;
            overflow-y: auto;
            flex: 1 1 auto;
            max-height: calc(92vh - 160px);
            background: #fff;
            min-height: 0;
        }

        /* Scrollbar styling */
        #addModal .modal-body::-webkit-scrollbar,
        #editModal .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        #addModal .modal-body::-webkit-scrollbar-track,
        #editModal .modal-body::-webkit-scrollbar-track {
            background: #f8f9fa;
        }

        #addModal .modal-body::-webkit-scrollbar-thumb,
        #editModal .modal-body::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 4px;
        }

        #addModal .modal-body::-webkit-scrollbar-thumb:hover,
        #editModal .modal-body::-webkit-scrollbar-thumb:hover {
            background: #b98432;
        }

        #addModal .modal-footer,
        #editModal .modal-footer {
            padding: 16px 26px;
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
        }

        #addModal .modal-footer .btn-primary:hover,
        #editModal .modal-footer .btn-primary:hover {
            background: #9b6820;
            border-color: #9b6820;
        }

        /* Form section grouping */
        .form-section-group {
            background: #fafbfc;
            border: 1px solid #f1f3f5;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 14px;
        }

        .form-section-group:last-child {
            margin-bottom: 0;
        }

        .form-section-group .form-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #6c757d;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="row mb-3">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h4 class="mb-1" style="font-size:18px; font-weight:600;">Coupons</h4>
                            <p class="mb-0 text-muted" style="font-size:13px;">
                                Manage discount codes for bookings
                            </p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"
                            style="background:#b98432; border-color:#b98432;">
                            <i class="fas fa-plus me-1"></i> Add New Coupon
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

        {{-- TABLE --}}
        <div class="row">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table coupon-table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:60px;">#</th>
                                        <th style="width:150px;">Code</th>
                                        <th>Details</th>
                                        <th style="width:130px;">Discount</th>
                                        <th style="width:150px;">Validity</th>
                                        <th style="width:100px;">Used</th>
                                        <th style="width:100px;">Status</th>
                                        <th style="width:140px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($coupons as $i => $c)
                                        <tr>
                                            <td class="text-muted">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                            <td><span class="code-badge">{{ $c->code }}</span></td>
                                            <td>
                                                <strong>{{ $c->title ?? '—' }}</strong>
                                                @if ($c->description)
                                                    <div style="font-size:12px; color:#8a8a8a;">
                                                        {{ \Illuminate\Support\Str::limit($c->description, 60) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge-type">
                                                    @if ($c->type === 'percent')
                                                        {{ $c->value }}% OFF
                                                    @else
                                                        ₹{{ number_format($c->value, 0) }} OFF
                                                    @endif
                                                </span>
                                               
                                            </td>
                                            <td>
                                                <div style="font-size:12px;">
                                                    @if ($c->valid_from && $c->valid_to)
                                                        {{ $c->valid_from->format('d M') }} —
                                                        {{ $c->valid_to->format('d M Y') }}
                                                    @elseif ($c->valid_to)
                                                        Till {{ $c->valid_to->format('d M Y') }}
                                                    @elseif ($c->valid_from)
                                                        From {{ $c->valid_from->format('d M Y') }}
                                                    @else
                                                        Always
                                                    @endif
                                                </div>
                                               
                                            </td>
                                            <td>
                                                <strong>{{ $c->used_count }}</strong>
                                                @if ($c->usage_limit)
                                                    <span style="color:#8a8a8a;">/ {{ $c->usage_limit }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($c->is_active)
                                                    <span class="badge-status badge-active">Active</span>
                                                @else
                                                    <span class="badge-status badge-inactive">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    onclick="openEditModal({{ $c->id }})">
                                                    <i class="fas fa-pen"></i>
                                                </button>
                                                <form action="{{ route('backend.coupons.destroy', $c) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Delete this coupon?')">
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
                                            <td colspan="8" class="text-center py-5 text-muted">
                                                No coupons yet. Click "Add New Coupon" to create one.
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
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('backend.coupons.store') }}"
                    style="display:flex; flex-direction:column; max-height:92vh;">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle" style="color:#b98432;"></i>
                            Add New Coupon
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="addBody">
                        {{-- Loaded via JS --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Coupon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT MODAL --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" id="editForm" style="display:flex; flex-direction:column; max-height:92vh;">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit" style="color:#b98432;"></i>
                            Edit Coupon
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="editBody">
                        {{-- Loaded via JS --}}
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
        const couponsData = @json($coupons);

        function openEditModal(id) {
            const coupon = couponsData.find(c => c.id === id);
            if (!coupon) return;

            document.getElementById('editForm').action = `/backend/coupons/${id}`;
            document.getElementById('editBody').innerHTML = buildFormHTML(coupon, 'edit');
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }

        function buildFormHTML(c, prefix = 'add') {
            const isEdit = prefix === 'edit';
            return `
            {{-- SECTION 1: BASIC INFO --}}
            <div class="form-section-group">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" value="${c.code || ''}" required
                            placeholder="SEAPEARL100" style="text-transform:uppercase;">
                        <small class="text-muted">Uppercase letters + numbers</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Title (Internal)</label>
                        <input type="text" name="title" class="form-control" value="${c.title || ''}"
                            placeholder="Summer Discount">
                    </div>
                </div>
            </div>

            {{-- SECTION 2: DISCOUNT --}}
            <div class="form-section-group">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-control" required id="${prefix}Type">
                            <option value="fixed" ${c.type === 'fixed' ? 'selected' : ''}>Fixed (₹)</option>
                            <option value="percent" ${c.type === 'percent' ? 'selected' : ''}>Percent (%)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                        <input type="number" name="value" class="form-control" value="${c.value || ''}" required min="0" step="1">
                    </div>
                   
                </div>
            </div>

            {{-- SECTION 3: VALIDITY --}}
            <div class="form-section-group">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Valid From</label>
                        <input type="date" name="valid_from" class="form-control" value="${c.valid_from || ''}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Valid To</label>
                        <input type="date" name="valid_to" class="form-control" value="${c.valid_to || ''}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Usage Limit</label>
                        <input type="number" name="usage_limit" class="form-control" value="${c.usage_limit || ''}" min="1">
                        <small class="text-muted">Empty = unlimited</small>
                    </div>
                </div>
            </div>

            {{-- SECTION 4: CONDITIONS --}}
            <div class="form-section-group">
                <div class="row g-3">
                    
                    ${isEdit ? `
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check" style="padding: 10px 0;">
                                    <input type="checkbox" name="is_active" class="form-check-input" value="1" id="editIsActive" ${c.is_active ? 'checked' : ''}>
                                    <label class="form-check-label" for="editIsActive" style="font-weight:600;">
                                        Active (visible on frontend)
                                    </label>
                                </div>
                            </div>
                        ` : ''}
                </div>
            </div>

            {{-- SECTION 5: NOTES --}}
            <div class="form-section-group">
                <label class="form-label">Description / Internal Notes</label>
                <textarea name="description" rows="2" class="form-control" placeholder="e.g. Summer 2026 discount for loyal customers">${c.description || ''}</textarea>
            </div>
        `;
        }

        // Add modal form init
        document.addEventListener('DOMContentLoaded', function() {
            const addBody = document.getElementById('addBody');
            if (addBody) {
                addBody.innerHTML = buildFormHTML({}, 'add');
            }
        });
    </script>
@endsection
