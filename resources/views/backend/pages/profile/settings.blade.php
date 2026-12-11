@extends('backend.includes.layout')

@section('css')
<style>
    .settings-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .05);
        margin-bottom: 20px;
        overflow: hidden;
        background: #fff;
    }
    .settings-card-header {
        padding: 20px 24px 16px;
        border-bottom: 1px solid #f1f3f5;
    }
    .settings-card-header h5 {
        font-size: 17px;
        font-weight: 700;
        color: #1e1e2d;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .settings-card-header h5 i {
        color: #b98432;
        font-size: 16px;
    }
    .settings-card-header p {
        font-size: 12.5px;
        color: #8a8a8a;
        margin-bottom: 0;
        padding-left: 24px;
    }
    .settings-card-body {
        padding: 22px 24px 24px;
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
        transition: all .15s ease;
    }
    .form-control:focus {
        border-color: #b98432;
        box-shadow: 0 0 0 3px rgba(185, 132, 50, .1);
        outline: none;
    }
    .btn-gold {
        background: #b98432;
        border-color: #b98432;
        color: #fff;
        padding: 9px 22px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 8px;
        transition: all .15s ease;
    }
    .btn-gold:hover {
        background: #a67328;
        border-color: #a67328;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(185, 132, 50, .3);
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-12">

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

            {{-- PROFILE UPDATE --}}
            <div class="settings-card">
                <div class="settings-card-header">
                    <h5><i class="fas fa-user-edit"></i> Account Settings</h5>
                    <p>Update your name and email address</p>
                </div>
                <div class="settings-card-body">
                    <form method="POST" action="{{ route('backend.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold">
                            <i class="fas fa-save me-1"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>

            {{-- PASSWORD CHANGE --}}
            <div class="settings-card">
                <div class="settings-card-header">
                    <h5><i class="fas fa-lock"></i> Change Password</h5>
                    <p>Use a strong password — minimum 8 characters</p>
                </div>
                <div class="settings-card-body">
                    <form method="POST" action="{{ route('backend.profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold">
                            <i class="fas fa-key me-1"></i> Update Password
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection