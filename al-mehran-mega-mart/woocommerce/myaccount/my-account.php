<?php
/**
 * AL-MEHRAN MEGA MART - My Account Main Wrapper
 * File: woocommerce/myaccount/my-account.php
 * Master Reference: Approved AL-MEHRAN Master HTML Demo UI/UX
 */

if (!defined('ABSPATH')) {
    exit;
}

$current_user = wp_get_current_user();
$user_display_name = !empty($current_user->first_name) ? $current_user->first_name : $current_user->display_name;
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
        <aside class="lg:col-span-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-card">
            <?php wc_get_template('myaccount/navigation.php'); ?>
        </aside>

        <!-- RIGHT COLUMN: DYNAMIC ENDPOINT CONTENT -->
        <main class="lg:col-span-8 bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-card">
            <?php
            /**
             * My Account content.
             * @since 2.6.0
             */
            do_action('woocommerce_account_content');
            ?>
        </main>

    </div>

</div>