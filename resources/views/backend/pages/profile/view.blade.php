@extends('backend.includes.layout')

@section('css')
<style>
    .profile-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, #b98432 0%, #a96f18 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }
    .profile-info-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #f1f3f5;
    }
    .profile-info-row:last-child {
        border-bottom: 0;
    }
    .profile-info-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #fdf9f3;
        color: #b98432;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .profile-info-label {
        font-size: 12px;
        color: #8a8a8a;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: .4px;
    }
    .profile-info-value {
        font-size: 15px;
        color: #1e1e2d;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3">
                    <h4 class="mb-1">My Profile</h4>
                    <p class="text-muted mb-0" style="font-size: 13px;">View your account details</p>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row align-items-center mb-4">
                        <div class="col-md-3 text-center text-md-start">
                            <div class="profile-avatar mx-auto mx-md-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h3 class="mb-1">{{ $user->name }}</h3>
                            <p class="text-muted mb-0">{{ $user->email }}</p>
                            <p class="text-muted mb-0" style="font-size: 12px;">
                                Member since {{ $user->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="profile-info-row">
                        <div class="profile-info-icon"><i class="fas fa-user"></i></div>
                        <div>
                            <div class="profile-info-label">Full Name</div>
                            <div class="profile-info-value">{{ $user->name }}</div>
                        </div>
                    </div>

                    <div class="profile-info-row">
                        <div class="profile-info-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <div class="profile-info-label">Email Address</div>
                            <div class="profile-info-value">{{ $user->email }}</div>
                        </div>
                    </div>

                    <div class="profile-info-row">
                        <div class="profile-info-icon"><i class="fas fa-calendar"></i></div>
                        <div>
                            <div class="profile-info-label">Joined On</div>
                            <div class="profile-info-value">{{ $user->created_at->format('d M Y, h:i A') }}</div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('backend.account.settings') }}" class="btn btn-primary"
                            style="background:#b98432; border-color:#b98432;">
                            <i class="fas fa-pen me-1"></i> Edit Profile / Change Password
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection