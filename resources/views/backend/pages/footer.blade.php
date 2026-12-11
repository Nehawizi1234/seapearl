@extends('backend.includes.layout')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                        <h4 class="fs-20">Edit Footer Content</h4>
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

                        <form method="POST" action="{{ route('backend.footer.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- ============ NEWSLETTER ============ --}}
                            <h5 class="mb-3 mt-4">Newsletter Section</h5>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label><strong>Newsletter Title</strong></label>
                                    <textarea name="footer_newsletter_title" rows="2" class="form-control">{{ old('footer_newsletter_title', $settings['footer_newsletter_title'] ?? '') }}</textarea>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Email Placeholder</strong></label>
                                    <input type="text" name="footer_newsletter_placeholder" class="form-control"
                                        value="{{ old('footer_newsletter_placeholder', $settings['footer_newsletter_placeholder'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Subscribe Button Text</strong></label>
                                    <input type="text" name="footer_newsletter_button" class="form-control"
                                        value="{{ old('footer_newsletter_button', $settings['footer_newsletter_button'] ?? '') }}">
                                </div>
                            </div>

                            {{-- ============ ABOUT ============ --}}
                            <h5 class="mb-3 mt-4">About Widget</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label><strong>Footer Logo</strong></label>
                                    <input type="file" name="footer_logo" class="form-control" accept="image/*">
                                    <small class="text-muted">PNG/JPG/SVG, max 2MB</small>

                                    @php
                                        $logo = $settings['footer_logo'] ?? 'assets/images/resources/logosea.png';
                                        $logoSrc = str_starts_with($logo, 'uploads/')
                                            ? asset('storage/' . $logo)
                                            : asset($logo);
                                    @endphp
                                    <div class="mt-2">
                                        <img src="{{ $logoSrc }}" alt="logo"
                                            style="height:60px; background:#f5f5f5; padding:6px; border-radius:6px;">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>About Text</strong></label>
                                    <textarea name="footer_about_text" rows="4" class="form-control">{{ old('footer_about_text', $settings['footer_about_text'] ?? '') }}</textarea>
                                </div>
                            </div>

                            {{-- ============ SOCIAL LINKS (Reused from Header) ============ --}}
                            <h5 class="mb-3 mt-4">Social Links</h5>
                            <p class="text-muted fs-13 mb-3">
                                These are shared with the Header. Changes here will also reflect in the Header.
                            </p>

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

                            {{-- ============ QUICK LINKS TITLE ============ --}}
                            <h5 class="mb-3 mt-4">Quick Links Widget</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label><strong>Quick Links Title</strong></label>
                                    <input type="text" name="footer_quick_links_title" class="form-control"
                                        value="{{ old('footer_quick_links_title', $settings['footer_quick_links_title'] ?? '') }}">
                                </div>
                            </div>

                            {{-- ============ OFFICIAL INFO ============ --}}
                            <h5 class="mb-3 mt-4">Official Info Widget</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label><strong>Widget Title</strong></label>
                                    <input type="text" name="footer_info_title" class="form-control"
                                        value="{{ old('footer_info_title', $settings['footer_info_title'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Phone 1</strong></label>
                                    <input type="text" name="footer_phone_1" class="form-control"
                                        value="{{ old('footer_phone_1', $settings['footer_phone_1'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Phone 2</strong></label>
                                    <input type="text" name="footer_phone_2" class="form-control"
                                        value="{{ old('footer_phone_2', $settings['footer_phone_2'] ?? '') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label><strong>Email</strong></label>
                                    <input type="text" name="footer_email" class="form-control"
                                        value="{{ old('footer_email', $settings['footer_email'] ?? '') }}">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label><strong>Address</strong></label>
                                    <textarea name="footer_address" rows="2" class="form-control">{{ old('footer_address', $settings['footer_address'] ?? '') }}</textarea>
                                </div>
                            </div>

                            {{-- ============ COPYRIGHT ============ --}}
                            <h5 class="mb-3 mt-4">Bottom Bar</h5>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label><strong>Copyright Text</strong></label>
                                    <input type="text" name="footer_copyright" class="form-control"
                                        value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}">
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
