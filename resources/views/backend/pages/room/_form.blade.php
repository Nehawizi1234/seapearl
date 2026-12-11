@php
    $isEdit = $room !== null;
    $r = $room;
@endphp

{{-- ============================================================
     SECTION 1: BASIC INFORMATION
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-info-circle"></i> Basic Information
    </div>
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Room Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $r->name ?? '') }}"
                placeholder="e.g. Deluxe Family Room">
        </div>
        <div class="col-md-4">
            <label class="form-label">Total Rooms <span class="text-danger">*</span></label>
            <input type="number" name="total_rooms" class="form-control" required min="1"
                value="{{ old('total_rooms', $r->total_rooms ?? 1) }}">
            <small class="text-muted d-block mt-1">Physical inventory available</small>
        </div>

        <div class="col-md-3">
            <label class="form-label">Price</label>
            <input type="text" name="price" class="form-control" value="{{ old('price', $r->price ?? '') }}"
                placeholder="₹2,500">
        </div>
        <div class="col-md-3">
            <label class="form-label">Old Price</label>
            <input type="text" name="old_price" class="form-control"
                value="{{ old('old_price', $r->old_price ?? '') }}" placeholder="₹3,125">
        </div>
        <div class="col-md-3">
            <label class="form-label">Offer</label>
            <input type="text" name="offer" class="form-control" value="{{ old('offer', $r->offer ?? '') }}"
                placeholder="20% OFF">
        </div>
        <div class="col-md-3">
            <label class="form-label">View</label>
            <input type="text" name="view" class="form-control" value="{{ old('view', $r->view ?? '') }}"
                placeholder="Garden View">
        </div>

        <div class="col-md-3">
            <label class="form-label">Rating</label>
            <input type="text" name="rating" class="form-control" value="{{ old('rating', $r->rating ?? '4.8') }}"
                placeholder="4.8">
        </div>
        <div class="col-md-3">
            <label class="form-label">Reviews</label>
            <input type="text" name="reviews" class="form-control" value="{{ old('reviews', $r->reviews ?? '') }}"
                placeholder="25 Reviews">
        </div>
        <div class="col-md-3">
            <label class="form-label">Room Size</label>
            <input type="text" name="size" class="form-control" value="{{ old('size', $r->size ?? '') }}"
                placeholder="320 sq.ft">
        </div>
        <div class="col-md-3">
            <label class="form-label">Bed Type</label>
            <input type="text" name="bed" class="form-control" value="{{ old('bed', $r->bed ?? '') }}"
                placeholder="1 King Bed">
        </div>

        <div class="col-md-12">
            <label class="form-label">Short Description</label>
            <textarea name="description" rows="2" class="form-control" placeholder="Brief description shown on rooms list">{{ old('description', $r->description ?? '') }}</textarea>
        </div>
    </div>
