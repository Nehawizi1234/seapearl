<div class="dlabnav">
    <div class="dlabnav-scroll">
        <ul class="metismenu" id="menu">

            {{-- ==================== DASHBOARD ==================== --}}
            <li>
                <a href="{{ route('backend.dashboard') }}" aria-expanded="false">
                    <i class="flaticon-025-dashboard"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            {{-- ==================== PAGES (Content Management) ==================== --}}
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="flaticon-022-copy"></i>
                    <span class="nav-text">Pages Content</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('backend.pages.index') }}">All Pages</a></li>
                    @php
                        $sidebarPages = \App\Models\Page::orderBy('sort_order')->get();
                    @endphp
                    @foreach ($sidebarPages as $sp)
                        <li>
                            <a href="{{ route('backend.pages.index') }}?edit={{ $sp->id }}">
                                {{ $sp->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>

            {{-- ==================== SLIDERS ==================== --}}
            <li>
                <a href="{{ route('backend.blogs.index') }}" aria-expanded="false">
                    <i class="flaticon-022-copy"></i>
                    <span class="nav-text">Blogs</span>
                </a>
            </li>

            {{-- ==================== OFFERS ==================== --}}
            <li class="nav-item">
                <a href="{{ route('backend.services.index') }}"
                    class="nav-link {{ request()->routeIs('backend.services.*') ? 'active' : '' }}">
                    <i class="fas fa-concierge-bell"></i>
                    <span>Services</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('backend.offer-banners.index') }}"
                    class="nav-link {{ request()->routeIs('backend.offer-banners.*') ? 'active' : '' }}">
                    <i class="fas fa-images"></i>
                    <span>Offer Banners</span>
                </a>
            </li>

            {{-- ==================== ACTIVITIES ==================== --}}
            <li class="nav-item">
                <a href="{{ route('backend.activities.index') }}"
                    class="nav-link {{ request()->routeIs('backend.activities.*') ? 'active' : '' }}">
                    <i class="fas fa-water"></i>
                    <span>Activities</span>
                </a>
            </li>

            {{-- ==================== GALLERY ==================== --}}
            <li>
                <a href="{{ route('backend.gallery.index') }}" aria-expanded="false">
                    <i class="flaticon-022-copy"></i>
                    <span class="nav-text">Gallery</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('backend.rooms.index') }}"
                    class="nav-link {{ request()->routeIs('backend.rooms.*') ? 'active' : '' }}">
                    <i class="fas fa-bed"></i>
                    <span>Rooms</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('backend.bookings.index') }}"
                    class="nav-link {{ request()->routeIs('backend.bookings.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>Bookings</span>
                </a>
            </li>
            {{-- ==================== NOTIFICATIONS ==================== --}}
            <li class="nav-item">
                <a href="{{ route('backend.notifications.index') }}"
                    class="nav-link {{ request()->routeIs('backend.notifications.*') ? 'active' : '' }}">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                    @php
                        $sidebarUnread = auth()->user()->unreadNotifications()->count();
                    @endphp
                    @if ($sidebarUnread > 0)
                        <span class="badge light badge-danger ms-auto">{{ $sidebarUnread }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('backend.coupons.index') }}"
                    class="nav-link {{ request()->routeIs('backend.coupons.*') ? 'active' : '' }}">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Coupons</span>
                </a>
            </li>
            {{-- ==================== FORM SUBMISSIONS ==================== --}}
<li>
    <a class="has-arrow" href="javascript:void()" aria-expanded="false">
        <i class="flaticon-050-info"></i>
        <span class="nav-text">Form Submissions</span>
    </a>
    <ul aria-expanded="false">
        <li><a href="{{ route('backend.contact-submissions.index') }}">Contact Form</a></li>
        <li><a href="{{ route('backend.cab-submissions.index') }}">Cab Form</a></li>
        <li><a href="{{ route('backend.ferry-submissions.index') }}">Ferry Form</a></li>
    </ul>
</li>

            {{-- ==================== HEADER / FOOTER ==================== --}}
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="flaticon-022-copy"></i>
                    <span class="nav-text">Site Settings</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('backend.header.edit') }}">Header Content</a></li>
                    <li><a href="{{ route('backend.footer.edit') }}">Footer Content</a></li>
                </ul>
            </li>
            {{-- ==================== ADMINS ==================== --}}
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="flaticon-025-dashboard"></i>
                    <span class="nav-text">Admin Settings</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('backend.profile.view') }}">Profile View</a></li>
                    <li><a href="{{ route('backend.account.settings') }}">Account Settings</a></li>
                </ul>
            </li>

        </ul>
        <div class="copyright">
            <p class="text-center"><strong>Sea Pearl Homestay</strong> © {{ date('Y') }} All Rights Reserved</p>
            <p class="fs-12 text-center">Admin Panel</p>
        </div>
    </div>
</div>
