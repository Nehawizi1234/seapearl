@extends('frontend.includes.layout')

@section('content')

    <div class="sp-checkout">
        <div class="sp-wrap">
            <div class="sp-breadcrumb">Home <span>›</span> Rooms <span>›</span> Deluxe Family Room <span>›</span> <span
                    class="active">Checkout</span></div>
            <h1 class="sp-title">Checkout</h1>
            <p class="sp-subtitle">Fill in your details and complete your booking</p>

            <div class="sp-grid">
                <div class="sp-left">
                    <div class="sp-card">
                        <div class="sp-card-pad">
                            <div class="sp-section-head">
                                <div class="sp-step">1</div>
                                <h2>Stay Details <small>(From Your Selection)</small></h2>
                            </div>

                            <div class="sp-stay-grid">
                                <div class="sp-stay-item"> <span class="sp-label">Check-in</span>
                                    <div class="sp-value" id="checkinDisplay">--</div>
                                    <div class="sp-small" id="checkinDay">--</div>
                                    <div class="sp-stay-edit-fields"> <input type="date" id="checkinEdit"> </div>
                                </div>
                                <div class="sp-stay-item"> <span class="sp-label">Check-out</span>
                                    <div class="sp-value" id="checkoutDisplay">--</div>
                                    <div class="sp-small" id="checkoutDay">--</div>
                                    <div class="sp-stay-edit-fields"> <input type="date" id="checkoutEdit"> </div>
                                </div>
                                <div class="sp-stay-item"> <span class="sp-label">Adults</span>
                                    <div class="sp-counter"> <button type="button"
                                            onclick="changeCount('adults',-1)">−</button> <strong id="adultCount">2</strong>
                                        <button type="button" onclick="changeCount('adults',1)">+</button> </div>
                                    <div class="sp-small">(Above 6 yrs)</div>
                                </div>
                                <div class="sp-stay-item"> <span class="sp-label">Children</span>
                                    <div class="sp-counter"> <button type="button"
                                            onclick="changeCount('children',-1)">−</button> <strong
                                            id="childCount">0</strong> <button type="button"
                                            onclick="changeCount('children',1)">+</button> </div>
                                    <div class="sp-small">(2 - 6 yrs Free)</div>
                                </div>
                                <div class="sp-stay-item"> <span class="sp-label">Rooms</span>
                                    <div class="sp-counter"> <button type="button"
                                            onclick="changeCount('rooms',-1)">−</button> <strong id="roomCount">1</strong>
                                        <button type="button" onclick="changeCount('rooms',1)">+</button> </div>
                                    <div class="sp-small">(Room)</div>
                                </div>
                            </div>
                            <div class="sp-limit" id="guestLimitText"> ✓ &nbsp; Loading room occupancy... </div>

                            <div class="sp-limit">✓ &nbsp; Maximum 5 guests allowed in this room (Adults + Children
                                combined)</div>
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
                                <div class="sp-form-group"><label>Full Name <span class="required">*</span></label><input
                                        class="sp-input" type="text" placeholder="Enter full name"></div>
                                <div class="sp-form-group"><label>Email Address <span
                                            class="required">*</span></label><input class="sp-input" type="email"
                                        placeholder="Enter email address"></div>
                                <div class="sp-form-group"><label>Mobile Number <span
                                            class="required">*</span></label><input class="sp-input" type="tel"
                                        placeholder="Enter mobile number"></div>
                                <div class="sp-form-group"><label>Address <span class="required">*</span></label><input
                                        class="sp-input" type="text" placeholder="Enter your address"></div>
                                <div class="sp-form-group"><label>City <span class="required">*</span></label><input
                                        class="sp-input" type="text" placeholder="Enter city"></div>
                                <div class="sp-form-group"><label>State <span class="required">*</span></label><input
                                        class="sp-input" type="text" placeholder="Enter state"></div>
                                <div class="sp-form-group"><label>Pincode <span class="required">*</span></label><input
                                        class="sp-input" type="text" placeholder="Enter pincode"></div>
                            </div>
                        </div>
                    </div>

                    <div class="sp-card">
                        <div class="sp-card-pad">
                            <div class="sp-section-head">
                                <div class="sp-step">3</div>
                                <div>
                                    <h2>Special Request <small>(Optional)</small></h2>
                                </div>
                            </div>
                            <textarea class="sp-input" placeholder="Write your special requests here..."></textarea>
                            <div class="sp-small">We will do our best to accommodate your request.</div>
                        </div>
                    </div>

                    <div class="sp-trust">
                        <div class="sp-trust-item">
                            <div class="sp-trust-icon">♢</div>
                            <div><strong>Secure Booking</strong><span>Your data is safe and protected</span></div>
                        </div>
                        <div class="sp-trust-item">
                            <div class="sp-trust-icon">ⓧ</div>
                            <div><strong>Free Cancellation</strong><span>Cancel for free up to 48 hours before
                                    check-in</span></div>
                        </div>
                    </div>
                </div>

                <aside class="sp-right">
                    <div class="sp-card sp-summary">
                        <div class="sp-card-pad">
                            <div class="sp-summary-title"><span class="sp-icon">▣</span> Booking Summary</div>
                            <div class="sp-room">
                                <img src="{{ asset('images/deluxe-family-room.jpg') }}" alt="Deluxe Family Room">
                                <div>
                                    <h3 id="summaryRoomName">Room</h3>
                                    <p id="summaryRoomView">Garden View</p>
                                    <p id="summaryNights">1 Night Stay</p>
                                    <p id="summaryDates">--</p>
                                    <p id="summaryGuests">2 Adults, 0 Children, 1 Room</p>
                                </div>
                            </div>

                            <div class="sp-price">
                                <div class="sp-price-row"> <span id="roomChargeLabel">Room Charges</span> <strong
                                        id="roomCharges">₹0.00</strong> </div>
                                <div class="sp-price-row discount"> <span>Discount</span> <strong id="offerDiscount">-
                                        ₹0.00</strong> </div>
                                <div class="sp-price-row" id="extraAdultRow" style="display:none"> <span
                                        id="extraAdultLabel">Extra Adult Charges</span> <strong
                                        id="extraAdultCharges">₹0.00</strong> </div>
                                <div class="sp-price-row discount"> <span>Coupon Discount</span> <span class="sp-applied"
                                        id="couponApplied" style="display:none"> APPLIED </span> <strong
                                        id="couponDiscount">- ₹0.00</strong> </div>
                                <div class="sp-price-row"> <span>Subtotal</span> <strong id="subtotal">₹0.00</strong>
                                </div>
                                <div class="sp-price-row"> <span>Taxes & Fees</span> <strong>₹0.00</strong> </div>
                            </div>

                            <div class="sp-total"><strong>Total Amount</strong><strong id="totalAmount">₹8,998.50</strong>
                            </div>
                            <div class="sp-tax-note">Inclusive of all taxes</div>

                            <div class="sp-coupon sp-coupon-right">
                                <div class="sp-coupon-icon">🎟</div>
                                <div class="sp-coupon-copy"><strong>Have a coupon code?</strong><span>Apply code to get
                                        discount on your booking</span></div>
                                <div style="flex:1">
                                    <div class="sp-coupon-form"><input id="couponCode" type="text"
                                            placeholder="Enter coupon code"><button type="button"
                                            onclick="applyCoupon()">APPLY</button></div>
                                    <div id="couponMessage"></div>
                                </div>
                            </div>

                            <div class="sp-payment-title"><span class="sp-icon">▣</span> Payment Method</div>

                            <div class="sp-payment-option" id="hotelOption" onclick="selectPayment('hotel')">
                                <div class="sp-payment-top"><span class="sp-radio"></span><span
                                        class="sp-payment-name">Pay at Hotel</span></div>
                                <div class="sp-payment-desc">You can pay in cash or card at the time of check-in.</div>
                            </div>

                            <div class="sp-payment-option selected" id="nowOption" onclick="selectPayment('now')">
                                <div class="sp-payment-top"><span class="sp-radio"></span><span
                                        class="sp-payment-name">Pay Now</span></div>
                                <div class="sp-payment-desc">Pay securely via UPI and confirm your booking.</div>
                                <div class="sp-pay-details">
                                    <div style="font-size:12px;font-weight:700;color:#10284f">Payment Amount</div>
                                    <div class="sp-amount-switch"><button type="button" id="fullBtn" class="active"
                                            onclick="setPayType('full',event)">Pay Full Amount</button><button
                                            type="button" id="advanceBtn" onclick="setPayType('advance',event)">Pay
                                            Advance</button></div>
                                    <div class="sp-amount-label" id="payAmountLabel">Amount to Pay</div>
                                    <div class="sp-amount" id="payAmount">₹8,998.50</div>
                                    <div class="sp-small" id="advanceNote"
                                        style="display:none;margin:-7px 0 10px;color:#875719;font-weight:600">30% Advance —
                                        Pay 30% of the final booking amount now.</div>
                                    <div class="sp-qr-area"><img class="sp-qr"
                                            src="{{ asset('assets/images/qr code1.png') }}" alt="UPI QR Code">
                                        <div class="sp-upi">Scan & pay using any UPI app<br><span>UPI
                                                ID</span><br><strong>seapearl@okicici</strong> <button type="button"
                                                class="sp-copy" onclick="copyUPI(event)">Copy</button></div>
                                    </div>
                                    <div class="sp-utr"><label>Transaction ID / UTR <span
                                                class="required">*</span></label><input class="sp-input" id="utr"
                                            type="text" placeholder="Enter Transaction ID / UTR">
                                        <div class="sp-note">After payment, enter UTR and click Submit Booking.</div>
                                    </div>
                                    <button type="button" class="sp-submit" onclick="submitBooking()">🔒 &nbsp; SUBMIT
                                        BOOKING</button>
                                </div>
                            </div>

                            <button type="button" class="sp-submit" id="hotelSubmit" style="display:none"
                                onclick="submitBooking()">SUBMIT BOOKING</button>
                            <div class="sp-terms">By proceeding, you agree to our<br><a href="#">Terms &
                                    Conditions</a> and <a href="#">Privacy Policy</a>.</div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>



    <script>
        /* =====================================================
       ROOM DATA
    ===================================================== */

        const urlParams = new URLSearchParams(window.location.search);

        const roomKey =
            urlParams.get('room') || 'family-room';

        const roomName =
            urlParams.get('room_name') || 'Deluxe Family Room';

        const roomPriceFromUrl =
            parseFloat(
                (urlParams.get('room_price') || '0')
                .replace(/[₹,\s]/g, '')
            ) || 0;


        /* =====================================================
           ROOM CONFIGURATION
        ===================================================== */

        const ROOM_CONFIG = {

            'family-room': {

                name: 'Deluxe Family Room',

                /*
                 * IMPORTANT
                 *
                 * Room Details page already gives discounted
                 * selling price.
                 *
                 * Example:
                 * Original = ₹3,125
                 * 25% OFF = ₹625
                 * Final = ₹2,500
                 *
                 * Checkout uses ₹2,500 directly.
                 *
                 * NO 25% discount is applied again.
                 */

                price: roomPriceFromUrl || 2500,

                offer: 0,

                baseAdults: 5,

                maxExtraAdults: 2,

                /* ₹600 per extra adult / night */

                extraAdultPrice: 600,

                maxChildren: 2,

                view: 'Garden View'

            },


            'deluxe-double-room': {

                name: 'Deluxe Double Room',

                price: roomPriceFromUrl || 1600,

                offer: 0,

                baseAdults: 3,

                maxExtraAdults: 1,

                extraAdultPrice: 600,

                maxChildren: 2,

                view: 'Garden View'

            },


            'standar-room': {

                name: 'Standard Room',

                price: roomPriceFromUrl || 1500,

                offer: 0,

                baseAdults: 3,

                maxExtraAdults: 0,

                extraAdultPrice: 600,

                maxChildren: 2,

                view: 'Garden View'

            }

        };


        const ROOM =
            ROOM_CONFIG[roomKey] ||
            ROOM_CONFIG['family-room'];


        /* =====================================================
           BOOKING VALUES
        ===================================================== */

        let adults =
            Math.max(
                1,
                parseInt(urlParams.get('adults')) || 2
            );


        let children =
            Math.max(
                0,
                parseInt(urlParams.get('children')) || 0
            );


        let rooms =
            Math.max(
                1,
                parseInt(urlParams.get('rooms')) || 1
            );


        /* =====================================================
           COUPON
        ===================================================== */

        /*
         * Current applied coupon.
         *
         * If another coupon is applied,
         * it automatically replaces this one.
         */

        let couponDiscount = 0;

        let appliedCouponCode = '';


        /* =====================================================
           PAYMENT
        ===================================================== */

        let payType = 'full';

        let paymentMethod = 'now';


        /* =====================================================
           DATE ELEMENTS
        ===================================================== */

        const checkinEdit =
            document.getElementById('checkinEdit');

        const checkoutEdit =
            document.getElementById('checkoutEdit');


        const urlCheckin =
            urlParams.get('checkin');

        const urlCheckout =
            urlParams.get('checkout');


        if (checkinEdit && urlCheckin) {

            checkinEdit.value =
                urlCheckin;

        }


        if (checkoutEdit && urlCheckout) {

            checkoutEdit.value =
                urlCheckout;

        }


        /* =====================================================
           MONEY FORMAT
        ===================================================== */

        function money(value) {

            return '₹' +
                Number(value || 0).toLocaleString(
                    'en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }
                );

        }


        /* =====================================================
           DATE FORMAT
        ===================================================== */

        function formatDateDisplay(value) {

            if (!value) {

                return '--';

            }


            const date =
                new Date(
                    value + 'T00:00:00'
                );


            return date.toLocaleDateString(
                'en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }
            );

        }


        /* =====================================================
           GET NIGHTS
        ===================================================== */

        function getNights() {

            if (
                !checkinEdit ||
                !checkoutEdit
            ) {

                return 1;

            }


            if (
                !checkinEdit.value ||
                !checkoutEdit.value
            ) {

                return 1;

            }


            const checkin =
                new Date(
                    checkinEdit.value +
                    'T00:00:00'
                );


            const checkout =
                new Date(
                    checkoutEdit.value +
                    'T00:00:00'
                );


            const difference =
                checkout - checkin;


            if (difference <= 0) {

                return 1;

            }


            return Math.max(
                1,
                Math.round(
                    difference / 86400000
                )
            );

        }


        /* =====================================================
           GET EXTRA ADULTS
        ===================================================== */

        function getExtraAdults() {

            const includedAdults =
                ROOM.baseAdults * rooms;


            const extra =
                Math.max(
                    0,
                    adults - includedAdults
                );


            return Math.min(
                extra,
                ROOM.maxExtraAdults * rooms
            );

        }


        /* =====================================================
           UPDATE GUEST SUMMARY
        ===================================================== */

        function updateGuestSummary() {

            const summary =
                document.getElementById(
                    'summaryGuests'
                );


            if (!summary) {

                return;

            }


            summary.textContent =
                adults +
                ' Adult' +
                (adults === 1 ? '' : 's') +
                ', ' +

                children +
                ' Child' +
                (children === 1 ? '' : 'ren') +
                ', ' +

                rooms +
                ' Room' +
                (rooms === 1 ? '' : 's');

        }


        /* =====================================================
           ROOM INFORMATION
        ===================================================== */

        function updateRoomInformation() {

            const roomNameEl =
                document.getElementById(
                    'summaryRoomName'
                );


            const roomViewEl =
                document.getElementById(
                    'summaryRoomView'
                );


            const limitEl =
                document.getElementById(
                    'guestLimitText'
                );


            if (roomNameEl) {

                roomNameEl.textContent =
                    ROOM.name;

            }


            if (roomViewEl) {

                roomViewEl.textContent =
                    ROOM.view;

            }


            if (limitEl) {

                limitEl.innerHTML =
                    '✓ &nbsp; ' +
                    ROOM.baseAdults +
                    ' Adults included + ' +
                    ROOM.maxChildren +
                    ' free children per room. ' +
                    'Extra adults: ₹' +
                    ROOM.extraAdultPrice +
                    ' each / night.';

            }

        }


        /* =====================================================
           HIDE ROOM DISCOUNT ROW
        ===================================================== */

        function hideRoomDiscountRow() {

            const offerEl =
                document.getElementById(
                    'offerDiscount'
                );


            if (!offerEl) {

                return;

            }


            /*
             * Hide the complete discount row.
             */

            offerEl.style.display = 'none';


            /*
             * Find nearest common row/container.
             */

            let row =
                offerEl.closest('.summary-row');


            if (!row) {

                row =
                    offerEl.closest('.d-flex');

            }


            if (!row) {

                row =
                    offerEl.parentElement;

            }


            if (row) {

                row.style.display =
                    'none';

            }

        }


        /* =====================================================
           SHOW / HIDE COUPON ROW
        ===================================================== */

        function updateCouponRowVisibility() {

            const couponEl =
                document.getElementById(
                    'couponDiscount'
                );


            if (!couponEl) {

                return;

            }


            /*
             * Find complete coupon row.
             */

            let couponRow =
                couponEl.closest('.summary-row');


            if (!couponRow) {

                couponRow =
                    couponEl.closest('.d-flex');

            }


            if (!couponRow) {

                couponRow =
                    couponEl.parentElement;

            }


            /*
             * Coupon row is hidden until
             * a coupon is actually applied.
             */

            if (appliedCouponCode) {

                if (couponRow) {

                    couponRow.style.display =
                        'flex';

                }


                couponEl.textContent =
                    '- ' +
                    money(couponDiscount);


                /*
                 * Show applied badge if available.
                 */

                const applied =
                    document.getElementById(
                        'couponApplied'
                    );


                if (applied) {

                    applied.style.display =
                        'inline-block';

                    applied.textContent =
                        'APPLIED';

                }

            } else {

                if (couponRow) {

                    couponRow.style.display =
                        'none';

                }


                couponEl.textContent =
                    '- ₹0.00';


                const applied =
                    document.getElementById(
                        'couponApplied'
                    );


                if (applied) {

                    applied.style.display =
                        'none';

                }

            }

        }


        /* =====================================================
           MAIN CALCULATION
        ===================================================== */

        function calculate() {

            const nights =
                getNights();


            /*
             * =================================================
             * ROOM CHARGES
             * =================================================
             *
             * ROOM.price is ALREADY the final selling price.
             *
             * NO 25% discount here.
             */

            const roomCharges =
                ROOM.price *
                nights *
                rooms;


            /*
             * =================================================
             * EXTRA ADULTS
             * =================================================
             */

            const extraAdults =
                getExtraAdults();


            const extraAdultCharges =
                extraAdults *
                ROOM.extraAdultPrice *
                nights;


            /*
             * =================================================
             * SUBTOTAL BEFORE COUPON
             * =================================================
             */

            const subtotalBeforeCoupon =
                Math.max(
                    0,
                    roomCharges +
                    extraAdultCharges
                );


            /*
             * =================================================
             * COUPON
             * =================================================
             */

            couponDiscount =
                Math.min(
                    Math.max(
                        0,
                        Number(couponDiscount || 0)
                    ),
                    subtotalBeforeCoupon
                );


            /*
             * =================================================
             * FINAL TOTAL
             * =================================================
             */

            const finalTotal =
                Math.max(
                    0,
                    subtotalBeforeCoupon -
                    couponDiscount
                );


            /* =================================================
               ROOM CHARGES
            ================================================= */

            const roomChargeLabel =
                document.getElementById(
                    'roomChargeLabel'
                );


            const roomChargesEl =
                document.getElementById(
                    'roomCharges'
                );


            if (roomChargeLabel) {

                roomChargeLabel.textContent =
                    'Room Charges (' +
                    nights +
                    ' Night' +
                    (nights === 1 ? '' : 's') +
                    ')';

            }


            if (roomChargesEl) {

                roomChargesEl.textContent =
                    money(roomCharges);

            }


            /* =================================================
               DISCOUNT - ALWAYS HIDDEN
            ================================================= */

            hideRoomDiscountRow();


            /* =================================================
               EXTRA ADULT ROW
            ================================================= */

            const extraAdultRow =
                document.getElementById(
                    'extraAdultRow'
                );


            const extraAdultLabel =
                document.getElementById(
                    'extraAdultLabel'
                );


            const extraAdultChargesEl =
                document.getElementById(
                    'extraAdultCharges'
                );


            if (extraAdults > 0) {

                if (extraAdultRow) {

                    extraAdultRow.style.display =
                        'flex';

                }


                if (extraAdultLabel) {

                    extraAdultLabel.textContent =
                        'Extra Adults (' +
                        extraAdults +
                        ')';

                }


                if (extraAdultChargesEl) {

                    extraAdultChargesEl.textContent =
                        money(extraAdultCharges);

                }

            } else {

                if (extraAdultRow) {

                    extraAdultRow.style.display =
                        'none';

                }

            }


            /* =================================================
               COUPON ROW
            ================================================= */

            updateCouponRowVisibility();


            /* =================================================
               TOTAL
            ================================================= */

            const subtotalEl =
                document.getElementById(
                    'subtotal'
                );


            const totalEl =
                document.getElementById(
                    'totalAmount'
                );


            if (subtotalEl) {

                subtotalEl.textContent =
                    money(finalTotal);

            }


            if (totalEl) {

                totalEl.textContent =
                    money(finalTotal);

            }


            /* =================================================
               PAYMENT AMOUNT
            ================================================= */

            const paymentAmount =
                payType === 'advance' ?
                finalTotal * 0.30 :
                finalTotal;


            const payAmount =
                document.getElementById(
                    'payAmount'
                );


            if (payAmount) {

                payAmount.textContent =
                    money(paymentAmount);

            }


            /* =================================================
               ADVANCE NOTE
            ================================================= */

            const advanceNote =
                document.getElementById(
                    'advanceNote'
                );


            if (advanceNote) {

                advanceNote.style.display =
                    payType === 'advance' ?
                    'block' :
                    'none';

            }


            /* =================================================
               SUMMARY NIGHTS
            ================================================= */

            const summaryNights =
                document.getElementById(
                    'summaryNights'
                );


            if (summaryNights) {

                summaryNights.textContent =
                    nights +
                    ' Night' +
                    (nights === 1 ? '' : 's') +
                    ' Stay';

            }


            /* =================================================
               SUMMARY DATES
            ================================================= */

            const summaryDates =
                document.getElementById(
                    'summaryDates'
                );


            if (
                summaryDates &&
                checkinEdit &&
                checkoutEdit
            ) {

                summaryDates.textContent =
                    formatDateDisplay(
                        checkinEdit.value
                    ) +
                    ' - ' +
                    formatDateDisplay(
                        checkoutEdit.value
                    );

            }

        }


        /* =====================================================
           COUNTERS
        ===================================================== */

        function changeCount(type, change) {


            /* =================================================
               ADULTS
            ================================================= */

            if (type === 'adults') {

                const next =
                    adults + change;


                if (next < 1) {

                    return;

                }


                const maximumAdults =
                    (
                        ROOM.baseAdults +
                        ROOM.maxExtraAdults
                    ) * rooms;


                if (next > maximumAdults) {

                    return alert(
                        'Maximum ' +
                        maximumAdults +
                        ' adults allowed for ' +
                        rooms +
                        ' room' +
                        (rooms === 1 ? '' : 's') +
                        '.'
                    );

                }


                adults =
                    next;


                const adultCount =
                    document.getElementById(
                        'adultCount'
                    );


                if (adultCount) {

                    adultCount.textContent =
                        adults;

                }

            }


            /* =================================================
               CHILDREN
            ================================================= */

            if (type === 'children') {

                const next =
                    children + change;


                const maximumChildren =
                    ROOM.maxChildren * rooms;


                if (next < 0) {

                    return;

                }


                if (next > maximumChildren) {

                    return alert(
                        'Maximum ' +
                        maximumChildren +
                        ' free children allowed for ' +
                        rooms +
                        ' room' +
                        (rooms === 1 ? '' : 's') +
                        '.'
                    );

                }


                children =
                    next;


                const childCount =
                    document.getElementById(
                        'childCount'
                    );


                if (childCount) {

                    childCount.textContent =
                        children;

                }

            }


            /* =================================================
               ROOMS
            ================================================= */

            if (type === 'rooms') {

                const next =
                    Math.max(
                        1,
                        rooms + change
                    );


                rooms =
                    next;


                const maximumAdults =
                    (
                        ROOM.baseAdults +
                        ROOM.maxExtraAdults
                    ) * rooms;


                if (adults > maximumAdults) {

                    adults =
                        maximumAdults;

                }


                const maximumChildren =
                    ROOM.maxChildren * rooms;


                if (children > maximumChildren) {

                    children =
                        maximumChildren;

                }


                const roomCount =
                    document.getElementById(
                        'roomCount'
                    );


                const adultCount =
                    document.getElementById(
                        'adultCount'
                    );


                const childCount =
                    document.getElementById(
                        'childCount'
                    );


                if (roomCount) {

                    roomCount.textContent =
                        rooms;

                }


                if (adultCount) {

                    adultCount.textContent =
                        adults;

                }


                if (childCount) {

                    childCount.textContent =
                        children;

                }

            }


            updateGuestSummary();

            calculate();

        }


        /* =====================================================
           DATE UPDATE
        ===================================================== */

        function updateStayDisplay() {

            if (
                !checkinEdit ||
                !checkoutEdit
            ) {

                return;

            }


            const checkin =
                checkinEdit.value;


            const checkout =
                checkoutEdit.value;


            if (
                !checkin ||
                !checkout
            ) {

                calculate();

                return;

            }


            const cin =
                new Date(
                    checkin +
                    'T00:00:00'
                );


            const cout =
                new Date(
                    checkout +
                    'T00:00:00'
                );


            if (cout <= cin) {

                alert(
                    'Check-out date must be after check-in date.'
                );

                return false;

            }


            const checkinDisplay =
                document.getElementById(
                    'checkinDisplay'
                );


            const checkoutDisplay =
                document.getElementById(
                    'checkoutDisplay'
                );


            const checkinDay =
                document.getElementById(
                    'checkinDay'
                );


            const checkoutDay =
                document.getElementById(
                    'checkoutDay'
                );


            if (checkinDisplay) {

                checkinDisplay.textContent =
                    formatDateDisplay(checkin);

            }


            if (checkoutDisplay) {

                checkoutDisplay.textContent =
                    formatDateDisplay(checkout);

            }


            if (checkinDay) {

                checkinDay.textContent =
                    cin.toLocaleDateString(
                        'en-US', {
                            weekday: 'short'
                        }
                    );

            }


            if (checkoutDay) {

                checkoutDay.textContent =
                    cout.toLocaleDateString(
                        'en-US', {
                            weekday: 'short'
                        }
                    );

            }


            /*
             * Checkout must be after check-in.
             */

            const nextDay =
                new Date(
                    cin
                );


            nextDay.setDate(
                nextDay.getDate() + 1
            );


            const nextYear =
                nextDay.getFullYear();


            const nextMonth =
                String(
                    nextDay.getMonth() + 1
                ).padStart(
                    2,
                    '0'
                );


            const nextDate =
                String(
                    nextDay.getDate()
                ).padStart(
                    2,
                    '0'
                );


            checkoutEdit.min =
                nextYear +
                '-' +
                nextMonth +
                '-' +
                nextDate;


            calculate();

            return true;

        }


        /* =====================================================
           COUPON
        ===================================================== */

        function applyCoupon() {

            const input =
                document.getElementById(
                    'couponCode'
                );


            const msg =
                document.getElementById(
                    'couponMessage'
                );


            if (!input) {

                return;

            }


            const code =
                input.value
                .trim()
                .toUpperCase();


            /* =================================================
               EMPTY COUPON
            ================================================= */

            if (!code) {

                if (msg) {

                    msg.textContent =
                        'Please enter a coupon code.';

                    msg.style.color =
                        '#c62828';

                }

                return;

            }


            /* =================================================
               AVAILABLE COUPONS
            ================================================= */

            const coupons = {

                'SEAPEARL100': {

                    type: 'fixed',

                    value: 100

                },


                'SEA500': {

                    type: 'fixed',

                    value: 500

                },


                'SEAPEARL': {

                    type: 'fixed',

                    value: 1000

                },


                'WELCOME10': {

                    type: 'percent',

                    value: 10

                }

            };


            /* =================================================
               INVALID COUPON
            ================================================= */

            if (!coupons[code]) {

                if (msg) {

                    msg.textContent =
                        'Invalid coupon code.';

                    msg.style.color =
                        '#c62828';

                }

                return;

            }


            /* =================================================
               CURRENT BOOKING
            ================================================= */

            const nights =
                getNights();


            const roomCharges =
                ROOM.price *
                nights *
                rooms;


            const extraAdults =
                getExtraAdults();


            const extraCharges =
                extraAdults *
                ROOM.extraAdultPrice *
                nights;


            const subtotal =
                Math.max(
                    0,
                    roomCharges +
                    extraCharges
                );


            /* =================================================
               NEW COUPON CALCULATION
            ================================================= */

            let newDiscount = 0;


            if (
                coupons[code].type === 'percent'
            ) {

                newDiscount =
                    subtotal *
                    coupons[code].value /
                    100;

            } else {

                newDiscount =
                    coupons[code].value;

            }


            /*
             * Coupon cannot exceed subtotal.
             */

            newDiscount =
                Math.min(
                    newDiscount,
                    subtotal
                );


            /* =================================================
               IMPORTANT
               NEW COUPON REPLACES OLD COUPON
            ================================================= */

            appliedCouponCode =
                code;


            couponDiscount =
                newDiscount;


            /* =================================================
               SHOW MESSAGE
            ================================================= */

            if (msg) {

                msg.textContent =
                    'Coupon ' +
                    code +
                    ' applied successfully.';

                msg.style.color =
                    '#16833a';

            }


            /* =================================================
               INPUT REMAINS ENABLED
               SO USER CAN APPLY ANOTHER COUPON
            ================================================= */

            input.disabled =
                false;


            /* =================================================
               APPLY BUTTON REMAINS ENABLED
            ================================================= */

            const couponButton =
                document.getElementById(
                    'applyCouponButton'
                );


            if (couponButton) {

                couponButton.disabled =
                    false;

            }


            /*
             * Update applied badge.
             */

            const applied =
                document.getElementById(
                    'couponApplied'
                );


            if (applied) {

                applied.style.display =
                    'inline-block';

                applied.textContent =
                    'APPLIED';

            }


            /*
             * Recalculate everything.
             */

            calculate();

        }


        /* =====================================================
           PAYMENT METHOD
        ===================================================== */

        function selectPayment(method) {

            paymentMethod =
                method;


            const hotel =
                document.getElementById(
                    'hotelOption'
                );


            const now =
                document.getElementById(
                    'nowOption'
                );


            const hotelSubmit =
                document.getElementById(
                    'hotelSubmit'
                );


            if (hotel) {

                hotel.classList.toggle(
                    'selected',
                    method === 'hotel'
                );

            }


            if (now) {

                now.classList.toggle(
                    'selected',
                    method === 'now'
                );

            }


            if (hotelSubmit) {

                hotelSubmit.style.display =
                    method === 'hotel' ?
                    'block' :
                    'none';

            }


            calculate();

        }


        /* =====================================================
           PAYMENT TYPE
        ===================================================== */

        function setPayType(type, event) {

            if (event) {

                event.stopPropagation();

            }


            payType =
                type;


            const full =
                document.getElementById(
                    'fullBtn'
                );


            const advance =
                document.getElementById(
                    'advanceBtn'
                );


            if (full) {

                full.classList.toggle(
                    'active',
                    type === 'full'
                );

            }


            if (advance) {

                advance.classList.toggle(
                    'active',
                    type === 'advance'
                );

            }


            calculate();

        }


        /* =====================================================
           COPY UPI
        ===================================================== */

        function copyUPI(event) {

            if (event) {

                event.stopPropagation();

            }


            if (
                navigator.clipboard &&
                navigator.clipboard.writeText
            ) {

                navigator.clipboard.writeText(
                    'seapearl@okicici'
                );

            }


            if (event) {

                const button =
                    event.target;


                button.textContent =
                    'Copied';


                setTimeout(
                    function() {

                        button.textContent =
                            'Copy';

                    },
                    1200
                );

            }

        }


        /* =====================================================
           SUBMIT BOOKING
        ===================================================== */

        function submitBooking() {

            if (paymentMethod === 'now') {

                const utr =
                    document.getElementById(
                        'utr'
                    );


                if (
                    !utr ||
                    !utr.value.trim()
                ) {

                    return alert(
                        'Please enter the Transaction ID / UTR after making the payment.'
                    );

                }

            }


            alert(
                'Booking submitted successfully.'
            );

        }


        /* =====================================================
           INITIAL LOAD
        ===================================================== */

        document.addEventListener(
            'DOMContentLoaded',
            function() {


                /* =================================================
                   INITIAL COUNTERS
                ================================================= */

                const adultCount =
                    document.getElementById(
                        'adultCount'
                    );


                const childCount =
                    document.getElementById(
                        'childCount'
                    );


                const roomCount =
                    document.getElementById(
                        'roomCount'
                    );


                if (adultCount) {

                    adultCount.textContent =
                        adults;

                }


                if (childCount) {

                    childCount.textContent =
                        children;

                }


                if (roomCount) {

                    roomCount.textContent =
                        rooms;

                }


                /* =================================================
                   ROOM INFORMATION
                ================================================= */

                updateRoomInformation();


                /* =================================================
                   HIDE 0 DISCOUNT IMMEDIATELY
                ================================================= */

                hideRoomDiscountRow();


                /* =================================================
                   COUPON HIDDEN INITIALLY
                ================================================= */

                updateCouponRowVisibility();


                /* =================================================
                   TODAY DATE
                ================================================= */

                if (checkinEdit) {

                    const today =
                        new Date();


                    const year =
                        today.getFullYear();


                    const month =
                        String(
                            today.getMonth() + 1
                        ).padStart(
                            2,
                            '0'
                        );


                    const day =
                        String(
                            today.getDate()
                        ).padStart(
                            2,
                            '0'
                        );


                    const todayString =
                        year +
                        '-' +
                        month +
                        '-' +
                        day;


                    /*
                     * Check-in cannot be in past.
                     */

                    checkinEdit.min =
                        todayString;


                    /*
                     * Checkout minimum.
                     */

                    if (
                        checkinEdit.value
                    ) {

                        const selected =
                            new Date(
                                checkinEdit.value +
                                'T00:00:00'
                            );


                        selected.setDate(
                            selected.getDate() + 1
                        );


                        const checkoutYear =
                            selected.getFullYear();


                        const checkoutMonth =
                            String(
                                selected.getMonth() + 1
                            ).padStart(
                                2,
                                '0'
                            );


                        const checkoutDay =
                            String(
                                selected.getDate()
                            ).padStart(
                                2,
                                '0'
                            );


                        if (checkoutEdit) {

                            checkoutEdit.min =
                                checkoutYear +
                                '-' +
                                checkoutMonth +
                                '-' +
                                checkoutDay;

                        }

                    } else if (checkoutEdit) {

                        checkoutEdit.min =
                            todayString;

                    }

                }


                /* =================================================
                   CHECK-IN EVENT
                ================================================= */

                if (checkinEdit) {

                    checkinEdit.addEventListener(
                        'change',
                        function() {

                            if (
                                !this.value ||
                                !checkoutEdit
                            ) {

                                calculate();

                                return;

                            }


                            const selected =
                                new Date(
                                    this.value +
                                    'T00:00:00'
                                );


                            selected.setDate(
                                selected.getDate() + 1
                            );


                            const year =
                                selected.getFullYear();


                            const month =
                                String(
                                    selected.getMonth() + 1
                                ).padStart(
                                    2,
                                    '0'
                                );


                            const day =
                                String(
                                    selected.getDate()
                                ).padStart(
                                    2,
                                    '0'
                                );


                            checkoutEdit.min =
                                year +
                                '-' +
                                month +
                                '-' +
                                day;


                            /*
                             * Clear invalid checkout.
                             */

                            if (
                                checkoutEdit.value &&
                                checkoutEdit.value <
                                checkoutEdit.min
                            ) {

                                checkoutEdit.value =
                                    '';

                            }


                            updateStayDisplay();

                        }
                    );

                }


                /* =================================================
                   CHECK-OUT EVENT
                ================================================= */

                if (checkoutEdit) {

                    checkoutEdit.addEventListener(
                        'change',
                        function() {

                            updateStayDisplay();

                        }
                    );

                }


                /* =================================================
                   INITIAL DISPLAY
                ================================================= */

                updateStayDisplay();

                updateGuestSummary();

                updateRoomInformation();

                hideRoomDiscountRow();

                updateCouponRowVisibility();

                calculate();

            }

        );
    </script>
@endsection
