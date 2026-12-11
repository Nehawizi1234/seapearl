@extends('backend.includes.layout')

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --gold: #b98432;
            --gold-2: #e0b45f;
            --ink: #0d1b2a;
            --ink-2: #1b2a41;
            --muted: #8792a8;
            --line: #eef1f6;
        }

        .dsh {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .dsh * {
            letter-spacing: -.01em
        }

        /* ---------- HERO ---------- */
        .dsh-hero {
            background: linear-gradient(120deg, #0d1b2a 0%, #1b2a41 55%, #2a3d5c 100%);
            border-radius: 22px;
            padding: 30px 34px;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .dsh-hero::after {
            content: "";
            position: absolute;
            right: -60px;
            top: -90px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(185, 132, 50, .45), transparent 65%);
        }

        .dsh-hero h2 {
            font-size: 26px;
            font-weight: 800;
            margin: 0 0 6px;
            color: #fff
        }

        .dsh-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .65);
            font-size: 13.5px
        }

        .badge-live {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .18);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase
        }

        .badge-live span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #36d399;
            box-shadow: 0 0 0 4px rgba(54, 211, 153, .25)
        }

        .hero-act {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            position: relative;
            z-index: 2
        }

        .hero-act a {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .15);
            color: #fff;
            font-size: 12.5px;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 12px;
            text-decoration: none;
            transition: .25s
        }

        .hero-act a:hover {
            background: var(--gold);
            border-color: var(--gold);
            color: #fff;
            transform: translateY(-2px)
        }

        /* ---------- ALERT BAR ---------- */
        .alert-bar {
            background: linear-gradient(135deg, #fff4e0, #fff8ec);
            border: 1px solid #f5d9a8;
            border-left: 4px solid #e0b45f;
            border-radius: 14px;
            padding: 16px 22px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .alert-bar .alert-content {
            display: flex;
            align-items: center;
            gap: 14px;
            flex: 1;
            min-width: 250px;
        }

        .alert-bar .alert-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #b98432, #e0b45f);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .alert-bar .alert-text strong {
            display: block;
            font-size: 14px;
            color: #7a4d10;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .alert-bar .alert-text span {
            font-size: 12.5px;
            color: #a4690c;
        }

        .alert-bar .alert-items {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .alert-bar .alert-item {
            background: #fff;
            border: 1px solid #f5d9a8;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #7a4d10;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all .2s;
        }

        .alert-bar .alert-item:hover {
            background: #b98432;
            color: #fff;
            border-color: #b98432;
        }

        .alert-bar .alert-item b {
            font-size: 14px;
        }

        /* ---------- KPI ---------- */
        .kpi {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: .3s
        }

        .kpi:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 38px rgba(13, 27, 42, .10);
            border-color: transparent
        }

        .kpi__bar {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            border-radius: 0 6px 6px 0
        }

        .kpi__ico {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #fff;
            margin-bottom: 16px
        }

        .kpi__val {
            font-size: 27px;
            font-weight: 800;
            color: var(--ink);
            margin: 0;
            line-height: 1
        }

        .kpi__lbl {
            font-size: 11.5px;
            color: var(--muted);
            font-weight: 600;
            text-transform: uppercase;
            margin: 7px 0 0
        }

        .kpi__chip {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 10.5px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 20px
        }

        /* ---------- PANEL ---------- */
        .pnl {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
            height: 100%
        }

        .pnl__hd {
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--line)
        }

        .pnl__hd h4 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 9px
        }

        .pnl__hd h4 i {
            color: var(--gold)
        }

        .pnl__lnk {
            font-size: 12px;
            font-weight: 700;
            color: var(--gold);
            text-decoration: none
        }

        .pnl__lnk:hover {
            color: #8f6320
        }

        .pnl__bd {
            padding: 20px 22px
        }

        /* ---------- TABLE ---------- */
        .tbl {
            width: 100%;
            margin: 0
        }

        .tbl thead th {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--muted);
            padding: 12px 22px;
            border-bottom: 1px solid var(--line);
            background: #fbfcfe
        }

        .tbl tbody td {
            padding: 14px 22px;
            border-bottom: 1px solid #f6f7fa;
            vertical-align: middle;
            font-size: 13px;
            color: #33415c
        }

        .tbl tbody tr:last-child td {
            border-bottom: 0
        }

        .tbl tbody tr:hover td {
            background: #fbfcfe
        }

        .av {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0
        }

        .cell {
            display: flex;
            align-items: center;
            gap: 11px
        }

        .cell b {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.25
        }

        .cell small {
            font-size: 11px;
            color: var(--muted)
        }

        /* ---------- PILL ---------- */
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase
        }

        .pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor
        }

        .pill.pending {
            background: #fff4e0;
            color: #a4690c
        }

        .pill.confirmed {
            background: #e1f7e7;
            color: #14733a
        }

        .pill.checked_in {
            background: #e3edff;
            color: #0b4fc2
        }

        .pill.checked_out {
            background: #eef0f4;
            color: #4a5568
        }

        .pill.cancelled {
            background: #fde8ea;
            color: #a3222f
        }

        .pill.refunded {
            background: #f0e6fb;
            color: #5d2f91
        }

        .pill.completed {
            background: #fff4e0;
            color: #7a4d10
        }

        /* ---------- REVENUE ---------- */
        .rev {
            border-radius: 18px;
            padding: 24px;
            color: #fff;
            position: relative;
            overflow: hidden;
            height: 100%
        }

        .rev.g {
            background: linear-gradient(135deg, #b98432, #e0b45f)
        }

        .rev.d {
            background: linear-gradient(135deg, #1b2a41, #33507d)
        }

        .rev.p {
            background: linear-gradient(135deg, #6f42c1, #9a72d9)
        }

        .rev.s {
            background: linear-gradient(135deg, #28a745, #5cc77a)
        }

        .rev::before {
            content: "";
            position: absolute;
            right: -40px;
            bottom: -60px;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .09)
        }

        .rev small {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            opacity: .85
        }

        .rev h3 {
            font-size: 29px;
            font-weight: 800;
            margin: 9px 0 16px;
            color: #fff
        }

        .rev .bar {
            height: 7px;
            border-radius: 9px;
            background: rgba(255, 255, 255, .25);
            overflow: hidden
        }

        .rev .bar i {
            display: block;
            height: 100%;
            background: #fff;
            border-radius: 9px
        }

        /* ---------- MSG LIST ---------- */
        .msg {
            display: flex;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #f6f7fa
        }

        .msg:last-child {
            border-bottom: 0
        }

        .msg p {
            margin: 4px 0 0;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.5
        }

        .dot-new {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #e23428;
            display: inline-block;
            margin-left: 5px
        }

        /* ---------- CONTENT TILES ---------- */
        .ctile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border-radius: 14px;
            background: #fbfcfe;
            border: 1px solid var(--line);
            text-decoration: none;
            transition: .25s;
            height: 100%
        }

        .ctile:hover {
            background: #fff;
            border-color: var(--gold);
            box-shadow: 0 10px 26px rgba(185, 132, 50, .13);
            transform: translateY(-3px)
        }

        .ctile i {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 15px
        }

        .ctile b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1
        }

        .ctile span {
            font-size: 11.5px;
            color: var(--muted)
        }

        .empty {
            text-align: center;
            padding: 46px 0;
            color: var(--muted)
        }

        .empty i {
            font-size: 38px;
            opacity: .25;
            display: block;
            margin-bottom: 10px
        }

        /* ---------- UPCOMING LIST ---------- */
        .up-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f6f7fa;
        }

        .up-item:last-child {
            border-bottom: 0;
        }

        .up-date {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fdf9f3, #faf7f1);
            border: 1px solid #f1e8d8;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .up-date b {
            font-size: 16px;
            color: #8b5a1f;
            line-height: 1;
            font-weight: 800;
        }

        .up-date span {
            font-size: 9.5px;
            color: #a4690c;
            text-transform: uppercase;
            font-weight: 700;
            margin-top: 2px;
        }

        .up-info {
            flex: 1;
            min-width: 0;
        }

        .up-info b {
            display: block;
            font-size: 13px;
            color: var(--ink);
            font-weight: 700;
        }

        .up-info small {
            font-size: 11.5px;
            color: var(--muted);
        }
    </style>
@endsection

@section('content')
    @php
        $occupied = $checkedInBookings;
        $occupancy = $totalPhysicalRooms > 0 ? round(($occupied / $totalPhysicalRooms) * 100, 1) : 0;
        $available = max($totalPhysicalRooms - $occupied, 0);
        $revTotal = $totalRevenue + $pendingRevenue;
        $confPct = $revTotal > 0 ? ($totalRevenue / $revTotal) * 100 : 0;
        $pendPct = $revTotal > 0 ? ($pendingRevenue / $revTotal) * 100 : 0;
        $palette = ['#b98432', '#0d6efd', '#6f42c1', '#28a745', '#fd7e14', '#dc3545', '#17a2b8'];

        $kpis = [
            [
                'ico' => 'fa-calendar-check',
                'c' => '#b98432',
                'v' => number_format($totalBookings),
                'l' => 'Total Bookings',
                'chip' => $pendingBookings . ' pending',
                'cb' => '#fff4e0',
                'cc' => '#a4690c',
            ],
            [
                'ico' => 'fa-bed',
                'c' => '#0d6efd',
                'v' => number_format($totalPhysicalRooms),
                'l' => 'Total Rooms',
                'chip' => $available . ' free',
                'cb' => '#e3edff',
                'cc' => '#0b4fc2',
            ],
            [
                'ico' => 'fa-sign-in-alt',
                'c' => '#28a745',
                'v' => number_format($todayCheckins),
                'l' => 'Today Check-In',
                'chip' => $todayCheckouts . ' check-out',
                'cb' => '#e1f7e7',
                'cc' => '#14733a',
            ],
            [
                'ico' => 'fa-envelope',
                'c' => '#6f42c1',
                'v' => number_format($contactMessages),
                'l' => 'Messages',
                'chip' => $unreadMessages . ' unread',
                'cb' => '#f0e6fb',
                'cc' => '#5d2f91',
            ],
        ];
    @endphp

    <div class="container-fluid dsh">

        {{-- ============ HERO ============ --}}
        <div class="dsh-hero">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="badge-live mb-3"><span></span> Live Dashboard</div>
                    <h2>Welcome back, {{ auth()->user()->name ?? 'Admin' }}</h2>
                    <p>{{ now()->format('l, d F Y') }} &nbsp;•&nbsp; {{ $occupancy }}% occupancy &nbsp;•&nbsp;
                        ₹{{ number_format($revTotal, 0) }} lifetime transactions</p>
                </div>
                <div class="col-lg-5 mt-4 mt-lg-0">
                    <div class="hero-act justify-content-lg-end">
                        <a href="{{ route('backend.bookings.index') }}"><i class="fas fa-list me-2"></i>All Bookings</a>
                        <a href="{{ route('backend.rooms.index') }}"><i class="fas fa-bed me-2"></i>Rooms</a>
                        <a href="{{ route('backend.contact-submissions.index') }}"><i
                                class="fas fa-inbox me-2"></i>Inbox</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ PENDING ACTIONS ALERT ============ --}}
        @if ($pendingBookings > 0 || $unreadMessages > 0 || $todayCheckins > 0)
            <div class="alert-bar">
                <div class="alert-content">
                    <div class="alert-icon"><i class="fas fa-bell"></i></div>
                    <div class="alert-text">
                        <strong>Pending Actions</strong>
                        {{-- <span>Aapke action ki zaroorat hai — kuch items pending hain</span> --}}
                    </div>
                </div>
                <div class="alert-items">
                    @if ($pendingBookings > 0)
                        <a href="{{ route('backend.bookings.index', ['status' => 'pending']) }}" class="alert-item">
                            <i class="fas fa-clock"></i>
                            <b>{{ $pendingBookings }}</b> Pending Booking{{ $pendingBookings > 1 ? 's' : '' }}
                        </a>
                    @endif
                    @if ($unreadMessages > 0)
                        <a href="{{ route('backend.contact-submissions.index') }}" class="alert-item">
                            <i class="fas fa-envelope"></i>
                            <b>{{ $unreadMessages }}</b> Unread Message{{ $unreadMessages > 1 ? 's' : '' }}
                        </a>
                    @endif
                    @if ($todayCheckins > 0)
                        <a href="{{ route('backend.bookings.index', ['status' => 'confirmed']) }}" class="alert-item">
                            <i class="fas fa-sign-in-alt"></i>
                            <b>{{ $todayCheckins }}</b> Check-in{{ $todayCheckins > 1 ? 's' : '' }} Today
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- ============ KPI ============ --}}
        <div class="row g-3 mb-3">
            @foreach ($kpis as $k)
                <div class="col-xl-3 col-sm-6">
                    <div class="kpi">
                        <div class="kpi__bar" style="background:{{ $k['c'] }}"></div>
                        <div class="kpi__chip" style="background:{{ $k['cb'] }};color:{{ $k['cc'] }}">
                            {{ $k['chip'] }}</div>
                        <div class="kpi__ico"
                            style="background:linear-gradient(135deg,{{ $k['c'] }},{{ $k['c'] }}bb)">
                            <i class="fas {{ $k['ico'] }}"></i>
                        </div>
                        <h3 class="kpi__val">{{ $k['v'] }}</h3>
                        <p class="kpi__lbl">{{ $k['l'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ============ REVENUE + OCCUPANCY + STATUS DONUT ============ --}}
        <div class="row g-3 mb-3">
            <div class="col-xl-3 col-md-6">
                <div class="rev g">
                    <small><i class="fas fa-check-circle me-1"></i> Confirmed Revenue</small>
                    <h3>₹{{ number_format($totalRevenue, 0) }}</h3>
                    <div class="bar"><i style="width:{{ $confPct }}%"></i></div>
                    <small class="d-block mt-2" style="opacity:.75">{{ round($confPct) }}% of total pipeline</small>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="rev d">
                    <small><i class="fas fa-hourglass-half me-1"></i> Pending Revenue</small>
                    <h3>₹{{ number_format($pendingRevenue, 0) }}</h3>
                    <div class="bar"><i style="width:{{ $pendPct }}%"></i></div>
                    <small class="d-block mt-2" style="opacity:.75">Pipeline waiting for confirmation</small>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="pnl">
                    <div class="pnl__hd">
                        <h4><i class="fas fa-door-open"></i> Occupancy</h4>
                    </div>
                    <div class="pnl__bd pt-0 pb-0 text-center">
                        <div id="occChart"></div>
                        <div class="d-flex justify-content-around pb-3">
                            <div><b style="font-size:17px;color:var(--ink)">{{ $occupied }}</b>
                                <div style="font-size:11px;color:var(--muted)">Occupied</div>
                            </div>
                            <div><b style="font-size:17px;color:var(--ink)">{{ $available }}</b>
                                <div style="font-size:11px;color:var(--muted)">Available</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="pnl">
                    <div class="pnl__hd">
                        <h4><i class="fas fa-chart-pie"></i> Status Mix</h4>
                    </div>
                    <div class="pnl__bd pt-0">
                        <div id="statusChart"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ REVENUE + BOOKINGS TREND ============ --}}
        <div class="row g-3 mb-3">
            <div class="col-xl-8">
                <div class="pnl">
                    <div class="pnl__hd">
                        <h4><i class="fas fa-chart-line"></i> Revenue Trend — Last 30 Days</h4>
                        <span class="pnl__lnk" style="pointer-events:none;">
                            ₹{{ number_format(array_sum($revenueChart), 0) }} total
                        </span>
                    </div>
                    <div class="pnl__bd pt-2">
                        <div id="revenueChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="pnl h-100">
                    <div class="pnl__hd">
                        <h4><i class="fas fa-calendar-day"></i> Bookings Trend — 30d</h4>
                        <span class="pnl__lnk" style="pointer-events:none;">
                            {{ array_sum($bookingChart) }} total
                        </span>
                    </div>
                    <div class="pnl__bd pt-2">
                        <div id="bookingChart"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ BOOKINGS + UPCOMING + MESSAGES ============ --}}
        <div class="row g-3 mb-3">
            <div class="col-xl-5">
                <div class="pnl h-100">
                    <div class="pnl__hd">
                        <h4><i class="fas fa-calendar-alt"></i> Recent Bookings</h4>
                        <a href="{{ route('backend.bookings.index') }}" class="pnl__lnk">View all <i
                                class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                    <div class="table-responsive">
                        <table class="tbl">
                            <thead>
                                <tr>
                                    <th>Guest</th>
                                    <th>Room</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentBookings as $b)
                                    @php $bg = $palette[crc32((string) $b->guest_name) % count($palette)]; @endphp
                                    <tr>
                                        <td>
                                            <div class="cell">
                                                <div class="av" style="background:{{ $bg }}">
                                                    {{ strtoupper(substr($b->guest_name, 0, 1)) }}</div>
                                                <div>
                                                    <b>{{ \Illuminate\Support\Str::limit($b->guest_name, 16) }}</b>
                                                    <small>{{ $b->nights }}N • {{ $b->rooms_count }} Room</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <b style="font-size:12px;color:var(--ink)">
                                                {{ \Illuminate\Support\Str::limit($b->room->name ?? '—', 18) }}
                                            </b>
                                        </td>
                                        <td>
                                            <b style="color:var(--gold);font-size:13px">
                                                ₹{{ number_format($b->total_amount, 0) }}
                                            </b>
                                        </td>
                                        <td>
                                            <span class="pill {{ $b->status }}">
                                                {{ str_replace('_', ' ', $b->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty"><i class="fas fa-inbox"></i>No bookings yet</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="pnl h-100">
                    <div class="pnl__hd">
                        <h4><i class="fas fa-plane-arrival"></i> Upcoming Check-ins</h4>
                        <span class="pnl__lnk" style="pointer-events:none;">Next 7 days</span>
                    </div>
                    <div class="pnl__bd py-2">
                        @forelse ($upcomingCheckins as $u)
                            <div class="up-item">
                                <div class="up-date">
                                    <b>{{ $u->checkin->format('d') }}</b>
                                    <span>{{ $u->checkin->format('M') }}</span>
                                </div>
                                <div class="up-info">
                                    <b>{{ \Illuminate\Support\Str::limit($u->guest_name, 18) }}</b>
                                    <small>
                                        {{ \Illuminate\Support\Str::limit($u->room->name ?? '—', 22) }}
                                        • {{ $u->nights }}N
                                    </small>
                                </div>
                                <span class="pill {{ $u->status }}">
                                    {{ $u->status === 'pending' ? 'Pending' : 'Confirmed' }}
                                </span>
                            </div>
                        @empty
                            <div class="empty"><i class="fas fa-calendar-check"></i>No upcoming check-ins</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-xl-3">
                <div class="pnl h-100">
                    <div class="pnl__hd">
                        <h4><i class="fas fa-envelope"></i> Inbox</h4>
                        <a href="{{ route('backend.contact-submissions.index') }}" class="pnl__lnk">View all</a>
                    </div>
                    <div class="pnl__bd py-2">
                        @forelse ($recentMessages as $m)
                            @php $bg = $palette[crc32((string) ($m->name ?? 'G')) % count($palette)]; @endphp
                            <div class="msg">
                                <div class="av" style="background:{{ $bg }}">
                                    {{ strtoupper(substr($m->name ?? 'G', 0, 1)) }}</div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <b style="font-size:13px;color:var(--ink)">
                                            {{ \Illuminate\Support\Str::limit($m->name ?? 'Guest', 12) }}@if (!$m->is_read)
                                                <i class="dot-new"></i>
                                            @endif
                                        </b>
                                        <small
                                            style="font-size:11px;color:var(--muted)">{{ $m->created_at?->diffForHumans(null, true) }}</small>
                                    </div>
                                    <p>{{ \Illuminate\Support\Str::limit($m->message ?? ($m->email ?? '—'), 50) }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="empty"><i class="fas fa-envelope-open"></i>No messages</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ CONTENT STATS ============ --}}
        <div class="pnl mb-4">
            <div class="pnl__hd">
                <h4><i class="fas fa-globe"></i> Website Content</h4>
            </div>
            <div class="pnl__bd">
                <div class="row g-3">
                    @foreach ([['backend.rooms.index', 'fa-bed', '#b98432', $totalRooms, 'Room Types'], ['backend.activities.index', 'fa-water', '#0d6efd', $totalActivities, 'Activities'], ['backend.blogs.index', 'fa-blog', '#6f42c1', $totalBlogs, 'Blog Posts'], ['backend.gallery.index', 'fa-images', '#28a745', $totalGallery, 'Gallery'], ['backend.services.index', 'fa-concierge-bell', '#fd7e14', $totalServices, 'Services'], ['backend.offer-banners.index', 'fa-image', '#dc3545', $totalBanners, 'Offer Banners']] as $t)
                        <div class="col-xl-2 col-sm-4 col-6">
                            <a href="{{ route($t[0]) }}" class="ctile">
                                <i class="fas {{ $t[1] }}"
                                    style="background:linear-gradient(135deg,{{ $t[2] }},{{ $t[2] }}bb)"></i>
                                <div><b>{{ number_format($t[3]) }}</b><span>{{ $t[4] }}</span></div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    {{-- Hidden chart containers (theme JS requires) --}}
    <div style="display: none;">
        <div id="chartBar"></div>
        <div id="chartBar1"></div>
        <div id="chartBar2"></div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof ApexCharts === 'undefined') return;

            // ============ OCCUPANCY RADIAL ============
            new ApexCharts(document.querySelector("#occChart"), {
                series: [{{ $occupancy }}],
                chart: {
                    type: 'radialBar',
                    height: 210,
                    sparkline: { enabled: true }
                },
                plotOptions: {
                    radialBar: {
                        hollow: { size: '62%' },
                        track: { background: '#f0f2f6' },
                        dataLabels: {
                            name: { offsetY: 22, fontSize: '11px', color: '#8792a8' },
                            value: {
                                offsetY: -12,
                                fontSize: '24px',
                                fontWeight: 800,
                                color: '#0d1b2a'
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        gradientToColors: ['#e0b45f'],
                        stops: [0, 100]
                    }
                },
                colors: ['#b98432'],
                labels: ['Occupied']
            }).render();

            // ============ STATUS DONUT ============
            new ApexCharts(document.querySelector("#statusChart"), {
                series: [
                    {{ (int) $pendingBookings }},
                    {{ (int) $confirmedBookings }},
                    {{ (int) $checkedInBookings }},
                    {{ (int) $checkedOutBookings }},
                    {{ (int) $cancelledBookings }},
                    {{ (int) $refundedBookings }}
                ],
                labels: ['Pending', 'Confirmed', 'Checked In', 'Checked Out', 'Cancelled', 'Refunded'],
                chart: { type: 'donut', height: 240 },
                colors: ['#fd7e14', '#28a745', '#0d6efd', '#94a3b8', '#dc3545', '#6f42c1'],
                stroke: { width: 0 },
                dataLabels: { enabled: false },
                legend: {
                    position: 'bottom',
                    fontSize: '11px',
                    markers: { radius: 12 },
                    itemMargin: { horizontal: 6 }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '68%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Bookings',
                                    fontSize: '11px',
                                    color: '#8792a8',
                                    formatter: function() {
                                        return {{ (int) $totalBookings }};
                                    }
                                }
                            }
                        }
                    }
                }
            }).render();

            // ============ REVENUE TREND (30 DAYS) ============
            new ApexCharts(document.querySelector("#revenueChart"), {
                series: [{
                    name: 'Revenue',
                    data: @json($revenueChart)
                }],
                chart: {
                    type: 'area',
                    height: 280,
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    fontFamily: 'Plus Jakarta Sans, sans-serif'
                },
                colors: ['#b98432'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.02,
                        stops: [0, 100]
                    }
                },
                stroke: { curve: 'smooth', width: 3 },
                dataLabels: { enabled: false },
                grid: {
                    borderColor: '#f1f3f6',
                    strokeDashArray: 4,
                    padding: { left: 10, right: 10, top: 0, bottom: 0 }
                },
                xaxis: {
                    categories: @json($revenueLabels),
                    labels: {
                        style: { fontSize: '10.5px', colors: '#8792a8', fontWeight: 600 },
                        rotate: -45,
                        hideOverlappingLabels: true,
                        showDuplicates: false
                    },
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    tickAmount: 8
                },
                yaxis: {
                    labels: {
                        style: { fontSize: '11px', colors: '#8792a8', fontWeight: 600 },
                        formatter: function(val) {
                            if (val >= 1000) return '₹' + (val / 1000).toFixed(1) + 'k';
                            return '₹' + val;
                        }
                    }
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return '₹' + Number(val).toLocaleString('en-IN');
                        }
                    }
                },
                markers: { size: 0, hover: { size: 5 } }
            }).render();

            // ============ BOOKINGS TREND (30 DAYS) ============
            new ApexCharts(document.querySelector("#bookingChart"), {
                series: [{
                    name: 'Bookings',
                    data: @json($bookingChart)
                }],
                chart: {
                    type: 'bar',
                    height: 280,
                    toolbar: { show: false },
                    fontFamily: 'Plus Jakarta Sans, sans-serif'
                },
                colors: ['#0d6efd'],
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        columnWidth: '55%',
                        distributed: false
                    }
                },
                dataLabels: { enabled: false },
                grid: {
                    borderColor: '#f1f3f6',
                    strokeDashArray: 4,
                    padding: { left: 10, right: 10, top: 0, bottom: 0 }
                },
                xaxis: {
                    categories: @json($revenueLabels),
                    labels: {
                        style: { fontSize: '10.5px', colors: '#8792a8', fontWeight: 600 },
                        rotate: -45,
                        hideOverlappingLabels: true,
                        showDuplicates: false
                    },
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    tickAmount: 6
                },
                yaxis: {
                    labels: {
                        style: { fontSize: '11px', colors: '#8792a8', fontWeight: 600 },
                        formatter: function(val) { return Math.round(val); }
                    }
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return val + ' booking' + (val !== 1 ? 's' : '');
                        }
                    }
                }
            }).render();
        });
    </script>
@endsection