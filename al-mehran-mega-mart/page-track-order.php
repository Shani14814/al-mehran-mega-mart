<?php
/**
 * Template Name: Track Order Page
 * Template Post Type: page
 * File: page-track-order.php
 * Master Reference: Master HTML Demo TrackOrderView + Real WooCommerce Order Sync
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Process Tracking Query
$order_id_input = isset($_REQUEST['order_id']) ? sanitize_text_field(wp_unslash($_REQUEST['order_id'])) : '';
$phone_input    = isset($_REQUEST['order_phone']) ? sanitize_text_field(wp_unslash($_REQUEST['order_phone'])) : '';

$order = null;
$error_message = '';

if (!empty($order_id_input)) {
    // Clean string (e.g. AMM-10293 -> 10293)
    $clean_id = intval(preg_replace('/[^0-9]/', '', $order_id_input));
    
    if ($clean_id > 0) {
        $temp_order = wc_get_order($clean_id);
        
        if ($temp_order) {
            // Optional verification by phone if entered
            if (!empty($phone_input)) {
                $billing_phone = preg_replace('/[^0-9]/', '', $temp_order->get_billing_phone());
                $search_phone  = preg_replace('/[^0-9]/', '', $phone_input);
                
                if (substr($billing_phone, -7) === substr($search_phone, -7)) {
                    $order = $temp_order;
                } else {
                    $error_message = 'Order number match ho gaya lekin phone number match nahi hua. Baraye meharbani sahi phone number darj karein.';
                }
            } else {
                $order = $temp_order;
            }
        } else {
            $error_message = 'Order #' . esc_html($order_id_input) . ' database me nahi mila. Baraye meharbani apna Order ID dobara check karein.';
        }
    } else {
        $error_message = 'Ghalt Order ID format. Example: AMM-10293 ya 10293.';
    }
}
?>

<div class="max-w-4xl mx-auto px-4 py-8 md:py-12 space-y-8">
    
    <!-- PAGE HEADER -->
    <div class="text-center space-y-2">
        <span class="bg-brand-50 text-brand-800 font-extrabold text-xs px-3.5 py-1 rounded-full uppercase tracking-wider border border-rose-200">
            <i class="fas fa-truck-fast mr-1"></i> Batkhela Mart Live Tracking
        </span>
        <h1 class="text-2xl md:text-4xl font-extrabold text-slate-900 font-heading">Track Your Grocery Order</h1>
        <p class="text-xs md:text-sm text-slate-500 max-w-lg mx-auto">
            Apna AL-MEHRAN Order ID (e.g. <strong>AMM-<?php echo esc_html($order_id_input ? $order_id_input : '10293'); ?></strong>) ya Order Number enter karein aur live delivery status check karein.
        </p>
    </div>

    <!-- TRACKING SEARCH FORM -->
    <form method="get" action="<?php echo esc_url(get_permalink()); ?>" class="bg-white p-4 md:p-6 rounded-3xl border border-slate-200 shadow-card space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Order Number / ID *</label>
                <input 
                    type="text" 
                    name="order_id"
                    required
                    value="<?php echo esc_attr($order_id_input); ?>"
                    placeholder="e.g. 10293 ya AMM-10293"
                    class="w-full px-4 py-3 border border-slate-300 rounded-2xl text-xs md:text-sm focus:ring-2 focus:ring-brand-800 outline-none"
                />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Billing Phone Number (Optional)</label>
                <input 
                    type="tel" 
                    name="order_phone"
                    value="<?php echo esc_attr($phone_input); ?>"
                    placeholder="0344 XXXXXXX"
                    class="w-full px-4 py-3 border border-slate-300 rounded-2xl text-xs md:text-sm focus:ring-2 focus:ring-brand-800 outline-none"
                />
            </div>
        </div>

        <button 
            type="submit"
            class="w-full bg-brand-800 hover:bg-brand-900 text-white font-extrabold py-3.5 rounded-2xl text-xs md:text-sm uppercase tracking-wider transition-all shadow-md cursor-pointer flex items-center justify-center gap-2"
        >
            <i class="fas fa-route"></i> Track Order Status
        </button>
    </form>

    <!-- ERROR ALERT -->
    <?php if (!empty($error_message)) : ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-2xl text-xs font-bold flex items-center gap-3">
            <i class="fas fa-circle-exclamation text-lg text-brand-800"></i>
            <span><?php echo esc_html($error_message); ?></span>
        </div>
    <?php endif; ?>

    <!-- REAL TRACKING RESULT CARD -->
    <?php if ($order) : 
        $status = $order->get_status();
        $date_created = $order->get_date_created() ? $order->get_date_created()->date_i18n('d M Y, h:i A') : 'Recently';
        $order_total = $order->get_total();
        $payment_method = $order->get_payment_method_title();
        $shipping_address = $order->get_formatted_shipping_address() ? $order->get_formatted_shipping_address() : $order->get_formatted_billing_address();

        // Step Progression Logic
        $steps = array(
            'received'   => array('label' => 'Order Received', 'desc' => 'Order successfully placed in store system', 'done' => true),
            'confirmed'  => array('label' => 'Confirmed by Mart', 'desc' => 'Verified by AL-MEHRAN Batkhela team', 'done' => in_array($status, array('processing', 'preparing', 'out-for-delivery', 'completed'))),
            'packing'    => array('label' => 'Packing & Quality Check', 'desc' => 'Fresh grocery items being packed safely', 'done' => in_array($status, array('preparing', 'out-for-delivery', 'completed'))),
            'dispatch'   => array('label' => 'Out for Local Delivery', 'desc' => 'Rider on the way in Batkhela area', 'done' => in_array($status, array('out-for-delivery', 'completed'))),
            'delivered'  => array('label' => 'Delivered to Doorstep', 'desc' => 'Cash received and items delivered', 'done' => ($status === 'completed')),
        );
    ?>
        <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-card space-y-8 animate-fade-in">
            
            <!-- ORDER HEADER INFO -->
            <div class="flex flex-wrap justify-between items-center gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-extrabold text-base md:text-lg text-slate-900 font-heading">
                        Order #AMM-<?php echo esc_html($order->get_id()); ?>
                    </h3>
                    <span class="text-xs text-slate-500">Placed on: <?php echo esc_html($date_created); ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="bg-amber-100 text-amber-900 font-extrabold text-xs px-3.5 py-1.5 rounded-full border border-amber-200 uppercase tracking-wider">
                        Status: <?php echo esc_html(wc_get_order_status_name($status)); ?>
                    </span>
                </div>
            </div>

            <!-- VISUAL STEP TIMELINE -->
            <div class="space-y-4">
                <h4 class="font-extrabold text-xs text-slate-400 uppercase tracking-wider">Live Delivery Progress</h4>
                
                <div class="relative pl-6 space-y-6 border-l-2 border-slate-200 ml-3">
                    <?php foreach ($steps as $key => $s) : ?>
                        <div class="relative">
                            <div class="absolute -left-[31px] top-0.5 w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-black <?php echo $s['done'] ? 'bg-emerald-600 text-white shadow-md' : 'bg-slate-200 text-slate-500'; ?>">
                                <?php if ($s['done']) : ?>
                                    <i class="fas fa-check"></i>
                                <?php else : ?>
                                    <i class="fas fa-circle text-[7px]"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h5 class="font-bold text-xs md:text-sm <?php echo $s['done'] ? 'text-slate-900' : 'text-slate-400'; ?>">
                                    <?php echo esc_html($s['label']); ?>
                                </h5>
                                <p class="text-[11px] <?php echo $s['done'] ? 'text-slate-500' : 'text-slate-400'; ?>">
                                    <?php echo esc_html($s['desc']); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ORDER ITEMS LIST -->
            <div class="border-t border-slate-100 pt-6 space-y-4">
                <h4 class="font-extrabold text-xs text-slate-400 uppercase tracking-wider">Items in this Order</h4>
                <div class="space-y-2">
                    <?php foreach ($order->get_items() as $item_id => $item) : 
                        $product = $item->get_product();
                        $item_total = $order->get_formatted_line_subtotal($item);
                    ?>
                        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-2xl border border-slate-200 text-xs">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-box text-brand-800"></i>
                                <div>
                                    <strong class="text-slate-800"><?php echo esc_html($item->get_name()); ?></strong>
                                    <span class="text-slate-500 block text-[11px]">Quantity: <?php echo esc_html($item->get_quantity()); ?></span>
                                </div>
                            </div>
                            <span class="font-extrabold text-brand-800"><?php echo wp_kses_post($item_total); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ORDER SUMMARY & ADDRESS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-200 text-xs">
                <div>
                    <h5 class="font-extrabold text-slate-700 mb-1 uppercase tracking-wider text-[11px]">Delivery Address:</h5>
                    <p class="text-slate-600 leading-relaxed"><?php echo wp_kses_post($shipping_address ? $shipping_address : 'Main Bazar / Batkhela Area'); ?></p>
                    <p class="text-slate-600 mt-1"><strong>Phone:</strong> <?php echo esc_html($order->get_billing_phone()); ?></p>
                </div>
                <div class="space-y-1">
                    <h5 class="font-extrabold text-slate-700 mb-1 uppercase tracking-wider text-[11px]">Payment Summary:</h5>
                    <div class="flex justify-between text-slate-600">
                        <span>Payment Method:</span>
                        <strong class="text-slate-800"><?php echo esc_html($payment_method ? $payment_method : 'Cash on Delivery'); ?></strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Delivery Fee:</span>
                        <strong><?php echo $order->get_shipping_total() == 0 ? '<span class="text-emerald-600">FREE</span>' : 'Rs. ' . number_format($order->get_shipping_total()); ?></strong>
                    </div>
                    <div class="flex justify-between font-black text-slate-900 text-sm pt-2 border-t">
                        <span>Total Payable:</span>
                        <span class="text-brand-800">Rs. <?php echo number_format($order_total); ?></span>
                    </div>
                </div>
            </div>

            <!-- HELP BUTTONS -->
            <div class="pt-2 flex flex-col sm:flex-row gap-3">
                <a 
                    href="https://wa.me/923443838170?text=<?php echo urlencode('Assalam-o-Alaikum AL-MEHRAN MART, I am inquiring about my Order #AMM-' . $order->get_id()); ?>"
                    target="_blank"
                    rel="noreferrer"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-2xl text-xs text-center flex items-center justify-center gap-2 no-underline shadow"
                >
                    <i class="fab fa-whatsapp text-base"></i> WhatsApp Mart Rider / Support
                </a>
                <a 
                    href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>"
                    class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-6 rounded-2xl text-xs text-center no-underline"
                >
                    Continue Shopping
                </a>
            </div>

        </div>
    <?php endif; ?>

</div>

<?php
get_footer();