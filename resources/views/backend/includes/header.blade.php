<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                {{-- <div class="header-left">
                            <div class="dashboard_bar">
                                Dashboard
                            </div>
                        </div> --}}
                <div class="nav-item d-flex align-items-center">
                    <div class="input-group search-area">
                        <input type="text" class="form-control" placeholder="">
                        <span class="input-group-text"><a href="javascript:void(0)"><i
                                    class="flaticon-381-search-2"></i></a></span>
                    </div>
                </div>
                <ul class="navbar-nav header-right">


                    @php
                        $notifications = auth()->user()->notifications()->latest()->take(10)->get();
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                    @endphp

                    <li class="nav-item dropdown notification_dropdown">
                        <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19.375" height="24"
                                viewBox="0 0 19.375 24">
                                <g id="_006-notification" data-name="006-notification"
                                    transform="translate(-341.252 -61.547)">
                                    <path id="Path_1954" data-name="Path 1954"
                                        d="M349.741,65.233V62.747a1.2,1.2,0,1,1,2.4,0v2.486a8.4,8.4,0,0,1,7.2,8.314v4.517l.971,1.942a3,3,0,0,1-2.683,4.342h-5.488a1.2,1.2,0,1,1-2.4,0h-5.488a3,3,0,0,1-2.683-4.342l.971-1.942V73.547a8.4,8.4,0,0,1,7.2-8.314Zm1.2,2.314a6,6,0,0,0-6,6v4.8a1.208,1.208,0,0,1-.127.536l-1.1,2.195a.6.6,0,0,0,.538.869h13.375a.6.6,0,0,0,.536-.869l-1.1-2.195a1.206,1.206,0,0,1-.126-.536v-4.8a6,6,0,0,0-6-6Z"
                                        transform="translate(0 0)" fill="#135846" fill-rule="evenodd" />
                                </g>
                            </svg>
                            @if ($unreadCount > 0)
                                <span
                                    class="badge light text-white bg-primary rounded-circle">{{ $unreadCount }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="widget-media p-3"
                                style="height:380px; min-width: 320px; max-height:380px; overflow-y:auto; overflow-x:hidden;">
                                <ul class="timeline">
                                    @forelse ($notifications as $notif)
                                        @php
                                            $data = $notif->data;
                                            $isUnread = is_null($notif->read_at);
                                        @endphp
                                        <li>
                                            <div class="timeline-panel"
                                                style="{{ $isUnread ? 'background:#fdf9f3; border-radius:8px; padding:8px;' : '' }}">
                                                <div class="media me-2 media-info"
                                                    style="width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center; background:#b98432; color:#fff; font-weight:700; flex-shrink:0;">
                                                    <i class="fas fa-calendar-check"></i>
                                                </div>
                                                <div class="media-body">
                                                    <h6 class="mb-1" style="font-size:13px;">
                                                        <a href="{{ $data['url'] ?? '#' }}"
                                                            style="color:#1e1e2d; text-decoration:none;">
                                                            {{ $data['message'] ?? 'New booking received' }}
                                                        </a>
                                                    </h6>
                                                    <small class="d-block">
                                                        {{ $notif->created_at->diffForHumans() }}
                                                    </small>
                                                </div>
                                            </div>
                                        </li>
                                    @empty
                                        <li>
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-bell-slash" style="font-size:32px; opacity:0.3;"></i>
                                                <p class="mt-2 mb-0">No notifications</p>
                                            </div>
                                        </li>
                                    @endforelse
                                </ul>
                            </div>
                            <div style="display:flex; border-top:1px solid #eef1f6;">
                                <a href="{{ route('backend.notifications.index') }}" class="all-notification"
                                    style="flex:1; border-top:0; border-right:1px solid #eef1f6;">
                                    View All
                                </a>
                                @if ($unreadCount > 0)
                                    <a href="#" class="all-notification" style="flex:1; border-top:0;"
                                        onclick="event.preventDefault(); document.getElementById('mark-all-read-form').submit();">
                                        Mark all read
                                    </a>
                                    <form id="mark-all-read-form"
                                        action="{{ route('backend.notifications.mark-all-read') }}" method="POST"
                                        style="display:none;">
                                        @csrf
                                    </form>
                                @endif
                            </div>
                        </div>
                    </li>

                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                            @if (auth()->user()->avatar ?? false)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" width="20"
                                    alt="" />
                            @else
                                <div
                                    style="width:32px; height:32px; border-radius:50%; background:#b98432; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="{{ route('backend.profile.view') }}" class="dropdown-item ai-icon">
                                <svg id="icon-user2" xmlns="http://www.w3.org/2000/svg" class="text-primary"
                                    width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span class="ms-2">Profile </span>
                            </a>

                            <a href="{{ route('backend.account.settings') }}" class="dropdown-item ai-icon">
                                <svg id="icon-inbox1" xmlns="http://www.w3.org/2000/svg" class="text-success"
                                    width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                    </path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                                <span class="ms-2">Account Settings</span>
                            </a>
                            <a href="{{ route('logout') }}" class="dropdown-item ai-icon"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <svg xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18"
                                    height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12">
                                    </line>
                                </svg>
                                <span class="ms-2">Logout </span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                style="display:none;">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
