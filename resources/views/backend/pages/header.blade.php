@extends('backend.includes.layout')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                        <h4 class="fs-20">Edit Header Content</h4>
                        <a href="{{ route('page.main') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            Preview Site
                        </a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('backend.header.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- ============ TOP BAR ============ --}}
                            <h5 class="mb-3 mt-4">Top Bar</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label><strong>Phone</strong></label>
                                    <input type="text" name="header_phone" class="form-control"
                                        value="{{ old('header_phone', $settings['header_phone'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Email</strong></label>
                                    <input type="text" name="header_email" class="form-control"
                                        value="{{ old('header_email', $settings['header_email'] ?? '') }}">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label><strong>Address</strong></label>
                                    <input type="text" name="header_address" class="form-control"
                                        value="{{ old('header_address', $settings['header_address'] ?? '') }}">
                                </div>
{{-- 
                                <div class="col-md-6 mb-3">
                                    <label><strong>Welcome Text</strong></label>
                                    <input type="text" name="header_welcome_text" class="form-control"
                                        value="{{ old('header_welcome_text', $settings['header_welcome_text'] ?? '') }}">
                                </div> --}}

                                <div class="col-md-6 mb-3">
                                    <label><strong>Timing Text</strong></label>
                                    <input type="text" name="header_timing_text" class="form-control"
                                        value="{{ old('header_timing_text', $settings['header_timing_text'] ?? '') }}">
                                </div>
                            </div>

                            {{-- ============ LOGO ============ --}}
                            <h5 class="mb-3 mt-4">Logo</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label><strong>Site Logo</strong></label>
                                    <input type="file" name="site_logo" class="form-control" accept="image/*">
                                    <small class="text-muted">PNG/JPG/SVG, max 2MB</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Current Logo</strong><br></label>
                                    @php
                                        $logo = $settings['site_logo'] ?? 'assets/images/resources/origsea.png';
                                        $logoSrc = str_starts_with($logo, 'uploads/')
                                            ? asset('storage/' . $logo)
                                            : asset($logo);
                                    @endphp
                                    <img src="{{ $logoSrc }}" alt="logo"
                                        style="height:60px; background:#f5f5f5; padding:6px; border-radius:6px;">
                                </div>
                            </div>

                            {{-- ============ SOCIAL LINKS ============ --}}
                            <h5 class="mb-3 mt-4">Social Links</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label><strong>Facebook URL</strong></label>
                                    <input type="url" name="facebook_url" class="form-control"
                                        value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Instagram URL</strong></label>
                                    <input type="url" name="instagram_url" class="form-control"
                                        value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>YouTube URL</strong></label>
                                    <input type="url" name="youtube_url" class="form-control"
                                        value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Telegram URL</strong></label>
                                    <input type="url" name="telegram_url" class="form-control"
                                        value="{{ old('telegram_url', $settings['telegram_url'] ?? '') }}">
                                </div>
                            </div>

                            {{-- ============ CTA BUTTON ============ --}}
                            <h5 class="mb-3 mt-4">Pay Now Button</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label><strong>Button Text</strong></label>
                                    <input type="text" name="header_pay_text" class="form-control"
                                        value="{{ old('header_pay_text', $settings['header_pay_text'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Button Link</strong></label>
                                    <input type="text" name="header_pay_link" class="form-control"
                                        value="{{ old('header_pay_link', $settings['header_pay_link'] ?? '') }}"
                                        placeholder="https://... or #">
                                </div>
                            </div>

                            {{-- ============ SUBMIT ============ --}}
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                <a href="{{ route('backend.dashboard') }}" class="btn btn-secondary">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
