@extends('backend.includes.layout')

@section('css')
    <style>
        .notif-page-card {
            background: #fff;
            border: 1px solid #eef1f6;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .notif-page-head {
            padding: 24px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eef1f6;
            flex-wrap: wrap;
            gap: 12px;
        }

        .notif-page-head h4 {
            margin: 0 0 4px;
            font-size: 18px;
            font-weight: 700;
            color: #102445;
        }

        .notif-page-head p {
            margin: 0;
            font-size: 13px;
            color: #6c757d;
        }

        .notif-page-head .head-actions {
            display: flex;
            gap: 10px;
        }

        .notif-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 0;
            cursor: pointer;
            transition: all 0.15s;
        }

        .notif-btn-gold {
            background: #b98432;
            color: #fff;
        }

        .notif-btn-gold:hover {
            background: #a96f18;
            color: #fff;
        }

        .notif-btn-light {
            background: #f5f6f8;
            color: #495057;
        }

        .notif-btn-light:hover {
            background: #e9ecef;
            color: #102445;
        }

        .notif-list {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .notif-list li {
            list-style: none;
        }

        .notif-item {
            display: flex;
            gap: 14px;
            padding: 18px 28px;
            border-bottom: 1px solid #f4f6f9;
            transition: background 0.15s;
            text-decoration: none;
        }

        .notif-item:hover {
            background: #fbfcfe;
        }

        .notif-item.unread {
            background: #fdf9f3;
        }

        .notif-item.unread:hover {
            background: #faf3e5;
        }

        .notif-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #b98432;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .notif-body {
            flex: 1;
            min-width: 0;
        }

        .notif-body h6 {
            margin: 0 0 4px;
            font-size: 14px;
            font-weight: 600;
            color: #102445;
        }

        .notif-body p {
            margin: 0 0 6px;
            font-size: 13px;
            color: #6c757d;
            line-height: 1.5;
        }

        .notif-body small {
            font-size: 11.5px;
            color: #adb5bd;
        }

        .notif-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #e23428;
            flex-shrink: 0;
            margin-top: 6px;
        }

        .notif-empty {
            padding: 60px 20px;
            text-align: center;
            color: #8a8a8a;
        }

        .notif-empty i {
            font-size: 42px;
            opacity: 0.25;
            display: block;
            margin-bottom: 12px;
        }

        .notif-pagination {
            padding: 20px 28px;
            border-top: 1px solid #eef1f6;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        <div class="notif-page-card">

            {{-- HEADER --}}
            <div class="notif-page-head">
                <div>
                    <h4>Notifications</h4>
                    <p>
                        You have
                        <strong style="color:#b98432;">{{ $unreadCount }}</strong>
                        unread notification{{ $unreadCount === 1 ? '' : 's' }}
                    </p>
                </div>
                <div class="head-actions">
                    <a href="{{ route('backend.dashboard') }}" class="notif-btn notif-btn-light">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    @if ($unreadCount > 0)
                        <form action="{{ route('backend.notifications.mark-all-read') }}" method="POST"
                            style="display:inline;">
                            @csrf
                            <button type="submit" class="notif-btn notif-btn-gold">
                                <i class="fas fa-check-double"></i> Mark All Read
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- LIST --}}
            @if ($notifications->count() > 0)
                <ul class="notif-list">
                    @foreach ($notifications as $notif)
                        @php
                            $data = $notif->data;
                            $isUnread = is_null($notif->read_at);
                        @endphp
                        <li>
                            <a href="{{ $data['url'] ?? '#' }}"
                                class="notif-item {{ $isUnread ? 'unread' : '' }}">
                                <div class="notif-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="notif-body">
                                    <h6>{{ $data['message'] ?? 'New notification' }}</h6>
                                    <p>{{ $data['description'] ?? '' }}</p>
                                    <small>
                                        <i class="far fa-clock"></i>
                                        {{ $notif->created_at->diffForHumans() }}
                                        &nbsp;•&nbsp;
                                        {{ $notif->created_at->format('d M Y, h:i A') }}
                                    </small>
                                </div>
                                @if ($isUnread)
                                    <div class="notif-dot"></div>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- PAGINATION --}}
                @if ($notifications->hasPages())
                    <div class="notif-pagination">
                        {{ $notifications->links() }}
                    </div>
                @endif
            @else
                <div class="notif-empty">
                    <i class="fas fa-bell-slash"></i>
                    <p>No notifications yet.</p>
                </div>
            @endif

        </div>

    </div>
@endsection