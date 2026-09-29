<?php
/**
 * Template Name: My Account Page
 * Template Post Type: page
 * File: page-my-account.php
 * Master Reference: Approved AL-MEHRAN Master HTML Demo UI/UX
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$current_user = wp_get_current_user();
$is_logged_in = is_user_logged_in();
$user_display_name = $is_logged_in ? (!empty($current_user->first_name) ? $current_user->first_name : $current_user->display_name) : 'Guest Customer';
$customer_orders = $is_logged_in ? wc_get_orders(array('customer' => get_current_user_id(), 'limit' => -1)) : array();
$orders_count = count($customer_orders);
?>

<div class="max-w-7xl mx-auto px-4 py-8 md:py-12 space-y-8">
    
    <!-- 1. BREADCRUMB -->
    <nav class="text-xs text-slate-500 flex items-center gap-2" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-brand-800 flex items-center gap-1 text-inherit no-underline">
            <i class="fas fa-home text-slate-400"></i> Home
        </a>
        <i class="fas fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="font-bold text-brand-800">My Account</span>
    </nav>

    <?php if ($is_logged_in) : ?>
        <!-- 2. USER PROFILE HERO BANNER -->
        <div class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 text-white rounded-3xl p-6 md:p-8 shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4 text-center md:text-left flex-col md:flex-row">
                <div class="w-16 h-16 rounded-2xl bg-brand-800 border-2 border-gold-400/50 flex items-center justify-center text-2xl font-black text-gold-400 shadow-md">
                    <?php echo esc_html(strtoupper(substr($user_display_name, 0, 1))); ?>
                </div>
                <div>
                    <span class="text-gold-400 text-xs font-bold uppercase tracking-wider">Welcome back</span>
                    <h1 class="text-xl md:text-3xl font-extrabold text-white font-heading">
                        <?php echo esc_html($user_display_name); ?>
                    </h1>
                    <p class="text-xs text-slate-300"><?php echo esc_html($current_user->user_email); ?></p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a 
                    href="<?php echo esc_url(wc_logout_url()); ?>" 
                    class="bg-white/10 hover:bg-rose-900/40 text-rose-200 hover:text-white border border-rose-400/30 px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 no-underline"
                >
                    <i class="fas fa-arrow-right-from-bracket"></i> Log Out
                </a>
            </div>
        </div>

        <!-- 3. ACCOUNT NAVIGATION & CONTENT LAYOUT (2 COLUMNS) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT COLUMN: SIDEBAR NAVIGATION -->
            <aside class="lg:col-span-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-card space-y-1.5">
                <?php
                $endpoints = array(
                    'dashboard'       => array('label' => 'Dashboard', 'icon' => 'fa-gauge-high', 'url' => wc_get_page_permalink('myaccount')),
                    'orders'          => array('label' => 'Orders', 'icon' => 'fa-box-open', 'url' => wc_get_endpoint_url('orders', '', wc_get_page_permalink('myaccount'))),
                    'edit-address'    => array('label' => 'Addresses', 'icon' => 'fa-location-dot', 'url' => wc_get_endpoint_url('edit-address', '', wc_get_page_permalink('myaccount'))),
                    'edit-account'    => array('label' => 'Account details', 'icon' => 'fa-user-pen', 'url' => wc_get_endpoint_url('edit-account', '', wc_get_page_permalink('myaccount'))),
                    'customer-logout' => array('label' => 'Log out', 'icon' => 'fa-arrow-right-from-bracket', 'url' => wc_logout_url()),
                );

                foreach ($endpoints as $ep => $item) :
                    $is_active = (is_wc_endpoint_url($ep)) || ($ep === 'dashboard' && !is_wc_endpoint_url());
                ?>
                    <a 
                        href="<?php echo esc_url($item['url']); ?>"
                        class="flex items-center justify-between px-4 py-3 rounded-2xl text-xs font-bold transition-all no-underline <?php echo $is_active ? 'bg-brand-800 text-white shadow-md' : 'text-slate-700 hover:bg-slate-50'; ?>"
                    >
                        <span class="flex items-center gap-3">
                            <i class="fas <?php echo esc_attr($item['icon']); ?> <?php echo $is_active ? 'text-gold-400' : 'text-slate-400'; ?> text-sm w-4 text-center"></i>
                            <span><?php echo esc_html($item['label']); ?></span>
                        </span>
                        <i class="fas fa-chevron-right text-[10px] <?php echo $is_active ? 'text-gold-400' : 'text-slate-300'; ?>"></i>
                    </a>
                <?php endforeach; ?>
            </aside>

            <!-- RIGHT COLUMN: DYNAMIC CONTENT -->
            <main class="lg:col-span-8 bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-card space-y-6">
                <?php if (!is_wc_endpoint_url()) : ?>
                    <!-- DASHBOARD DEFAULT OVERVIEW -->
                    <div class="space-y-6">
                        <div class="border-b border-slate-100 pb-4">
                            <h2 class="text-xl font-extrabold text-slate-900 font-heading">Account Overview</h2>
                            <p class="text-xs text-slate-500 mt-1">
                                Yahan se aap apne recent orders, delivery addresses, aur profile settings manage kar sakte hain[cite: 1].
                            </p>
                        </div>

                        <!-- 3 STATS QUICK CARDS -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <a href="<?php echo esc_url(wc_get_endpoint_url('orders', '', wc_get_page_permalink('myaccount'))); ?>" class="bg-slate-50 hover:bg-rose-50/50 p-5 rounded-2xl border border-slate-200 transition-all block no-underline group">
                                <div class="w-10 h-10 bg-brand-100 text-brand-800 rounded-xl flex items-center justify-center text-lg mb-3 group-hover:scale-105 transition-transform">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <div class="text-2xl font-black text-slate-900 font-heading"><?php echo esc_html($orders_count); ?></div>
                                <div class="text-xs font-bold text-slate-500 mt-0.5">Total Orders</div>
                            </a>

                            <a href="<?php echo esc_url(wc_get_endpoint_url('edit-address', '', wc_get_page_permalink('myaccount'))); ?>" class="bg-slate-50 hover:bg-amber-50/50 p-5 rounded-2xl border border-slate-200 transition-all block no-underline group">
                                <div class="w-10 h-10 bg-amber-100 text-amber-800 rounded-xl flex items-center justify-center text-lg mb-3 group-hover:scale-105 transition-transform">
                                    <i class="fas fa-location-dot"></i>
                                </div>
                                <div class="text-base font-extrabold text-slate-900 font-heading">Batkhela Area</div>
                                <div class="text-xs font-bold text-slate-500 mt-0.5">Delivery Addresses[cite: 1]</div>
                            </a>

                            <a href="<?php echo esc_url(wc_get_endpoint_url('edit-account', '', wc_get_page_permalink('myaccount'))); ?>" class="bg-slate-50 hover:bg-emerald-50/50 p-5 rounded-2xl border border-slate-200 transition-all block no-underline group">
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
                <?php else : ?>
                    <!-- ENDPOINTS (ORDERS / ADDRESSES / DETAILS) -->
                    <div class="woocommerce-content-area text-xs text-slate-700 leading-relaxed">
                        <?php
                        while (have_posts()) : the_post();
                            the_content();
                        endwhile;
                        ?>
                    </div>
                <?php endif; ?>
            </main>

        </div>
    <?php else : ?>
        <!-- LOGIN / REGISTER FORM WRAPPER (IF LOGGED OUT) -->
        <div class="bg-white p-6 md:p-10 rounded-3xl border border-slate-200 shadow-card max-w-xl mx-auto space-y-6">
            <div class="text-center space-y-1">
                <div class="w-12 h-12 bg-brand-100 text-brand-800 rounded-2xl flex items-center justify-center text-xl mx-auto mb-2">
                    <i class="fas fa-user-lock"></i>
                </div>
                <h2 class="text-xl font-extrabold text-slate-900 font-heading">Login to AL-MEHRAN Account</h2>
                <p class="text-xs text-slate-500">Apne orders dekhne aur fast checkout ke liye login karein[cite: 1].</p>
            </div>
            
            <div class="woocommerce-login-form-area text-xs">
                <?php
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
                ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php
get_footer();