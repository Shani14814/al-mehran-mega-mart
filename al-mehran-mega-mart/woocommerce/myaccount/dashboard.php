<?php
/**
 * AL-MEHRAN MEGA MART - My Account Dashboard View
 * File: woocommerce/myaccount/dashboard.php
 * Master Reference: Approved AL-MEHRAN Master HTML Demo UI/UX
 */

if (!defined('ABSPATH')) {
    exit;
}

$current_user = wp_get_current_user();
$customer_orders = wc_get_orders(array(
    'customer' => get_current_user_id(),
    'limit'    => -1,
));
$orders_count = count($customer_orders);
?>

<div class="space-y-6">
    
    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-xl font-extrabold text-slate-900 font-heading">Account Overview</h2>
        <p class="text-xs text-slate-500 mt-1">
            Yahan se aap apne recent orders, delivery addresses, aur profile settings manage kar sakte hain[cite: 1].
        </p>
    </div>

    <!-- 3 STATS QUICK CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>" class="bg-slate-50 hover:bg-rose-50/50 p-5 rounded-2xl border border-slate-200 transition-all block no-underline group">
            <div class="w-10 h-10 bg-brand-100 text-brand-800 rounded-xl flex items-center justify-center text-lg mb-3 group-hover:scale-105 transition-transform">
                <i class="fas fa-box-open"></i>
            </div>
            <div class="text-2xl font-black text-slate-900 font-heading"><?php echo esc_html($orders_count); ?></div>
            <div class="text-xs font-bold text-slate-500 mt-0.5">Total Orders</div>
        </a>

        <a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-address')); ?>" class="bg-slate-50 hover:bg-amber-50/50 p-5 rounded-2xl border border-slate-200 transition-all block no-underline group">
            <div class="w-10 h-10 bg-amber-100 text-amber-800 rounded-xl flex items-center justify-center text-lg mb-3 group-hover:scale-105 transition-transform">
                <i class="fas fa-location-dot"></i>
            </div>
            <div class="text-base font-extrabold text-slate-900 font-heading">Batkhela Area</div>
            <div class="text-xs font-bold text-slate-500 mt-0.5">Delivery Addresses[cite: 1]</div>
        </a>

        <a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-account')); ?>" class="bg-slate-50 hover:bg-emerald-50/50 p-5 rounded-2xl border border-slate-200 transition-all block no-underline group">
            <div class="w-10 h-10 bg-emerald-100 text-emerald-800 rounded-xl flex items-center justify-center text-lg mb-3 group-hover:scale-105 transition-transform">
                <i class="fas fa-shield-halved"></i>
            </div>
            <div class="text-base font-extrabold text-slate-900 font-heading">Active & Verified</div>
            <div class="text-xs font-bold text-slate-500 mt-0.5">Security Settings</div>
        </a>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-3">
        <h4 class="font-extrabold text-xs text-slate-800 uppercase tracking-wider">Quick Support & Help</h4>
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo esc_url(home_url('/track-order')); ?>" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl flex items-center gap-1.5 no-underline shadow-sm">
                <i class="fas fa-route text-gold-400"></i> Track Order Live[cite: 1]
            </a>
            <a href="https://wa.me/923443838170" target="_blank" rel="noreferrer" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl flex items-center gap-1.5 no-underline shadow-sm">
                <i class="fab fa-whatsapp"></i> WhatsApp Support[cite: 1]
            </a>
        </div>
    </div>

</div>