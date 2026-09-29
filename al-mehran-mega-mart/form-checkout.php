<?php
/**
 * AL-MEHRAN MEGA MART - 1-Page COD Checkout Template with GPS Auto-Location Pickup
 * File: woocommerce/checkout/form-checkout.php
 * Matches Master HTML Demo Visual Identity 1:1 with Batkhela Delivery Zones
 */

if (!defined('ABSPATH')) {
    exit;
}

do_action('woocommerce_before_checkout_form', $checkout);

if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
    echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'woocommerce')));
    return;
}
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    
    <!-- CHECKOUT HEADER -->
    <div class="text-center max-w-xl mx-auto mb-8 space-y-2">
        <span class="bg-brand-50 text-brand-800 border border-brand-200 font-extrabold text-[10px] uppercase tracking-widest px-3.5 py-1 rounded-full inline-block">
            FAST LOCAL CHECKOUT
        </span>
        <h1 class="text-2xl md:text-4xl font-extrabold text-slate-900">Complete Your Order</h1>
        <p class="text-xs md:text-sm text-slate-500">Fast local delivery in Batkhela with Cash on Delivery (COD).</p>
    </div>

    <form name="checkout" method="post" class="checkout woocommerce-checkout space-y-8" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT COLUMN: CUSTOMER & DELIVERY DETAILS -->
            <div class="lg:col-span-7 bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-card space-y-6">
                
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-brand-50 text-brand-800 rounded-2xl flex items-center justify-center text-lg font-bold">
                            <i class="fas fa-location-dot"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-base text-slate-900">Delivery Information</h3>
                            <p class="text-xs text-slate-500">Enter your delivery address in Batkhela</p>
                        </div>
                    </div>

                    <!-- AUTO GPS LOCATION PICKUP BUTTON -->
                    <button 
                        type="button" 
                        onclick="ammAutoDetectLocation()" 
                        id="amm-gps-btn"
                        class="bg-gold-500 hover:bg-gold-400 text-slate-950 px-3.5 py-2 rounded-xl text-xs font-black flex items-center gap-1.5 shadow-sm transition-all cursor-pointer"
                    >
                        <i class="fas fa-crosshairs"></i> Use My Current Location
                    </button>
                </div>

                <div id="amm-gps-status" class="hidden p-3 rounded-xl text-xs font-semibold"></div>

                <div class="space-y-4 text-xs">
                    
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Full Name <span class="text-rose-600">*</span></label>
                        <input 
                            type="text" 
                            name="billing_first_name" 
                            id="billing_first_name" 
                            required 
                            placeholder="e.g. Mohammad Khan" 
                            value="<?php echo esc_attr($checkout->get_value('billing_first_name')); ?>"
                            class="w-full p-3.5 bg-slate-50 border border-slate-300 rounded-2xl focus:bg-white focus:ring-2 focus:ring-brand-800 outline-none text-xs text-slate-800 transition-all"
                        />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Phone / WhatsApp Number <span class="text-rose-600">*</span></label>
                            <input 
                                type="tel" 
                                name="billing_phone" 
                                id="billing_phone" 
                                required 
                                placeholder="0344 XXXXXXX" 
                                value="<?php echo esc_attr($checkout->get_value('billing_phone')); ?>"
                                class="w-full p-3.5 bg-slate-50 border border-slate-300 rounded-2xl focus:bg-white focus:ring-2 focus:ring-brand-800 outline-none text-xs text-slate-800 transition-all"
                            />
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Batkhela Area / Locality <span class="text-rose-600">*</span></label>
                            <select 
                                name="billing_city" 
                                id="billing_city" 
                                required
                                class="w-full p-3.5 bg-slate-50 border border-slate-300 rounded-2xl focus:bg-white focus:ring-2 focus:ring-brand-800 outline-none text-xs text-slate-800 font-bold transition-all"
                            >
                                <option value="Main Bazar Batkhela">Main Bazar Batkhela</option>
                                <option value="Akbarabad">Akbarabad</option>
                                <option value="New Bus Stand Area">New Bus Stand Area</option>
                                <option value="Thana Road">Thana Road</option>
                                <option value="Zafar Park Area">Zafar Park Area</option>
                                <option value="Dargai Road">Dargai Road</option>
                                <option value="Batkhela Hospital Junction">Batkhela Hospital Junction</option>
                                <option value="Khar Town">Khar Town</option>
                                <option value="Ghani Dheri">Ghani Dheri</option>
                                <option value="Phatak Area">Phatak Area</option>
                                <option value="Other Batkhela Area">Other Batkhela Area</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Complete Street Address / House / Shop <span class="text-rose-600">*</span></label>
                        <textarea 
                            name="billing_address_1" 
                            id="billing_address_1" 
                            rows="2" 
                            required 
                            placeholder="Street name, landmark, near shop or exact house details in Batkhela"
                            class="w-full p-3.5 bg-slate-50 border border-slate-300 rounded-2xl focus:bg-white focus:ring-2 focus:ring-brand-800 outline-none text-xs text-slate-800 transition-all"
                        ><?php echo esc_textarea($checkout->get_value('billing_address_1')); ?></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Order Notes / Delivery Instructions (Optional)</label>
                        <input 
                            type="text" 
                            name="order_comments" 
                            id="order_comments" 
                            placeholder="e.g. Call upon reaching New Bus Stand" 
                            value="<?php echo esc_attr($checkout->get_value('order_comments')); ?>"
                            class="w-full p-3.5 bg-slate-50 border border-slate-300 rounded-2xl focus:bg-white focus:ring-2 focus:ring-brand-800 outline-none text-xs text-slate-800 transition-all"
                        />
                    </div>

                    <!-- Hidden fields for smooth WooCommerce compatibility -->
                    <input type="hidden" name="billing_country" value="PK" />
                    <input type="hidden" name="billing_state" value="KP" />
                    <input type="hidden" name="billing_email" id="billing_email" value="customer@almehranmart.com" />

                </div>

                <!-- CASH ON DELIVERY NOTIFICATION -->
                <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-2xl flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-xl flex items-center justify-center text-lg shrink-0">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <div class="text-xs font-extrabold text-emerald-900">Payment: Cash on Delivery (COD)</div>
                            <div class="text-[11px] text-emerald-700">Pay cash directly to rider upon delivery</div>
                        </div>
                    </div>
                    <span class="bg-emerald-600 text-white font-black text-[10px] px-2.5 py-1 rounded-lg uppercase tracking-wider">
                        Active
                    </span>
                </div>

            </div>

            <!-- RIGHT COLUMN: ORDER SUMMARY & PLACE ORDER -->
            <div class="lg:col-span-5 space-y-6">
                
                <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-card space-y-6">
                    
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                        <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-lg font-bold">
                            <i class="fas fa-shopping-basket"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-base text-slate-900">Order Summary</h3>
                            <p class="text-xs text-slate-500">Review your cart items & total</p>
                        </div>
                    </div>

                    <!-- ORDER REVIEW TABLE -->
                    <div id="order_review" class="woocommerce-checkout-review-order space-y-4">
                        <?php do_action('woocommerce_checkout_order_review'); ?>
                    </div>

                </div>

                <!-- GUARANTEE TRUST BADGE -->
                <div class="bg-slate-950 text-white p-5 rounded-3xl space-y-2 border border-slate-800 text-center">
                    <div class="text-gold-400 font-extrabold text-xs flex items-center justify-center gap-1.5">
                        <i class="fas fa-shield-check text-sm"></i> 100% Genuine Products Guaranteed
                    </div>
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        AL-MEHRAN MEGA MART guarantees fresh & authentic supermarket grocery, bakery items, and restaurant dining in Batkhela.
                    </p>
                </div>

            </div>

        </div>

    </form>

