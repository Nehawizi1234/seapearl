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

        body #roomsTable_wrapper .dataTables_paginate ul.pagination > li,
        body #bookingsTable_wrapper .dataTables_paginate ul.pagination > li {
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
        .guest-table thead th {
            background: #fafafa;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #495057;
            padding: 14px 16px;
            border-bottom: 1px solid #eaeaea;
        }

        .guest-table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #f4f4f4;
        }

        .guest-table tbody tr:hover {
            background: #fafafa;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #d1f0d8;
            color: #156f2a;
        }

        .status-checked_in {
            background: #cfe2ff;
            color: #084298;
        }

        .status-checked_out {
            background: #e2e3e5;
            color: #383d41;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #842029;
        }

        .status-refunded {
            background: #e7d4f7;
            color: #5a2d8c;
        }

        .status-completed {
            background: #b98432;
            color: #fff;
        }

        .booking-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            border-bottom: 1px solid #eaeaea;
            padding: 0 16px;
        }

        .booking-tabs .nav-link {
            border: 0;
            background: transparent;
            color: #6c757d;
            font-weight: 600;
            font-size: 13px;
            padding: 14px 16px;
            border-radius: 0;
            border-bottom: 3px solid transparent;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .booking-tabs .nav-link:hover {
            color: #b98432;
        }

        .booking-tabs .nav-link.active {
            color: #b98432;
            border-bottom-color: #b98432;
            background: transparent;
        }

        .booking-tabs .tab-count {
            background: #eaeaea;
            color: #495057;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
        }

        .booking-tabs .nav-link.active .tab-count {
            background: #b98432;
            color: #fff;
        }

        /* ============================================================
               THREE-DOT ACTIONS DROPDOWN
               ============================================================ */
        .actions-dropdown {
            position: relative;
            display: inline-block;
        }

        .actions-dropdown .dropdown-toggle {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #e1e4e8;
            background: #fff;
            color: #495057;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 16px;
            padding: 0;
            line-height: 1;
        }

        .actions-dropdown .dropdown-toggle:hover,
        .actions-dropdown .dropdown-toggle.active {
            background: #fdf9f3;
            border-color: #b98432;
            color: #b98432;
        }

        .actions-dropdown .dropdown-toggle::after {
            display: none !important;
        }

        .actions-dropdown-menu {
            position: absolute;
            top: calc(100% + 4px);
            right: 0;
            min-width: 200px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            border: 1px solid #f1f3f5;
            padding: 6px;
            z-index: 1000;
            display: none;
            animation: dropdownFade 0.15s ease;
        }

        .actions-dropdown-menu.show {
            display: block;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .actions-dropdown-menu form {
            display: block;
            margin: 0;
        }

        .actions-dropdown-menu button,
        .actions-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 500;
            color: #343a40;
            background: transparent;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            text-align: left;
            transition: all 0.15s;
        }

        .actions-dropdown-menu button:hover,
        .actions-dropdown-menu a:hover {
            background: #f8f9fa;
            color: #1e1e2d;
        }

        .actions-dropdown-menu button i,
        .actions-dropdown-menu a i {
            width: 16px;
            text-align: center;
            font-size: 13px;
        }

        /* Icon colors */
        .action-view i {
            color: #6c757d;
        }

        .action-confirm i {
            color: #28a745;
        }

        .action-complete i {
            color: #b98432;
        }

        .action-invoice i {
            color: #dc3545;
        }

        .action-cancel i {
            color: #dc3545;
        }

        .actions-dropdown-menu button.action-cancel:hover {
            background: #f8d7da;
            color: #842029;
        }

        .actions-dropdown-menu button.action-confirm:hover {
            background: #d1f0d8;
            color: #156f2a;
        }

        .actions-dropdown-menu button.action-complete:hover {
            background: #fdf9f3;
            color: #b98432;
        }

        .actions-dropdown-menu a.action-invoice:hover {
            background: #fdf9f3;
            color: #b98432;
        }

        .dropdown-divider {
            height: 1px;
            background: #f1f3f5;
            margin: 4px 8px;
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
                            <h4 class="mb-1" style="font-size:18px; font-weight:600;">Bookings</h4>
                            <p class="mb-0 text-muted" style="font-size:13px;">
                                Manage guest bookings — confirm after advance payment, complete after full payment
                            </p>
                        </div>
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

        {{-- Tabs + Table --}}
        <div class="row">
            <div class="col-xl-12">
                <div class="card border-0 shadow-sm">
                    <div class="booking-tabs">
                        @php
                            $tabs = [
                                'all' => 'All',
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'completed' => 'Completed',
                                'checked_in' => 'Checked In',
                                'checked_out' => 'Checked Out',
                                'cancelled' => 'Cancelled',
                                'refunded' => 'Refunded',
                            ];
                        @endphp
                        @foreach ($tabs as $key => $label)
                            <a href="{{ route('backend.bookings.index', ['status' => $key]) }}"
                                class="nav-link {{ $status === $key ? 'active' : '' }}">
                                {{ $label }}
                                <span class="tab-count">{{ $counts[$key] ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table guest-table display mb-0" id="bookingsTable">
                                <thead>
                                    <tr>
                                        <th style="width:140px;">Booking Ref</th>
                                        <th>Guest</th>
                                        <th style="width:150px;">Room</th>
                                        <th style="width:170px;">Dates</th>
                                        <th style="width:80px;">Rooms</th>
                                        <th style="width:100px;">Total</th>
                                        <th style="width:100px;">Paid</th>
                                        <th style="width:120px;">Status</th>
                                        <th style="width:100px;">Actions</th>
                                    </tr>
                                </thead>
                               <tbody>
                                     @forelse ($bookings->sortByDesc('created_at') as $booking)
                                        <tr>
                                            <td>
                                                <strong>{{ $booking->booking_ref }}</strong>
                                                <div style="font-size:11px; color:#8a8a8a;">
                                                    {{ $booking->created_at->format('d M, H:i') }}
                                                </div>
                                            </td>
                                            <td>
                                                <strong>{{ $booking->guest_name }}</strong>
                                                <div style="font-size:12px; color:#8a8a8a;">
                                                    {{ $booking->guest_phone }}
                                                </div>
                                            </td>
                                            <td>
                                                {{ $booking->room->name ?? '—' }}
                                                @if ($booking->ratePlan)
                                                    <div style="font-size:11px; color:#8a8a8a;">
                                                        {{ $booking->ratePlan->name }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div>{{ $booking->checkin->format('d M Y') }}</div>
                                                <div style="font-size:12px; color:#8a8a8a;">
                                                    to {{ $booking->checkout->format('d M Y') }}
                                                </div>
                                                <div style="font-size:11px; color:#8a8a8a;">
                                                    {{ $booking->nights }}N
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ $booking->rooms_count }}</span>
                                            </td>
                                            <td>₹{{ number_format($booking->total_amount, 0) }}</td>
                                            <td>
                                                <strong style="color:#28a745;">
                                                    ₹{{ number_format($booking->amount_paid, 0) }}
                                                </strong>
                                                @if ($booking->amount_due > 0)
                                                    <div style="font-size:11px; color:#dc3545;">
                                                        Due ₹{{ number_format($booking->amount_due, 0) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="status-badge status-{{ $booking->status }}">
                                                    {{ str_replace('_', ' ', $booking->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                
                                                <div class="actions-dropdown">
                                                    <button type="button" class="dropdown-toggle"
                                                        onclick="toggleDropdown(event, {{ $booking->id }})">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>

                                                    <div class="actions-dropdown-menu" id="dropdown-{{ $booking->id }}">

                                                        {{-- View --}}
                                                        <a href="{{ route('backend.bookings.show', $booking) }}"
                                                            class="action-view">
                                                            <i class="fas fa-eye"></i>
                                                            View Details
                                                        </a>

                                                        {{-- PENDING Actions --}}
                                                        @if ($booking->status === 'pending')
                                                            <form
                                                                action="{{ route('backend.bookings.confirm', $booking) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button type="submit" class="action-confirm"
                                                                    onclick="return confirm('Confirm this booking? Room will be blocked for these dates.')">
                                                                    <i class="fas fa-check-circle"></i>
                                                                    Confirm Booking
                                                                </button>
                                                            </form>

                                                            <form
                                                                action="{{ route('backend.bookings.mark-completed', $booking) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button type="submit" class="action-complete"
                                                                    onclick="return confirm('Mark as COMPLETED? Full payment received?')">
                                                                    <i class="fas fa-check-double"></i>
                                                                    Mark as Completed
                                                                </button>
                                                            </form>

                                                            <div class="dropdown-divider"></div>

                                                            <form action="{{ route('backend.bookings.cancel', $booking) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button type="submit" class="action-cancel"
                                                                    onclick="return confirm('Cancel this booking?')">
                                                                    <i class="fas fa-times-circle"></i>
                                                                    Cancel Booking
                                                                </button>
                                                            </form>
                                                        @endif

                                                        {{-- CONFIRMED Actions --}}
                                                        @if ($booking->status === 'confirmed')
                                                            <form
                                                                action="{{ route('backend.bookings.mark-completed', $booking) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button type="submit" class="action-complete"
                                                                    onclick="return confirm('Mark as COMPLETED? Full payment received?')">
                                                                    <i class="fas fa-check-double"></i>
                                                                    Mark as Completed
                                                                </button>
                                                            </form>

                                                            <div class="dropdown-divider"></div>

                                                            <form action="{{ route('backend.bookings.cancel', $booking) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button type="submit" class="action-cancel"
                                                                    onclick="return confirm('Cancel this booking?')">
                                                                    <i class="fas fa-times-circle"></i>
                                                                    Cancel Booking
                                                                </button>
                                                            </form>
                                                        @endif

                                                        {{-- CHECKED IN Actions --}}
                                                        @if ($booking->status === 'checked_in')
                                                            <form
                                                                action="{{ route('backend.bookings.mark-completed', $booking) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button type="submit" class="action-complete"
                                                                    onclick="return confirm('Mark as COMPLETED? Full payment received?')">
                                                                    <i class="fas fa-check-double"></i>
                                                                    Mark as Completed
                                                                </button>
                                                            </form>
                                                        @endif

                                                        {{-- Invoice (for confirmed/completed/checked_in/checked_out) --}}
                                                        @if (in_array($booking->status, ['confirmed', 'completed', 'checked_in', 'checked_out']))
                                                            <a href="{{ route('backend.bookings.invoice', $booking) }}"
                                                                class="action-invoice">
                                                                <i class="fas fa-file-pdf"></i>
                                                                Download Invoice
                                                            </a>
                                                        @endif

                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-5 text-muted">
                                                No bookings in this category.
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
@endsection

@section('js')
    <script>
        // ============================================
        // THREE-DOT DROPDOWN TOGGLE
        // ============================================
        function toggleDropdown(event, id) {
            event.stopPropagation();

            const dropdown = document.getElementById('dropdown-' + id);
            const button = event.currentTarget;

            // Close all other dropdowns
            document.querySelectorAll('.actions-dropdown-menu').forEach(function(menu) {
                if (menu !== dropdown) {
                    menu.classList.remove('show');
                }
            });

            document.querySelectorAll('.actions-dropdown .dropdown-toggle').forEach(function(btn) {
                if (btn !== button) {
                    btn.classList.remove('active');
                }
            });

            // Toggle current
            dropdown.classList.toggle('show');
            button.classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.actions-dropdown')) {
                document.querySelectorAll('.actions-dropdown-menu').forEach(function(menu) {
                    menu.classList.remove('show');
                });
                document.querySelectorAll('.actions-dropdown .dropdown-toggle').forEach(function(btn) {
                    btn.classList.remove('active');
                });
            }
        });

        // Close on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.actions-dropdown-menu').forEach(function(menu) {
                    menu.classList.remove('show');
                });
                document.querySelectorAll('.actions-dropdown .dropdown-toggle').forEach(function(btn) {
                    btn.classList.remove('active');
                });
            }
        });
        $(document).ready(function() {
    if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#bookingsTable')) {
        $('#bookingsTable').DataTable({
            responsive: true,
            autoWidth: false,
            order: [], 
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            pagingType: 'full_numbers',
            dom: '<"row mb-3"<"col-md-6"l><"col-md-6"f>>' +
                 '<"row"<"col-md-12"tr>>' +
                 '<"row mt-3"<"col-md-5"i><"col-md-7"p>>',
            language: {
                search: "",
                searchPlaceholder: "Search bookings...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No bookings found",
                infoFiltered: "(filtered from _MAX_ total)",
                zeroRecords: "No matching bookings",
                emptyTable: "No bookings in this category",
                paginate: {
                    first: "«",
                    previous: "‹",
                    next: "›",
                    last: "»"
                }
            },
            columnDefs: [{
                orderable: false,
                targets: [8]        // Actions column
            }]
        });
    }
});
    </script>
@endsection
