<?php
/**
 * AL-MEHRAN MEGA MART - My Account Navigation Menu
 * File: woocommerce/myaccount/navigation.php
 * Master Reference: Approved AL-MEHRAN Master HTML Demo UI/UX
 */

if (!defined('ABSPATH')) {
    exit;
}

$icons = array(
    'dashboard'       => 'fa-gauge-high',
    'orders'          => 'fa-box-open',
    'downloads'       => 'fa-download',
    'edit-address'    => 'fa-location-dot',
    'edit-account'    => 'fa-user-pen',
    'customer-logout' => 'fa-arrow-right-from-bracket',
);

do_action('woocommerce_before_account_navigation');
?>

<nav class="woocommerce-MyAccount-navigation space-y-1.5" aria-label="Account pages">
    <?php foreach (wc_get_account_menu_items() as $endpoint => $label) : 
        $icon = isset($icons[$endpoint]) ? $icons[$endpoint] : 'fa-chevron-right';
        $is_active = wc_is_endpoint_url($endpoint) || ($endpoint === 'dashboard' && is_account_page() && !is_wc_endpoint_url());
    ?>
        <a 
            href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>"
            class="flex items-center justify-between px-4 py-3 rounded-2xl text-xs font-bold transition-all no-underline <?php echo $is_active ? 'bg-brand-800 text-white shadow-md' : 'text-slate-700 hover:bg-slate-50'; ?>"
        >
            <span class="flex items-center gap-3">
                <i class="fas <?php echo esc_attr($icon); ?> <?php echo $is_active ? 'text-gold-400' : 'text-slate-400'; ?> text-sm w-4 text-center"></i>
                <span><?php echo esc_html($label); ?></span>
            </span>
            <i class="fas fa-chevron-right text-[10px] <?php echo $is_active ? 'text-gold-400' : 'text-slate-300'; ?>"></i>
        </a>
    <?php endforeach; ?>
</nav>

<?php do_action('woocommerce_after_account_navigation'); ?>