</div>
{{-- ============================================================
     SECTION: FEATURED IMAGE (SINGLE) — Main Image
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-star"></i> Featured Image
        <span class="badge bg-danger ms-2" style="font-size:10px;">MAIN IMAGE</span>
    </div>
    <p class="text-muted" style="font-size:13px; margin-bottom:16px;">
        Ye image <strong>room card</strong> aur <strong>room detail page ke top</strong> pe dikhegi. Ek hi image select karo.
    </p>

    {{-- Existing featured image (Edit mode) --}}
    @if ($r && $r->featured_image)
        <div class="existing-images-box" style="background:#fff8e6; border-color:#ffe9a8;">
            <div class="existing-images-header" style="color:#8a4a12;">
                <i class="fas fa-star"></i> Current Featured Image
            </div>
            <div class="existing-images-grid">
                <div class="existing-image-item" style="border-color:#b98432;">
                    @php
                        $featSrc = str_starts_with($r->featured_image, 'uploads/')
                            ? asset('storage/' . $r->featured_image)
                            : asset($r->featured_image);
                    @endphp
                    <img src="{{ $featSrc }}" alt="Featured" style="border:2px solid #b98432;">
                    <span class="image-badge" style="background:#b98432;">FEATURED</span>
                </div>
            </div>
        </div>
    @endif

    {{-- Upload area --}}
    <label class="upload-area" for="featuredImageInput">
        <input type="file" id="featuredImageInput" name="featured_image" accept="image/*"
            style="display:none;" onchange="previewFeaturedImage(event)">
        <div class="upload-area-content">
            <i class="fas fa-star"></i>
            <div class="upload-title">
                {{ $r && $r->featured_image ? 'Replace Featured Image' : 'Upload Featured Image' }}
            </div>
            <div class="upload-hint">Single image — JPG, PNG, WEBP — max 5MB</div>
        </div>
    </label>

    {{-- Preview --}}
    <div id="featuredImagePreview" class="preview-grid"></div>
</div>

{{-- ============================================================
     SECTION 2: ROOM IMAGES (MULTIPLE UPLOAD)
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-images"></i> Room Images
        <span class="badge bg-warning text-dark ms-2" style="font-size:10px;">
            Multiple Allowed
        </span>
    </div>

    {{-- Existing Images (Edit mode) --}}
    @if ($r && $r->images && count($r->images) > 0)
        <div class="existing-images-box">
            <div class="existing-images-header">
                <i class="fas fa-check-circle"></i>
                Existing Images ({{ count($r->images) }})
                <span style="font-weight:400; color:#6c757d; margin-left:6px; font-size:11px;">
                    (ye frontend gallery me dikh rahi hain)
                </span>
            </div>
            <div class="existing-images-grid">
                               @foreach ($r->images as $idx => $img)
                    @php
                        $src = str_starts_with($img, 'uploads/') ? asset('storage/' . $img) : asset($img);
                    @endphp
                    <div class="existing-image-item">
                        <img src="{{ $src }}" alt="Image {{ $idx + 1 }}">
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Upload Area --}}
   <label class="upload-area" for="roomImagesInput">
    <input type="file" id="roomImagesInput" name="images[]" accept="image/*" multiple style="display:none;"
        onchange="handleImagesSelect(event)">
        <div class="upload-area-content">
            <i class="fas fa-cloud-upload-alt"></i>
            <div class="upload-title">Click to upload images</div>
            <div class="upload-hint">
                
            </div>
        </div>
    </label>

    {{-- Preview Grid (for newly selected images) --}}
    <div id="roomImagesPreview" class="preview-grid"></div>
</div>

{{-- ============================================================
     SECTION 3: ROOM DETAILS
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-align-left"></i> Room Details
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">About Paragraph 1</label>
            <textarea name="about_1" rows="3" class="form-control" placeholder="Detailed description of the room">{{ old('about_1', $r->about_1 ?? '') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">About Paragraph 2</label>
            <textarea name="about_2" rows="3" class="form-control" placeholder="More details about amenities/features">{{ old('about_2', $r->about_2 ?? '') }}</textarea>
        </div>
        <div class="col-md-3">
            <label class="form-label">Guests (display)</label>
            <input type="text" name="guests" class="form-control" value="{{ old('guests', $r->guests ?? '') }}"
                placeholder="4 Guests">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control"
                value="{{ old('sort_order', $r->sort_order ?? 0) }}">
        </div>
    </div>
</div>

{{-- ============================================================
     SECTION 4: OCCUPANCY RULES
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-users"></i> Occupancy Rules
        <span class="badge bg-danger ms-2" style="font-size:10px;">Booking Logic</span>
    </div>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Base Adults</label>
            <input type="number" name="base_adults" class="form-control" min="1"
                value="{{ old('base_adults', $r->base_adults ?? 2) }}">
            <small class="text-muted d-block mt-1">Included in price</small>
        </div>
        <div class="col-md-3">
            <label class="form-label">Max Guests</label>
            <input type="number" name="max_guests" class="form-control" min="1"
                value="{{ old('max_guests', $r->max_guests ?? 4) }}">
            <small class="text-muted d-block mt-1">Adults + Children total</small>
        </div>
        <div class="col-md-3">
            <label class="form-label">Free Children</label>
            <input type="number" name="free_children" class="form-control" min="0"
                value="{{ old('free_children', $r->free_children ?? 0) }}">
            <small class="text-muted d-block mt-1">Free allowed</small>
        </div>
        <div class="col-md-3">
            <label class="form-label">Child Free Max Age</label>
            <input type="number" name="child_free_max_age" class="form-control" min="0"
                value="{{ old('child_free_max_age', $r->child_free_max_age ?? 5) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Max Extra Adults</label>
            <input type="number" name="max_extra_adults" class="form-control" min="0"
                value="{{ old('max_extra_adults', $r->max_extra_adults ?? 0) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Extra Adult Price (₹)</label>
            <input type="number" name="extra_adult_price" class="form-control" min="0"
                value="{{ old('extra_adult_price', $r->extra_adult_price ?? 500) }}">
            <small class="text-muted d-block mt-1">Per night</small>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_featured" class="form-check-input" value="1"
                    {{ old('is_featured', $r->is_featured ?? false) ? 'checked' : '' }}>
                <label class="form-check-label">Featured Room</label>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     SECTION 5: RATE PLANS
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-tags"></i> Rate Plans
        <span class="badge bg-info ms-2" style="font-size:10px;">Multiple Options</span>
    </div>
    <p class="text-muted" style="font-size:13px; margin-bottom:16px;">
        Har room me multiple rate plans bana sakte ho (Room Only, With Breakfast, Free Cancellation, etc.)
    </p>
    <div id="addRatePlansContainer"></div>
    <button type="button" class="add-row-btn" onclick="addRatePlanRow('addRatePlansContainer')">
        <i class="fas fa-plus"></i> Add Rate Plan
    </button>
</div>

{{-- ============================================================
     SECTION 6: AMENITIES
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-concierge-bell"></i> Room Amenities
    </div>
    <div id="addAmenitiesContainer"></div>
    <button type="button" class="add-row-btn" onclick="addAmenityRow('addAmenitiesContainer', {}, 'amenity')">
        <i class="fas fa-plus"></i> Add Amenity
    </button>
</div>

{{-- ============================================================
     SECTION 7: ROOM SERVICES
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-bell"></i> Room Services
    </div>
    <div id="addServicesContainer"></div>
    <button type="button" class="add-row-btn" onclick="addAmenityRow('addServicesContainer', {}, 'service')">
        <i class="fas fa-plus"></i> Add Service
    </button>
</div>

{{-- ============================================================
     SECTION 8: SEO
     ============================================================ --}}
<div class="form-section">
    <div class="form-section-title">
        <i class="fas fa-search"></i> SEO (Search Engine Optimization)
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control"
                value="{{ old('meta_title', $r->meta_title ?? '') }}"
                placeholder="Deluxe Family Room — Sea Pearl Homestay">
        </div>
        <div class="col-md-6">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" rows="2" class="form-control" placeholder="Spacious deluxe family room...">{{ old('meta_description', $r->meta_description ?? '') }}</textarea>
        </div>
    </div>
</div>