</div>

<!-- GEOLOCATION SCRIPT -->
<script>
function ammAutoDetectLocation() {
    const statusBox = document.getElementById('amm-gps-status');
    const gpsBtn = document.getElementById('amm-gps-btn');
    const addressInput = document.getElementById('billing_address_1');

    if (!navigator.geolocation) {
        statusBox.className = "p-3 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200";
        statusBox.innerHTML = "⚠️ Geolocation is not supported by your browser.";
        statusBox.classList.remove('hidden');
        return;
    }

    statusBox.className = "p-3 rounded-xl text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200";
    statusBox.innerHTML = "<i class='fas fa-spinner fa-spin mr-1'></i> Fetching your live GPS location...";
    statusBox.classList.remove('hidden');
    gpsBtn.disabled = true;

    navigator.geolocation.getCurrentPosition(
        function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            // Reverse Geocoding using OpenStreetMap Nominatim API
            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    let road = data.address.road || data.address.suburb || data.address.neighbourhood || '';
                    let city = data.address.town || data.address.city || 'Batkhela';
                    let fullAddr = data.display_name || `${lat}, ${lng}`;

                    addressInput.value = road ? `${road}, ${city} (GPS: ${lat.toFixed(5)}, ${lng.toFixed(5)})` : `Near Location (GPS: ${lat.toFixed(5)}, ${lng.toFixed(5)})`;
                    
                    statusBox.className = "p-3 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200";
                    statusBox.innerHTML = "✅ Location detected & address filled successfully!";
                    gpsBtn.disabled = false;
                })
                .catch(err => {
                    addressInput.value = `Batkhela Location (GPS Coordinates: ${lat.toFixed(5)}, ${lng.toFixed(5)})`;
                    statusBox.className = "p-3 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200";
                    statusBox.innerHTML = "✅ GPS coordinates attached to address field!";
                    gpsBtn.disabled = false;
                });
        },
        function(error) {
            statusBox.className = "p-3 rounded-xl text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200";
            statusBox.innerHTML = "⚠️ Please allow location permission in your browser.";
            gpsBtn.disabled = false;
        },
        { timeout: 10000, enableHighAccuracy: true }
    );
}
</script>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>