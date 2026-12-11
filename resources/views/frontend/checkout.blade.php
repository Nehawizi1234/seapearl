@extends('frontend.includes.layout')

@section('css')
    <style>
        .sp-checkout { padding: 40px 0 60px; background: #f7f3ed; }
        .sp-wrap { width: min(1200px, calc(100% - 40px)); margin: 0 auto; }
        .sp-breadcrumb { font-size: 13px; color: #6c757d; margin-bottom: 20px; }
        .sp-breadcrumb span { margin: 0 6px; }
        .sp-breadcrumb .active { color: #b98432; font-weight: 600; }
        .sp-title { font-family: Georgia, serif; font-size: 32px; color: #102445; margin-bottom: 6px; }
        .sp-subtitle { color: #6c757d; margin-bottom: 30px; }
        .sp-grid { display: grid; grid-template-columns: 1fr 420px; gap: 25px; }
        .sp-card { background: #fff; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,.05); }
        .sp-card-pad { padding: 24px; }
        .sp-section-head { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #f1f3f5; }
        .sp-section-head h2 { font-size: 18px; color: #102445; margin: 0; font-weight: 600; }
        .sp-section-head h2 small { font-size: 13px; color: #8a8a8a; font-weight: 400; }
        .sp-step { width: 32px; height: 32px; border-radius: 50%; background: #b98432; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
        .sp-stay-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 18px; margin-bottom: 18px; }
        .sp-stay-item { display: flex; flex-direction: column; gap: 4px; }
        .sp-label { font-size: 11px; font-weight: 700; color: #102445; text-transform: uppercase; letter-spacing: .5px; }
        .sp-value { font-size: 14px; font-weight: 600; color: #102445; }
        .sp-small { font-size: 11px; color: #8a8a8a; }
        .sp-counter { display: inline-flex; align-items: center; border: 1px solid #e1e4e8; border-radius: 6px; overflow: hidden; background: #fff; width: fit-content; }
        .sp-counter button { width: 32px; height: 32px; border: 0; background: #fff; color: #102445; font-size: 16px; cursor: pointer; }
        .sp-counter button:hover { background: #f7f3ed; }
        .sp-counter strong { min-width: 34px; text-align: center; font-size: 14px; color: #102445; padding: 0 6px; }
        .sp-limit { background: #fdf9f3; border-radius: 6px; padding: 10px 14px; font-size: 12px; color: #6c757d; margin-top: 6px; }
        .sp-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .sp-form-group { display: flex; flex-direction: column; gap: 5px; }
        .sp-form-group label { font-size: 12px; font-weight: 600; color: #343a40; }
        .sp-input { width: 100%; padding: 10px 14px; border: 1px solid #e1e4e8; border-radius: 8px; font-size: 14px; }
        .sp-input:focus { border-color: #b98432; outline: none; box-shadow: 0 0 0 3px rgba(185,132,50,.1); }
        .required { color: #dc3545; }
        .sp-trust { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 10px; }
        .sp-trust-item { display: flex; align-items: center; gap: 12px; padding: 14px; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.04); }
        .sp-trust-icon { width: 40px; height: 40px; border-radius: 50%; background: #fdf9f3; color: #b98432; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .sp-trust-item strong { display: block; font-size: 13px; color: #102445; }
        .sp-trust-item span { font-size: 11px; color: #8a8a8a; }
        .sp-summary { position: sticky; top: 20px; }
        .sp-summary-title { display: flex; align-items: center; gap: 8px; font-size: 15px; font-weight: 700; color: #102445; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f3f5; }
        .sp-icon { color: #b98432; }
        .sp-room { display: flex; gap: 12px; padding-bottom: 18px; border-bottom: 1px solid #f1f3f5; margin-bottom: 18px; }
        .sp-room img { width: 90px; height: 90px; object-fit: cover; border-radius: 8px; }
        .sp-room h3 { font-size: 15px; font-weight: 700; color: #102445; margin: 0 0 4px; }
        .sp-room p { font-size: 12px; color: #6c757d; margin: 2px 0; }
        .sp-price-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 13px; }
        .sp-price-row span { color: #6c757d; }
        .sp-price-row strong { color: #102445; }
        .sp-price-row.discount strong { color: #28a745; }
        .sp-applied { background: #d1f0d8; color: #156f2a; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px; margin-left: 6px; }
        .sp-total { display: flex; justify-content: space-between; align-items: center; padding: 16px 0 8px; border-top: 2px solid #f1f3f5; margin-top: 12px; }
        .sp-total strong { font-size: 18px; color: #b98432; }
        .sp-tax-note { font-size: 11px; color: #8a8a8a; text-align: right; margin-bottom: 16px; }
        .sp-coupon { background: #fdf9f3; border-radius: 8px; padding: 14px; gap: 12px; margin-bottom: 18px; }
        .sp-coupon-icon { font-size: 22px; }
        .sp-coupon-copy { flex: 1; }
        .sp-coupon-copy strong { display: block; font-size: 13px; color: #102445; }
        .sp-coupon-copy span { font-size: 11px; color: #6c757d; }
        .sp-coupon-form { display: flex; gap: 6px; margin-top: 6px; }
        .sp-coupon-form input { flex: 1; padding: 7px 10px; border: 1px solid #e1e4e8; border-radius: 6px; font-size: 12px; }
        .sp-coupon-form button { padding: 7px 14px; background: #b98432; color: #fff; border: 0; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; }
        #couponMessage { font-size: 11px; margin-top: 4px; }
        .sp-payment-title { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: #102445; margin: 18px 0 12px; }
        .sp-payment-option { border: 2px solid #e1e4e8; border-radius: 10px; padding: 14px; margin-bottom: 10px; cursor: pointer; transition: all .2s; }
        .sp-payment-option:hover { border-color: #b98432; }
        .sp-payment-option.selected { border-color: #b98432; background: #fdf9f3; }
        .sp-payment-top { display: flex; align-items: center; gap: 10px; margin-bottom: 6px; }
        .sp-radio { width: 18px; height: 18px; border: 2px solid #ccc; border-radius: 50%; position: relative; flex-shrink: 0; }
        .sp-payment-option.selected .sp-radio { border-color: #b98432; }
        .sp-payment-option.selected .sp-radio::after { content: ""; position: absolute; inset: 3px; background: #b98432; border-radius: 50%; }
        .sp-payment-name { font-size: 14px; font-weight: 700; color: #102445; }
        .sp-payment-desc { font-size: 12px; color: #6c757d; margin-left: 28px; }
        .sp-pay-details { margin-top: 14px; padding-top: 14px; border-top: 1px dashed #e1e4e8; }
        .sp-amount-switch { display: flex; gap: 8px; margin: 10px 0; }
        .sp-amount-switch button { flex: 1; padding: 8px; background: #fff; border: 1px solid #e1e4e8; border-radius: 6px; font-size: 12px; cursor: pointer; }
        .sp-amount-switch button.active { background: #b98432; color: #fff; border-color: #b98432; }
        .sp-amount-label { font-size: 11px; color: #6c757d; text-transform: uppercase; font-weight: 700; }
        .sp-amount { font-size: 24px; font-weight: 700; color: #b98432; margin-bottom: 12px; }
        .sp-submit { width: 100%; padding: 14px; background: #b98432; color: #fff; border: 0; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .2s; }
        .sp-submit:hover { background: #9b6820; transform: translateY(-1px); }
        .sp-submit:disabled { background: #ccc; cursor: not-allowed; transform: none; }
        .sp-terms { text-align: center; font-size: 11px; color: #8a8a8a; margin-top: 12px; }
        .sp-terms a { color: #b98432; text-decoration: none; }
        .sp-secure-note { display: flex; align-items: center; gap: 8px; padding: 10px 14px; background: #eaf7ee; border-radius: 8px; font-size: 12px; color: #14733a; margin-bottom: 14px; }
        @media (max-width: 991px) { .sp-grid { grid-template-columns: 1fr; } .sp-summary { position: static; } }
        @media (max-width: 767px) { .sp-stay-grid { grid-template-columns: 1fr 1fr; } .sp-form-grid { grid-template-columns: 1fr; } .sp-trust { grid-template-columns: 1fr; } }
    </style>
@endsection

@section('content')
    <div class="sp-checkout">
        <div class="sp-wrap">
            <div class="sp-breadcrumb">
                <a href="{{ route('page.main') }}" style="color:#6c757d; text-decoration:none;">Home</a>
                <span>›</span>
                <a href="{{ route('page.rooms') }}" style="color:#6c757d; text-decoration:none;">Rooms</a>
                <span>›</span>
                <span id="breadcrumbRoomName" class="active">Checkout</span>
            </div>
            <h1 class="sp-title">Checkout</h1>
            <p class="sp-subtitle">Fill in your details and complete your booking</p>

            @if ($errors->any())
                <div style="background:#f8d7da; color:#842029; padding:14px; border-radius:8px; margin-bottom:20px;">
                    <ul style="margin:0; padding-left:20px;">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('booking.store') }}" id="bookingForm">
                @csrf
                <input type="hidden" name="room_id" id="hiddenRoomId">
                <input type="hidden" name="room_rate_plan_id" id="hiddenPlanId">
                <input type="hidden" name="checkin" id="hiddenCheckin">
                <input type="hidden" name="checkout" id="hiddenCheckout">
                <input type="hidden" name="adults" id="hiddenAdults">
                <input type="hidden" name="children" id="hiddenChildren">
                <input type="hidden" name="rooms_count" id="hiddenRooms">
                <input type="hidden" name="payment_type" id="hiddenPayType" value="full">
                <input type="hidden" name="payment_method" id="hiddenPayMethod" value="hotel">
                <input type="hidden" name="coupon_code" id="hiddenCouponCode">
                <input type="hidden" name="coupon_discount" id="hiddenCouponDiscount" value="0">

                <input type="hidden" name="razorpay_order_id" id="hiddenRzpOrderId">
                <input type="hidden" name="razorpay_payment_id" id="hiddenRzpPaymentId">
                <input type="hidden" name="razorpay_signature" id="hiddenRzpSignature">

                <div class="sp-grid">
                    <div class="sp-left">
                        <div class="sp-card">
                            <div class="sp-card-pad">
                                <div class="sp-section-head">
                                    <div class="sp-step">1</div>
                                    <h2>Stay Details <small>(From Your Selection)</small></h2>
                                </div>
                                <div class="sp-stay-grid">
                                    <div class="sp-stay-item">
                                        <span class="sp-label">Check-in</span>
                                        <div class="sp-value" id="checkinDisplay">--</div>
                                        <div class="sp-small" id="checkinDay">--</div>
                                    </div>
                                    <div class="sp-stay-item">
                                        <span class="sp-label">Check-out</span>
                                        <div class="sp-value" id="checkoutDisplay">--</div>
                                        <div class="sp-small" id="checkoutDay">--</div>
                                    </div>
                                    <div class="sp-stay-item">
                                        <span class="sp-label">Adults</span>
                                        <div class="sp-counter">
                                            <button type="button" onclick="changeCount('adults',-1)">−</button>
                                            <strong id="adultCount">2</strong>
                                            <button type="button" onclick="changeCount('adults',1)">+</button>
                                        </div>
                                        <div class="sp-small">(Above 6 yrs)</div>
                                    </div>
                                    <div class="sp-stay-item">
                                        <span class="sp-label">Children</span>
                                        <div class="sp-counter">
                                            <button type="button" onclick="changeCount('children',-1)">−</button>
                                            <strong id="childCount">0</strong>
                                            <button type="button" onclick="changeCount('children',1)">+</button>
                                        </div>
                                        <div class="sp-small">(2 - 6 yrs Free)</div>
                                    </div>
                                    <div class="sp-stay-item">
                                        <span class="sp-label">Rooms</span>
                                        <div class="sp-counter">
                                            <button type="button" onclick="changeCount('rooms',-1)">−</button>
                                            <strong id="roomCount">1</strong>
                                            <button type="button" onclick="changeCount('rooms',1)">+</button>
                                        </div>
                                        <div class="sp-small">(Room)</div>
                                    </div>
                                </div>
                                <div class="sp-limit" id="guestLimitText">✓ &nbsp; Loading room occupancy...</div>
                            </div>
                        </div>

                        <div class="sp-card">
                            <div class="sp-card-pad">
                                <div class="sp-section-head">
                                    <div class="sp-step">2</div>
                                    <div>
                                        <h2>Guest Details</h2>
                                        <div class="sp-small">Please enter your details carefully</div>
                                    </div>
                                </div>
                                <div class="sp-form-grid">
                                    <div class="sp-form-group">
                                        <label>Full Name <span class="required">*</span></label>
                                        <input class="sp-input" type="text" name="guest_name" required value="{{ old('guest_name') }}">
                                    </div>
                                    <div class="sp-form-group">
                                        <label>Email Address <span class="required">*</span></label>
                                        <input class="sp-input" type="email" name="guest_email" required value="{{ old('guest_email') }}">
                                    </div>
                                    <div class="sp-form-group">
                                        <label>Mobile Number <span class="required">*</span></label>
                                        <input class="sp-input" type="tel" name="guest_phone" required value="{{ old('guest_phone') }}">
                                    </div>
                                    <div class="sp-form-group">
                                        <label>Address <span class="required">*</span></label>
                                        <input class="sp-input" type="text" name="guest_address" required value="{{ old('guest_address') }}">
                                    </div>
                                    <div class="sp-form-group">
                                        <label>City <span class="required">*</span></label>
                                        <input class="sp-input" type="text" name="guest_city" required value="{{ old('guest_city') }}">
                                    </div>
                                    <div class="sp-form-group">
                                        <label>State <span class="required">*</span></label>
                                        <input class="sp-input" type="text" name="guest_state" required value="{{ old('guest_state') }}">
                                    </div>
                                    <div class="sp-form-group">
                                        <label>Pincode <span class="required">*</span></label>
                                        <input class="sp-input" type="text" name="guest_pincode" required value="{{ old('guest_pincode') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="sp-card">
                            <div class="sp-card-pad">
                                <div class="sp-section-head">
                                    <div class="sp-step">3</div>
                                    <div><h2>Special Request <small>(Optional)</small></h2></div>
                                </div>
                                <textarea class="sp-input" name="special_request" rows="3" placeholder="Write your special requests here...">{{ old('special_request') }}</textarea>
                            </div>
                        </div>

                        <div class="sp-trust">
                            <div class="sp-trust-item">
                                <div class="sp-trust-icon">♢</div>
                                <div><strong>Secure Booking</strong><span>Your data is safe and protected</span></div>
                            </div>
                            <div class="sp-trust-item">
                                <div class="sp-trust-icon">ⓧ</div>
                                <div><strong>Free Cancellation</strong><span>Cancel for free up to 48 hours before check-in</span></div>
                            </div>
                        </div>
                    </div>

                    <aside class="sp-right">
                        <div class="sp-card sp-summary">
                            <div class="sp-card-pad">
                                <div class="sp-summary-title"><span class="sp-icon">▣</span> Booking Summary</div>

                                <div class="sp-room">
                                    <img src="" id="summaryRoomImage" alt="Room">
                                    <div>
                                        <h3 id="summaryRoomName">Loading...</h3>
                                        <p id="summaryRoomView">—</p>
                                        <p id="summaryPlanName">—</p>
                                        <p id="summaryNights">1 Night Stay</p>
                                        <p id="summaryDates">--</p>
                                        <p id="summaryGuests">2 Adults, 0 Children, 1 Room</p>
                                    </div>
                                </div>

                                <div class="sp-price">
                                    <div class="sp-price-row">
                                        <span id="roomChargeLabel">Room Charges</span>
                                        <strong id="roomCharges">₹0.00</strong>
                                    </div>
                                    <div class="sp-price-row" id="extraAdultRow" style="display:none">
                                        <span id="extraAdultLabel">Extra Adult Charges</span>
                                        <strong id="extraAdultCharges">₹0.00</strong>
                                    </div>
                                    <div class="sp-price-row discount" id="couponRow" style="display:none">
                                        <span>Coupon Discount <span class="sp-applied" id="couponApplied">APPLIED</span></span>
                                        <strong id="couponDiscount">- ₹0.00</strong>
                                    </div>
                                    <div class="sp-price-row">
                                        <span>Subtotal</span>
                                        <strong id="subtotal">₹0.00</strong>
                                    </div>
                                </div>

                                <div class="sp-total">
                                    <strong>Total Amount</strong>
                                    <strong id="totalAmount">₹0.00</strong>
                                </div>
                                <div class="sp-tax-note">Inclusive of all taxes</div>

                                <div class="sp-coupon">
                                    <div class="sp-coupon-icon">🎟</div>
                                    <div class="sp-coupon-copy">
                                        <strong>Have a coupon code?</strong>
                                        <span>Apply code to get discount</span>
                                    </div>
                                    <div style="flex:1">
                                        <div class="sp-coupon-form">
                                            <input id="couponCode" type="text" placeholder="Enter coupon code">
                                            <button type="button" onclick="applyCoupon()">APPLY</button>
                                        </div>
                                        <div id="couponMessage"></div>
                                    </div>
                                </div>

                                <div class="sp-payment-title"><span class="sp-icon">▣</span> Payment Method</div>

                                <div class="sp-payment-option selected" id="hotelOption" onclick="selectPayment('hotel')">
                                    <div class="sp-payment-top">
                                        <span class="sp-radio"></span>
                                        <span class="sp-payment-name">Pay at Hotel</span>
                                    </div>
                                    <div class="sp-payment-desc">Pay in cash or card at the time of check-in. Booking will be confirmed by our team.</div>
                                </div>

                                <div class="sp-payment-option" id="onlineOption" onclick="selectPayment('online')">
                                    <div class="sp-payment-top">
                                        <span class="sp-radio"></span>
                                        <span class="sp-payment-name">Pay Online</span>
                                        <span style="background:#28a745; color:#fff; font-size:9px; padding:2px 7px; border-radius:10px; font-weight:700; margin-left:auto;">SECURE</span>
                                    </div>
                                    <div class="sp-payment-desc">Pay securely via Razorpay (UPI, Card, Netbanking, Wallet)</div>

                                    <div class="sp-pay-details">
                                        <div style="font-size:12px;font-weight:700;color:#10284f">Payment Amount</div>
                                        <div class="sp-amount-switch">
                                            <button type="button" id="fullBtn" class="active" onclick="setPayType('full',event)">Pay Full Amount</button>
                                            <button type="button" id="advanceBtn" onclick="setPayType('advance',event)">Pay 30% Advance</button>
                                        </div>
                                        <div class="sp-amount-label" id="payAmountLabel">Amount to Pay</div>
                                        <div class="sp-amount" id="payAmount">₹0.00</div>
                                        <div class="sp-small" id="advanceNote" style="display:none;margin:-7px 0 10px;color:#875719;font-weight:600">
                                            30% Advance — Pay 30% now, rest at hotel.
                                        </div>

                                        <div class="sp-secure-note">
                                            <i class="fas fa-shield-alt"></i>
                                            <span>Secured by <strong>Razorpay</strong>. We don't store your card details.</span>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="sp-submit" id="submitBtn">🔒 CONFIRM BOOKING</button>

                                <div class="sp-terms">
                                    By proceeding, you agree to our<br>
                                    <a href="{{ route('page.terms') }}" target="_blank">Terms & Conditions</a> and <a href="{{ route('page.privacy') }}" target="_blank">Privacy Policy</a>.
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        function swalAlert(icon, title, text = '') {
            return Swal.fire({
                icon: icon,
                title: title,
                text: text,
                confirmButtonColor: '#b98432',
                confirmButtonText: 'OK',
                customClass: { popup: 'sp-swal-popup', title: 'sp-swal-title', confirmButton: 'sp-swal-btn' }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {

            const urlParams = new URLSearchParams(window.location.search);

            const roomId = urlParams.get('room_id');
            const planId = urlParams.get('plan_id');
            const planName = urlParams.get('plan_name') || '';
            const planPrice = parseFloat(urlParams.get('plan_price') || '0');
            const urlCheckin = urlParams.get('checkin');
            const urlCheckout = urlParams.get('checkout');
            const urlAdults = parseInt(urlParams.get('adults') || '2');
            const urlChildren = parseInt(urlParams.get('children') || '0');
            const urlRooms = parseInt(urlParams.get('rooms') || '1');

            if (!roomId) {
                swalAlert('error', 'Invalid Link', 'Please select a room first.').then(() => {
                    window.location.href = '{{ route('page.rooms') }}';
                });
                return;
            }

            let adults = Math.max(1, urlAdults);
            let children = Math.max(0, urlChildren);
            let rooms = Math.max(1, urlRooms);

            // ✅ FIX: Update counters IMMEDIATELY from URL (before async fetch)
            document.getElementById('adultCount').textContent = adults;
            document.getElementById('childCount').textContent = children;
            document.getElementById('roomCount').textContent = rooms;

            let couponDiscount = 0;
            let appliedCouponCode = '';
            let payType = 'full';
            let paymentMethod = 'hotel';
            let roomInfoLoaded = false;   // ✅ FIX: track load state

            let ROOM = {
                name: 'Loading...',
                price: planPrice,
                baseAdults: 0,
                maxExtraAdults: 0,
                extraAdultPrice: 0,
                maxChildren: 0,
                maxGuests: 0,
                view: '',
                image: ''
            };

            let checkinValue = urlCheckin || '';
            let checkoutValue = urlCheckout || '';

            // Fetch room info
            fetch(`/api/room-info/${roomId}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.json())
                .then(data => {
                    ROOM = {
                        name: data.name,
                        price: planPrice || data.price_raw,
                        baseAdults: data.base_adults,
                        maxExtraAdults: data.max_extra_adults,
                        extraAdultPrice: data.extra_adult_price,
                        maxChildren: data.free_children,
                        maxGuests: data.max_guests,
                        view: data.view,
                        image: data.image
                    };
                    roomInfoLoaded = true;   // ✅ FIX

                    document.getElementById('summaryRoomName').textContent = ROOM.name;
                    document.getElementById('summaryRoomView').textContent = ROOM.view || '';
                    const summaryPlanEl = document.getElementById('summaryPlanName');
                    if (planName && planName.trim() !== '') {
                        summaryPlanEl.textContent = planName;
                        summaryPlanEl.style.display = 'block';
                    } else {
                        summaryPlanEl.style.display = 'none';
                    }
                    document.getElementById('summaryRoomImage').src = ROOM.image;
                    document.getElementById('breadcrumbRoomName').textContent = ROOM.name;

                    updateRoomInformation();
                    updateGuestSummary();
                    updateStayDisplay();
                    calculate();
                })
                .catch(err => console.error('Room info fetch failed', err));

            document.getElementById('hiddenRoomId').value = roomId;
            document.getElementById('hiddenPlanId').value = planId || '';

            function money(v) {
                return '₹' + Number(v || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            function formatDateDisplay(v) {
                if (!v) return '--';
                const d = new Date(v + 'T00:00:00');
                return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            }

            function getNights() {
                if (!checkinValue || !checkoutValue) return 1;
                const diff = new Date(checkoutValue + 'T00:00:00') - new Date(checkinValue + 'T00:00:00');
                return Math.max(1, Math.round(diff / 86400000));
            }

            function getExtraAdults() {
                if (!roomInfoLoaded) return 0;
                const included = ROOM.baseAdults * rooms;
                return Math.min(Math.max(0, adults - included), ROOM.maxExtraAdults * rooms);
            }

            function updateGuestSummary() {
                document.getElementById('summaryGuests').textContent =
                    adults + ' Adult' + (adults === 1 ? '' : 's') + ', ' +
                    children + ' Child' + (children === 1 ? '' : 'ren') + ', ' +
                    rooms + ' Room' + (rooms === 1 ? '' : 's');
            }

            function updateRoomInformation() {
                document.getElementById('guestLimitText').innerHTML =
                    '✓ &nbsp; ' + ROOM.baseAdults + ' Adults included + ' +
                    ROOM.maxChildren + ' free children per room. ' +
                    'Extra adults: ₹' + ROOM.extraAdultPrice + ' each / night.';
            }

            function updateCouponRow() {
                const row = document.getElementById('couponRow');
                const el = document.getElementById('couponDiscount');
                if (appliedCouponCode) {
                    row.style.display = 'flex';
                    el.textContent = '- ' + money(couponDiscount);
                } else {
                    row.style.display = 'none';
                    el.textContent = '- ₹0.00';
                }
            }

            function getFinalTotal() {
                const nights = getNights();
                const roomCharges = ROOM.price * nights * rooms;
                const extraAdults = getExtraAdults();
                const extraAdultCharges = extraAdults * ROOM.extraAdultPrice * nights;
                const subtotalBefore = roomCharges + extraAdultCharges;
                const cd = Math.min(Math.max(0, couponDiscount), subtotalBefore);
                return Math.max(0, subtotalBefore - cd);
            }

            function calculate() {
                if (!roomInfoLoaded) return;
                const nights = getNights();
                const roomCharges = ROOM.price * nights * rooms;
                const extraAdults = getExtraAdults();
                const extraAdultCharges = extraAdults * ROOM.extraAdultPrice * nights;
                const subtotalBefore = roomCharges + extraAdultCharges;

                couponDiscount = Math.min(Math.max(0, couponDiscount), subtotalBefore);
                const finalTotal = Math.max(0, subtotalBefore - couponDiscount);

                document.getElementById('roomChargeLabel').textContent = 'Room Charges (' + nights + ' Night' + (nights === 1 ? '' : 's') + ')';
                document.getElementById('roomCharges').textContent = money(roomCharges);

                if (extraAdults > 0) {
                    document.getElementById('extraAdultRow').style.display = 'flex';
                    document.getElementById('extraAdultLabel').textContent = 'Extra Adults (' + extraAdults + ' × ' + nights + ' night' + (nights === 1 ? '' : 's') + ')';
                    document.getElementById('extraAdultCharges').textContent = money(extraAdultCharges);
                } else {
                    document.getElementById('extraAdultRow').style.display = 'none';
                }
                updateCouponRow();
                document.getElementById('subtotal').textContent = money(finalTotal);
                document.getElementById('totalAmount').textContent = money(finalTotal);

                const payAmount = payType === 'advance' ? finalTotal * 0.30 : finalTotal;
                document.getElementById('payAmount').textContent = money(payAmount);
                document.getElementById('advanceNote').style.display = payType === 'advance' ? 'block' : 'none';

                document.getElementById('summaryNights').textContent = nights + ' Night' + (nights === 1 ? '' : 's') + ' Stay';
                document.getElementById('summaryDates').textContent = formatDateDisplay(checkinValue) + ' - ' + formatDateDisplay(checkoutValue);

                document.getElementById('hiddenCheckin').value = checkinValue;
                document.getElementById('hiddenCheckout').value = checkoutValue;
                document.getElementById('hiddenAdults').value = adults;
                document.getElementById('hiddenChildren').value = children;
                document.getElementById('hiddenRooms').value = rooms;
                document.getElementById('hiddenPayType').value = payType;
                document.getElementById('hiddenCouponCode').value = appliedCouponCode;
                document.getElementById('hiddenCouponDiscount').value = couponDiscount;
            }

            // ✅ FIX: changeCount with load-state check
            window.changeCount = function(type, change) {
                if (!roomInfoLoaded) {
                    return swalAlert('info', 'Please Wait', 'Room details are still loading...');
                }

                if (type === 'adults') {
                    const next = adults + change;
                    const minAdults = ROOM.baseAdults * rooms;
                    const maxAdults = (ROOM.baseAdults + ROOM.maxExtraAdults) * rooms;
                    if (next < minAdults) {
                        return swalAlert('warning', 'Minimum Reached', 'Minimum ' + minAdults + ' adults required for ' + rooms + ' room(s).');
                    }
                    if (next > maxAdults) {
                        return swalAlert('warning', 'Limit Reached', 'Maximum ' + maxAdults + ' adults allowed for ' + rooms + ' room(s). Extra adults beyond ' + minAdults + ' are charged ₹' + ROOM.extraAdultPrice + ' per night.');
                    }
                    adults = next;
                    document.getElementById('adultCount').textContent = adults;
                }
                if (type === 'children') {
                    const next = children + change;
                    const maxChildren = ROOM.maxChildren * rooms;
                    if (next < 0) return;
                    if (next > maxChildren) {
                        return swalAlert('warning', 'Limit Reached', 'Maximum ' + maxChildren + ' free children allowed for ' + rooms + ' room(s).');
                    }
                    children = next;
                    document.getElementById('childCount').textContent = children;
                }
                if (type === 'rooms') {
                    const next = Math.max(1, Math.min(5, rooms + change));
                    rooms = next;

                    const maxA = (ROOM.baseAdults + ROOM.maxExtraAdults) * rooms;
                    const minA = ROOM.baseAdults * rooms;
                    if (adults > maxA) adults = maxA;
                    if (adults < minA) adults = minA;

                    const maxC = ROOM.maxChildren * rooms;
                    if (children > maxC) children = maxC;

                    document.getElementById('adultCount').textContent = adults;
                    document.getElementById('childCount').textContent = children;
                    document.getElementById('roomCount').textContent = rooms;
                }
                updateGuestSummary();
                calculate();
            };

            function updateStayDisplay() {
                if (!checkinValue || !checkoutValue) { calculate(); return; }
                const d1 = new Date(checkinValue + 'T00:00:00');
                const d2 = new Date(checkoutValue + 'T00:00:00');
                document.getElementById('checkinDisplay').textContent = formatDateDisplay(checkinValue);
                document.getElementById('checkoutDisplay').textContent = formatDateDisplay(checkoutValue);
                document.getElementById('checkinDay').textContent = d1.toLocaleDateString('en-US', { weekday: 'short' });
                document.getElementById('checkoutDay').textContent = d2.toLocaleDateString('en-US', { weekday: 'short' });
                calculate();
            }

           window.applyCoupon = function() {
    const input = document.getElementById('couponCode');
    const msg = document.getElementById('couponMessage');
    const code = input.value.trim().toUpperCase();

    if (!code) {
        msg.textContent = 'Please enter a coupon code.';
        msg.style.color = '#c62828';
        return;
    }

    // ✅ FIX: Check check-in date is selected
    if (!checkinValue) {
        msg.textContent = '❌ Please select check-in date first.';
        msg.style.color = '#c62828';
        return;
    }

    const nights = getNights();
    const roomCharges = ROOM.price * nights * rooms;
    const extraCharges = getExtraAdults() * ROOM.extraAdultPrice * nights;
    const bookingAmount = roomCharges + extraCharges;

    msg.textContent = 'Checking coupon...';
    msg.style.color = '#6c757d';

    fetch('{{ route('coupon.apply') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                code: code,
                booking_amount: bookingAmount,
                checkin: checkinValue,   
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success === true) {
                appliedCouponCode = data.code;
                couponDiscount = Number(data.discount);
                msg.textContent = 'Coupon ' + data.code + ' applied! You saved ₹' + couponDiscount;
                msg.style.color = '#16833a';
                calculate();
            } else {
                msg.textContent = '❌ ' + (data.message || 'Invalid coupon code.');
                msg.style.color = '#c62828';
                appliedCouponCode = '';
                couponDiscount = 0;
                calculate();
            }
        })
        .catch(err => {
            console.error('Coupon error:', err);
            msg.textContent = 'Network error. Please try again.';
            msg.style.color = '#c62828';
        });
};

            window.selectPayment = function(method) {
                paymentMethod = method;
                document.getElementById('hotelOption').classList.toggle('selected', method === 'hotel');
                document.getElementById('onlineOption').classList.toggle('selected', method === 'online');
                calculate();
            };

            window.setPayType = function(type, e) {
                if (e) e.stopPropagation();
                payType = type;
                document.getElementById('fullBtn').classList.toggle('active', type === 'full');
                document.getElementById('advanceBtn').classList.toggle('active', type === 'advance');
                calculate();
            };

            async function handleOnlinePayment() {
                const amount = Math.round(getFinalTotal() * (payType === 'advance' ? 0.30 : 1) * 100);
                if (amount < 100) {
                    swalAlert('error', 'Invalid Amount', 'Amount must be at least ₹1.');
                    return false;
                }

                let orderData;
                try {
                    const res = await fetch('{{ route('razorpay.create-order') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            amount: amount,
                            room_id: roomId,
                            guest_name: document.querySelector('[name="guest_name"]').value,
                            guest_email: document.querySelector('[name="guest_email"]').value,
                            guest_phone: document.querySelector('[name="guest_phone"]').value,
                            payment_type: payType
                        })
                    });
                    orderData = await res.json();
                    if (!orderData.success) {
                        swalAlert('error', 'Payment Failed', orderData.message || 'Could not create order.');
                        return false;
                    }
                } catch (err) {
                    console.error('Order create error:', err);
                    swalAlert('error', 'Network Error', 'Could not reach server. Please try again.');
                    return false;
                }

                return new Promise((resolve) => {
                    const options = {
                        key: orderData.key,
                        amount: orderData.amount,
                        currency: orderData.currency,
                        name: 'Sea Pearl Homestay',
                        description: 'Room Booking — ' + (payType === 'advance' ? '30% Advance' : 'Full Payment'),
                        image: '{{ asset('assets/images/resources/logosea.png') }}',
                        order_id: orderData.order_id,
                        prefill: {
                            name: orderData.prefill.name,
                            email: orderData.prefill.email,
                            contact: orderData.prefill.contact,
                        },
                        theme: { color: '#b98432' },
                        handler: function(response) {
                            document.getElementById('hiddenRzpOrderId').value = response.razorpay_order_id;
                            document.getElementById('hiddenRzpPaymentId').value = response.razorpay_payment_id;
                            document.getElementById('hiddenRzpSignature').value = response.razorpay_signature;
                            resolve(true);
                        },
                        modal: { ondismiss: function() { resolve(false); } }
                    };

                    try {
                        const rzp = new Razorpay(options);
                        rzp.on('payment.failed', function(resp) {
                            console.error('Payment failed:', resp.error);
                            swalAlert('error', 'Payment Failed', resp.error.description || 'Payment could not be completed.');
                            resolve(false);
                        });
                        rzp.open();
                    } catch (e) {
                        console.error('Razorpay open error:', e);
                        swalAlert('error', 'Error', 'Could not open payment window.');
                        resolve(false);
                    }
                });
            }

            let formSubmitInProgress = false;

            document.getElementById('bookingForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                if (formSubmitInProgress) return;

                if (!checkinValue || !checkoutValue) {
                    return swalAlert('warning', 'Missing Dates', 'Please select check-in and check-out dates.');
                }

                document.getElementById('hiddenCheckin').value = checkinValue;
                document.getElementById('hiddenCheckout').value = checkoutValue;
                document.getElementById('hiddenAdults').value = adults;
                document.getElementById('hiddenChildren').value = children;
                document.getElementById('hiddenRooms').value = rooms;
                document.getElementById('hiddenPayType').value = payType;
                document.getElementById('hiddenPayMethod').value = paymentMethod;
                document.getElementById('hiddenCouponCode').value = appliedCouponCode;
                document.getElementById('hiddenCouponDiscount').value = couponDiscount;

                formSubmitInProgress = true;
                const submitBtn = document.getElementById('submitBtn');
                const originalBtnText = submitBtn.textContent;

                submitBtn.disabled = true;
                submitBtn.textContent = 'Checking availability...';

                try {
                    const res = await fetch('{{ route('booking.check-availability') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            room_id: roomId,
                            checkin: checkinValue,
                            checkout: checkoutValue,
                            rooms: rooms
                        })
                    });
                    const data = await res.json();

                    if (!data.is_available) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalBtnText;
                        formSubmitInProgress = false;
                        return swalAlert('error', 'Rooms Unavailable', data.message);
                    }
                } catch (err) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalBtnText;
                    formSubmitInProgress = false;
                    return swalAlert('error', 'Failed', 'Could not verify availability. Please try again.');
                }

                if (paymentMethod === 'online') {
                    submitBtn.textContent = 'Opening payment...';
                    const paid = await handleOnlinePayment();
                    if (!paid) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalBtnText;
                        formSubmitInProgress = false;
                        return;
                    }
                    submitBtn.textContent = 'Processing payment...';
                } else {
                    submitBtn.textContent = 'Processing...';
                }

                e.target.submit();
            });
        });
    </script>
@endsection