<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
        <input type="text" name="code" class="form-control" required value="{{ old('code', $coupon->code ?? '') }}"
            placeholder="SEAPEARL100" style="text-transform:uppercase;">
        <small class="text-muted">Uppercase letters + numbers</small>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Title (Internal)</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $coupon->title ?? '') }}"
            placeholder="Summer Discount">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Discount Type <span class="text-danger">*</span></label>
        <select name="type" class="form-control" required>
            <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed (₹)
            </option>
            <option value="percent" {{ old('type', $coupon->type ?? '') === 'percent' ? 'selected' : '' }}>Percent (%)
            </option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Discount Value <span class="text-danger">*</span></label>
        <input type="number" name="value" class="form-control" value="{{ old('value', $coupon->value ?? '') }}"
            required min="0" step="1">
    </div>
   

    <div class="col-md-12 mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" rows="2" class="form-control" placeholder="Internal notes">{{ old('description', $coupon->description ?? '') }}</textarea>
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Valid From</label>
        <input type="date" name="valid_from" class="form-control"
            value="{{ old('valid_from', isset($coupon) && $coupon->valid_from ? $coupon->valid_from->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Valid To</label>
        <input type="date" name="valid_to" class="form-control"
            value="{{ old('valid_to', isset($coupon) && $coupon->valid_to ? $coupon->valid_to->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Usage Limit</label>
        <input type="number" name="usage_limit" class="form-control"
            value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}" min="1">
        <small class="text-muted">Empty = unlimited</small>
    </div>

   
</div>
