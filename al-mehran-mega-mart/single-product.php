<?php
/**
 * AL-MEHRAN MEGA MART - Single Product Template
 * File: woocommerce/single-product.php
 * Master Reference: Approved Design + Malakand Division Social Proof Badge + Comparison Matrix
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Safe parser for "Name Price" or "Name | Price"
if (!function_exists('almehran_parse_restaurant_item_line')) {
    function almehran_parse_restaurant_item_line($line) {
        $line = trim($line);
        if (empty($line)) return null;

        if (strpos($line, '|') !== false) {
            $parts = explode('|', $line, 2);
            $name  = trim($parts[0]);
            $price = isset($parts[1]) ? (float) preg_replace('/[^0-9.]/', '', $parts[1]) : 0;
            return array('name' => $name, 'price' => $price);
        }

        if (preg_match('/^(.*?)\s*[-:]?\s*(\d+(?:\.\d+)?)\s*$/', $line, $matches)) {
            return array('name' => trim($matches[1]), 'price' => (float) $matches[2]);
        }

        return array('name' => $line, 'price' => 0);
    }
}
?>

<style>
/* Variable Product Form Support */
.amm-variable-form-container form.variations_form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.amm-variable-form-container table.variations {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 0.5rem;
}
.amm-variable-form-container table.variations td.label {
    width: 80px;
    padding-right: 10px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    color: #1e293b;
    vertical-align: middle;
}
.amm-variable-form-container table.variations td.value {
    vertical-align: middle;
}
.amm-variable-form-container table.variations td.value select {
    width: 100%;
    padding: 10px 14px;
    background-color: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    color: #0f172a;
    outline: none;
}
.amm-variable-form-container table.variations td.value select:focus {
    border-color: #881337;
    background-color: #ffffff;
}
.amm-variable-form-container a.reset_variations {
    display: inline-block;
    margin-top: 4px;
    font-size: 11px;
    color: #881337;
    font-weight: 700;
    text-decoration: underline;
}
.amm-variable-form-container .single_variation_wrap {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    padding-top: 0.5rem;
}
.amm-variable-form-container .woocommerce-variation-price {
    font-size: 1.25rem;
    font-weight: 800;
    color: #881337;
}
.amm-variable-form-container .woocommerce-variation-add-to-cart {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.amm-variable-form-container .woocommerce-variation-add-to-cart .quantity input.qty {
    width: 5rem;
    padding: 0.625rem;
    text-align: center;
    border: 1px solid #cbd5e1;
    border-radius: 0.75rem;
    font-size: 0.75rem;
    font-weight: 700;
    outline: none;
}
.amm-variable-form-container .woocommerce-variation-add-to-cart button.single_add_to_cart_button {
    flex: 1;
    background-color: #881337 !important;
    color: #ffffff !important;
    font-weight: 800;
    padding: 0.875rem 1.5rem;
    border-radius: 1rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border: 0;
    cursor: pointer;
    transition: all 0.2s ease;
}
.amm-variable-form-container .woocommerce-variation-add-to-cart button.single_add_to_cart_button:hover {
    background-color: #4c0519 !important;
}
</style>

<div class="max-w-7xl mx-auto px-4 py-6 md:py-8 space-y-12">

    <?php
    while (have_posts()) : the_post();
        global $product;

        if (!is_a($product, 'WC_Product')) {
            $product = wc_get_product(get_the_ID());
        }

        $current_product_id = $product->get_id();
        $regular_price = (float) $product->get_regular_price();
        $sale_price    = (float) $product->get_sale_price();
        $active_price  = (float) $product->get_price();

        // Calculate discount percentage & savings
        $discount_pct = 0;
        $saved_amount = 0;
        if ($regular_price > 0 && $sale_price > 0 && $regular_price > $sale_price) {
            $discount_pct = round((($regular_price - $sale_price) / $regular_price) * 100);
            $saved_amount = $regular_price - $sale_price;
        }

        $image_url = wp_get_attachment_image_url($product->get_image_id(), 'full');
        if (!$image_url) {
            $image_url = 'https://placehold.co/600x600/881337/ffffff?text=AL-MEHRAN+MART';
        }

        $sku = $product->get_sku() ? $product->get_sku() : 'AMM-' . $current_product_id;
        $stock_status = $product->is_in_stock() ? 'In Stock (Ready to ship)' : 'Out of Stock';
        $product_title = get_the_title();
        $product_link  = get_permalink();

        // Pre-formatted WhatsApp Message Payload
        $wa_message = "Assalam-o-Alaikum AL-MEHRAN MEGA MART,\nI want to order this product:\n\n*Product:* {$product_title}\n*SKU:* {$sku}\n*Price:* Rs. " . number_format($active_price) . "\n*Link:* {$product_link}\n\nPlease confirm availability and delivery in Batkhela.";
        $wa_url = "https://wa.me/923443838170?text=" . urlencode($wa_message);
    ?>

    <!-- 1. BREADCRUMB NAVIGATION -->
    <nav class="bg-white px-4 py-3 rounded-2xl border border-slate-200 shadow-soft text-xs text-slate-500 flex items-center flex-wrap gap-2" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-brand-800 flex items-center gap-1 text-inherit no-underline">
            <i class="fas fa-home text-slate-400"></i> Home
        </a>
        <i class="fas fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="text-slate-600">
            <?php echo wc_get_product_category_list($current_product_id, ', '); ?>
        </span>
        <i class="fas fa-chevron-right text-[9px] text-slate-300"></i>
        <span class="font-bold text-brand-800 truncate max-w-xs md:max-w-md">
            <?php the_title(); ?>
        </span>
    </nav>

    <!-- 2. MAIN PRODUCT DETAIL CONTAINER (2 COLUMNS) -->
    <div class="bg-white rounded-3xl p-6 md:p-10 border border-slate-200/90 shadow-card grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-12">
        
        <!-- LEFT COLUMN: PRODUCT IMAGE + TRUST STRIP -->
        <div class="lg:col-span-5 flex flex-col justify-between space-y-4">
            <div class="bg-slate-50 border border-slate-200/80 rounded-3xl p-6 relative aspect-square flex items-center justify-center overflow-hidden group">
                
                <?php if ($discount_pct > 0) : ?>
                    <span class="absolute top-4 left-4 z-10 bg-brand-800 text-white font-black text-xs px-3 py-1 rounded-full shadow-md">
                        <?php echo esc_html($discount_pct); ?>% OFF
                    </span>
                <?php endif; ?>

                <img 
                    src="<?php echo esc_url($image_url); ?>" 
                    alt="<?php the_title_attribute(); ?>" 
                    class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300"
                    id="amm-main-product-img"
                    data-original-src="<?php echo esc_url($image_url); ?>"
                    data-original-alt="<?php the_title_attribute(); ?>"
                />
            </div>

            <?php
            $attachment_ids = $product->get_gallery_image_ids();
            if (!empty($attachment_ids)) :
            ?>
                <div class="flex items-center gap-2 overflow-x-auto pb-1" id="amm-gallery-thumbs">
                    <button type="button" class="w-14 h-14 rounded-xl border-2 border-brand-800 p-1 bg-white overflow-hidden shrink-0 cursor-pointer transition-all amm-thumb-btn active" data-img-src="<?php echo esc_url($image_url); ?>">
                        <img src="<?php echo esc_url($image_url); ?>" class="w-full h-full object-contain" alt="Main thumb" />
                    </button>
                    <?php foreach ($attachment_ids as $attachment_id) : 
                        $thumb_full = wp_get_attachment_image_url($attachment_id, 'full');
                        $thumb_sm   = wp_get_attachment_image_url($attachment_id, 'thumbnail');
                        if (!$thumb_full) continue;
                    ?>
                        <button type="button" class="w-14 h-14 rounded-xl border border-slate-200 hover:border-brand-800 p-1 bg-white overflow-hidden shrink-0 cursor-pointer transition-all amm-thumb-btn" data-img-src="<?php echo esc_url($thumb_full); ?>">
                            <img src="<?php echo esc_url($thumb_sm ? $thumb_sm : $thumb_full); ?>" class="w-full h-full object-contain" alt="Gallery thumb" loading="lazy" />
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="bg-rose-50 border border-rose-100 rounded-2xl py-3 px-4 flex items-center justify-center gap-2 text-brand-900 text-xs font-bold text-center">
                <i class="fas fa-shield-alt text-brand-800 text-sm"></i>
                <span>100% Original Sourced From Authorized FMCG Distributors</span>
            </div>
        </div>

        <!-- RIGHT COLUMN: PRODUCT META & ORDER ACTIONS -->
        <div class="lg:col-span-7 flex flex-col justify-between space-y-5">
            
            <div class="space-y-3">
                <!-- BADGES -->
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="bg-brand-800 text-white text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
                        AL-MEHRAN VERIFIED
                    </span>
                    <span class="text-slate-500 font-bold text-xs">
                        SKU: <strong class="text-slate-800" id="amm-product-sku" data-original-sku="<?php echo esc_html($sku); ?>"><?php echo esc_html($sku); ?></strong>
                    </span>
                </div>

                <!-- TITLE -->
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight font-heading">
                    <?php the_title(); ?>
                </h1>

                <!-- RATINGS & STOCK -->
                <div class="flex items-center gap-3 text-xs flex-wrap">
                    <div class="flex items-center gap-1 bg-amber-50 text-amber-800 px-2.5 py-1 rounded-lg border border-amber-200 font-bold">
                        <i class="fas fa-star text-amber-500"></i>
                        <span>4.9</span>
                        <span class="text-slate-500 font-normal">(124 verified ratings)</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-emerald-700 font-extrabold">
                        <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-pulse"></span>
                        <span><?php echo esc_html($stock_status); ?></span>
                    </div>
                </div>
            </div>

            <!-- PRICE LINE -->
            <div class="flex items-baseline gap-3 flex-wrap">
                <span id="amm-dynamic-price-display" class="text-3xl md:text-4xl font-extrabold text-brand-800 font-heading" data-base-price="<?php echo esc_attr($active_price > 0 ? $active_price : $regular_price); ?>">
                    Rs. <?php echo number_format($active_price > 0 ? $active_price : $regular_price); ?>
                </span>

                <?php if ($regular_price > 0 && $regular_price > $active_price) : ?>
                    <span class="text-base text-slate-400 line-through">
                        Rs. <?php echo number_format($regular_price); ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- YELLOW DISCOUNT BANNER BOX -->
            <div class="bg-amber-50/90 border border-amber-200 rounded-3xl p-5 space-y-2.5">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-slate-800 font-extrabold text-xs uppercase tracking-widest">SAVE</span>
                    <span class="text-3xl md:text-4xl font-black text-amber-600 tracking-tight font-heading">
                        <?php echo ($discount_pct > 0) ? esc_html($discount_pct) : '25'; ?>%
                    </span>
                    <span class="text-lg md:text-xl font-black text-slate-900 tracking-wider uppercase font-heading">DISCOUNT</span>
                </div>
                <div class="inline-flex items-center gap-1.5 bg-amber-200/60 text-slate-900 px-3 py-1 rounded-xl text-xs font-bold">
                    <i class="fas fa-check text-amber-800 text-xs"></i>
                    <span>Special price available now (Save Rs. <?php echo number_format($saved_amount > 0 ? $saved_amount : 501); ?>)</span>
                </div>
            </div>

            <!-- REGIONAL SOCIAL PROOF PILL (MALAKAND DIVISION & KPK) -->
            <div class="inline-flex items-center gap-2.5 bg-slate-50 border border-slate-200 shadow-sm px-4 py-2.5 rounded-2xl w-fit">
                <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 text-xs shrink-0">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="text-[11px] font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-1.5 flex-wrap">
                    <span class="text-amber-500 text-xs">★★★★★</span>
                    <span>LOVED BY 10,000+ HAPPY CUSTOMERS ACROSS MALAKAND DIVISION & KPK</span>
                    <i class="fas fa-check-circle text-emerald-600 text-xs"></i>
                </div>
            </div>

            <!-- DELIVERY NOTICE BOX (YELLOW STRIP) -->
            <div class="bg-amber-50/80 border border-amber-200 rounded-2xl p-3.5 flex items-center gap-3 text-xs">
                <div class="w-9 h-9 bg-amber-500 text-slate-950 rounded-xl flex items-center justify-center shrink-0 text-base font-bold shadow-sm">
                    <i class="fas fa-truck-fast"></i>
                </div>
                <div>
                    <strong class="text-slate-900 block font-heading text-[13px]">Express Local & Regional Delivery</strong>
                    <span class="text-slate-600 text-[11px]">
                        Daily swift dispatch across <strong class="text-brand-800">Batkhela & Surrounding Areas across Malakand Region</strong>.
                    </span>
                </div>
            </div>

            <!-- FORM ACTIONS (ADD TO CART & WHATSAPP) -->
            <div class="space-y-3 pt-2">
                <?php if ($product->is_type('variable')) : ?>
                    <div class="amm-variable-form-container bg-slate-50 border border-slate-200 rounded-2xl p-4">
                        <?php woocommerce_template_single_add_to_cart(); ?>
                    </div>
                <?php else : ?>
                    <form class="cart space-y-3" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>" method="post" enctype='multipart/form-data'>

                        <?php
                        // RESTAURANT OPTIONS: PORTIONS & ADD-ONS INJECTION
                        $portions_raw = get_post_meta($current_product_id, '_restaurant_portions', true);
                        $addons_raw   = get_post_meta($current_product_id, '_restaurant_addons', true);

                        if (!empty($portions_raw) || !empty($addons_raw)) :
                        ?>
                            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-3.5">
                                <?php if (!empty($portions_raw)) : 
                                    $portions = explode("\n", str_replace("\r", "", trim($portions_raw)));
                                ?>
                                    <div>
                                        <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2 font-heading">
                                            Select Size / Portion:
                                        </label>
                                        <div class="flex flex-wrap gap-2">
                                            <?php 
                                            $first = true;
                                            foreach ($portions as $p) : 
                                                $item = almehran_parse_restaurant_item_line($p);
                                                if (!$item) continue;
                                                $p_name  = $item['name'];
                                                $p_price = $item['price'];
                                                $p_val   = esc_attr($p_name . '|' . $p_price);
                                                $p_chk   = $first ? 'checked="checked"' : '';
                                                $first   = false;
                                            ?>
                                                <label class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-2 bg-white border border-slate-300 rounded-xl cursor-pointer hover:border-brand-800 transition-colors">
                                                    <input type="radio" name="almehran_selected_portion" value="<?php echo $p_val; ?>" <?php echo $p_chk; ?> class="text-brand-800 focus:ring-brand-800">
                                                    <span class="text-slate-800"><?php echo esc_html($p_name); ?></span>
                                                    <?php if ($p_price > 0) : ?>
                                                        <span class="text-brand-800 font-extrabold">(Rs. <?php echo esc_html(number_format((float)$p_price)); ?>)</span>
                                                    <?php endif; ?>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($addons_raw)) : 
                                    $addons = explode("\n", str_replace("\r", "", trim($addons_raw)));
                                ?>
                                    <div class="pt-2 border-t border-slate-200">
                                        <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2 font-heading">
                                            Add-ons & Extras:
                                        </label>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                            <?php 
                                            foreach ($addons as $addon) : 
                                                $item = almehran_parse_restaurant_item_line($addon);
                                                if (!$item) continue;
                                                $a_name  = $item['name'];
                                                $a_price = $item['price'];
                                                $a_val   = esc_attr($a_name . '|' . $a_price);
                                            ?>
                                                <label class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-2 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-brand-800 transition-colors">
                                                    <input type="checkbox" name="almehran_selected_addons[]" value="<?php echo $a_val; ?>" class="rounded text-brand-800 focus:ring-brand-800">
                                                    <span class="text-slate-700"><?php echo esc_html($a_name); ?></span>
                                                    <?php if ($a_price > 0) : ?>
                                                        <span class="text-brand-800 font-extrabold ml-auto">+Rs. <?php echo esc_html(number_format((float)$a_price)); ?></span>
                                                    <?php endif; ?>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="flex items-center gap-3">
                            <div class="w-24">
                                <?php
                                woocommerce_quantity_input(
                                    array(
                                        'min_value'   => apply_filters('woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product),
                                        'max_value'   => apply_filters('woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product),
                                        'input_value' => isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : $product->get_min_purchase_quantity(),
                                        'classes'     => array('w-full', 'p-2.5', 'text-center', 'border', 'border-slate-300', 'rounded-xl', 'text-xs', 'font-bold', 'outline-none')
                                    )
                                );
                                ?>
                            </div>

                            <button 
                                type="submit" 
                                name="add-to-cart" 
                                value="<?php echo esc_attr($current_product_id); ?>" 
                                class="flex-1 bg-brand-800 hover:bg-brand-900 text-white font-extrabold py-3.5 px-6 rounded-2xl shadow-md transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer"
                            >
                                <i class="fas fa-cart-plus"></i> Add to cart
                            </button>
                        </div>
                    </form>
                <?php endif; ?>

                <a 
                    id="amm-whatsapp-order-btn"
                    href="<?php echo esc_url($wa_url); ?>" 
                    target="_blank" 
                    rel="noreferrer" 
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-3.5 px-6 rounded-2xl shadow-md transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 no-underline"
                >
                    <i class="fab fa-whatsapp text-lg"></i> BUY DIRECTLY VIA WHATSAPP
                </a>
            </div>

            <!-- GUARANTEED SAFE CHECKOUT / PAYMENT OPTIONS -->
            <div class="amm-payment-badges-card bg-slate-50/90 rounded-2xl p-3 border border-slate-200/90 shadow-2xs space-y-2">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-700 border-b border-slate-200/70 pb-1.5">
                    <span class="flex items-center gap-1.5 font-heading">
                        <i class="fas fa-shield-alt text-emerald-600 text-xs"></i> 100% Safe & Secure Checkout
                    </span>
                    <span class="text-[10px] text-emerald-700 bg-emerald-100/80 px-2 py-0.5 rounded-md font-semibold">
                        <i class="fas fa-check-double mr-0.5"></i> Verified
                    </span>
                </div>
                <div class="grid grid-cols-6 gap-1.5 sm:gap-2 items-center">
                    <div class="amm-payment-badge amm-water-hover bg-white border border-slate-200 rounded-xl p-1.5 flex items-center justify-center shadow-2xs h-8 sm:h-9" title="Easypaisa">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/easypaisa.png'); ?>" alt="Easypaisa" class="max-h-full max-w-full object-contain" />
                    </div>
                    <div class="amm-payment-badge amm-water-hover bg-white border border-slate-200 rounded-xl p-1.5 flex items-center justify-center shadow-2xs h-8 sm:h-9" title="JazzCash">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/jazzcash.png'); ?>" alt="JazzCash" class="max-h-full max-w-full object-contain" />
                    </div>
                    <div class="amm-payment-badge amm-water-hover bg-white border border-slate-200 rounded-xl p-1.5 flex items-center justify-center shadow-2xs h-8 sm:h-9" title="UPaisa">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/upaisa.png'); ?>" alt="UPaisa" class="max-h-full max-w-full object-contain" />
                    </div>
                    <div class="amm-payment-badge amm-water-hover bg-white border border-slate-200 rounded-xl p-1.5 flex items-center justify-center shadow-2xs h-8 sm:h-9" title="PayPak">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/paypak.png'); ?>" alt="PayPak" class="max-h-full max-w-full object-contain" />
                    </div>
                    <div class="amm-payment-badge amm-water-hover bg-white border border-slate-200 rounded-xl p-1.5 flex items-center justify-center shadow-2xs h-8 sm:h-9" title="Visa">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/visa.png'); ?>" alt="Visa" class="max-h-full max-w-full object-contain" />
                    </div>
                    <div class="amm-payment-badge amm-water-hover bg-white border border-slate-200 rounded-xl p-1.5 flex items-center justify-center shadow-2xs h-8 sm:h-9" title="Bank Transfer / Account">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payments/bank-transfer.png'); ?>" alt="Bank Transfer" class="max-h-full max-w-full object-contain" />
                    </div>
                </div>
            </div>

            <!-- 4 TRUST BADGES -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2 text-center text-xs">
                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                    <i class="fas fa-hand-holding-dollar text-emerald-600 text-base mb-1 block"></i>
                    <strong class="text-slate-800 text-[11px] block font-heading">Cash on Delivery</strong>
                    <span class="text-[10px] text-slate-400">Pay at doorstep</span>
                </div>
                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                    <i class="fas fa-shield-check text-brand-800 text-base mb-1 block"></i>
                    <strong class="text-slate-800 text-[11px] block font-heading">100% Genuine</strong>
                    <span class="text-[10px] text-slate-400">Original FMCG</span>
                </div>
                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                    <i class="fas fa-rotate-left text-blue-600 text-base mb-1 block"></i>
                    <strong class="text-slate-800 text-[11px] block font-heading">3-Day Return</strong>
                    <span class="text-[10px] text-slate-400">Easy replacement</span>
                </div>
                <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                    <i class="fas fa-truck text-amber-600 text-base mb-1 block"></i>
                    <strong class="text-slate-800 text-[11px] block font-heading">Free Over 2,000</strong>
                    <span class="text-[10px] text-slate-400">Local delivery</span>
                </div>
            </div>

        </div>

    </div>

    <!-- 3. PRODUCT DESCRIPTION, SPECIFICATIONS & DELIVERY POLICY TABS -->
    <div class="bg-white rounded-3xl p-6 md:p-8 border border-slate-200/90 shadow-card space-y-6">
        
        <!-- TABS HEADER -->
        <div class="flex items-center gap-6 border-b border-slate-200 text-xs md:text-sm font-extrabold uppercase tracking-wider overflow-x-auto" id="amm-tab-headers">
            <button type="button" class="pb-3 border-b-2 border-brand-800 text-brand-800 transition-colors amm-tab-btn active cursor-pointer" data-target="amm-tab-desc">
                PRODUCT DESCRIPTION
            </button>
            <button type="button" class="pb-3 border-b-2 border-transparent text-slate-400 hover:text-slate-700 transition-colors amm-tab-btn cursor-pointer" data-target="amm-tab-specs">
                SPECIFICATIONS & DETAILS
            </button>
            <button type="button" class="pb-3 border-b-2 border-transparent text-slate-400 hover:text-slate-700 transition-colors amm-tab-btn cursor-pointer" data-target="amm-tab-policy">
                BATKHELA & MALAKAND DELIVERY POLICY
            </button>
        </div>

        <!-- TAB CONTENTS -->
        <div id="amm-tab-contents" class="text-xs md:text-sm text-slate-600 leading-relaxed">
            <div id="amm-tab-desc" class="amm-tab-panel space-y-4">
                <?php the_content(); ?>
                <?php if (!get_the_content()) : ?>
                    <p>Authentic and original retail product sourced directly from verified FMCG brand distributors. Packaged securely and delivered with care across Batkhela and surrounding Malakand regions.</p>
                <?php endif; ?>
            </div>

            <div id="amm-tab-specs" class="amm-tab-panel hidden space-y-3">
                <table class="w-full text-left text-xs border border-slate-200 rounded-xl overflow-hidden">
                    <tbody>
                        <tr class="border-b bg-slate-50">
                            <td class="p-3 font-bold text-slate-700 w-1/3">SKU Code</td>
                            <td class="p-3 text-slate-800"><?php echo esc_html($sku); ?></td>
                        </tr>
                        <tr class="border-b">
                            <td class="p-3 font-bold text-slate-700">Category</td>
                            <td class="p-3 text-slate-800"><?php echo wc_get_product_category_list($current_product_id, ', '); ?></td>
                        </tr>
                        <tr class="border-b bg-slate-50">
                            <td class="p-3 font-bold text-slate-700">Availability</td>
                            <td class="p-3 text-slate-800"><?php echo esc_html($stock_status); ?></td>
                        </tr>
                        <tr>
                            <td class="p-3 font-bold text-slate-700">Authenticity</td>
                            <td class="p-3 text-slate-800">100% Original Sourced Product</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="amm-tab-policy" class="amm-tab-panel hidden space-y-3">
                <h4 class="font-extrabold text-slate-800">Batkhela Local Express Delivery:</h4>
                <ul class="list-disc pl-5 space-y-1 text-slate-600">
                    <li>Orders placed before 8:00 PM are dispatched on the same day.</li>
                    <li>Cash on Delivery (COD) is available in Akbarabad, Main Bazar, New Bus Stand, Thana Road, Dargai Road & all surrounding Batkhela areas.</li>
                    <li>Orders above Rs. 2,000 qualify for <strong>FREE Local Delivery</strong>.</li>
                    <li>Standard delivery charges for orders below Rs. 2,000 are Rs. 120 only.</li>
                </ul>
            </div>
        </div>

    </div>

    <!-- 4. RELATED PRODUCTS SECTION -->
    <?php
    $related_ids = wc_get_related_products($current_product_id, 4);

    if (empty($related_ids)) {
        $fallback_posts = get_posts(array(
            'post_type'      => 'product',
            'posts_per_page' => 4,
            'post__not_in'   => array($current_product_id),
            'fields'         => 'ids',
            'post_status'    => 'publish'
        ));
        $related_ids = $fallback_posts;
    }

    if (!empty($related_ids)) :
    ?>
    <section class="space-y-6">
        <div class="flex justify-between items-end">
            <div>
                <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider">Related Items</span>
                <h3 class="text-xl md:text-3xl font-extrabold text-slate-900 font-heading">You May Also Like</h3>
            </div>
            <a 
                href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" 
                class="text-xs md:text-sm font-bold text-brand-800 hover:text-brand-900 flex items-center gap-1 no-underline"
            >
                View Full Shop <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
            <?php
            foreach ($related_ids as $r_id) :
                $rel_prod = wc_get_product($r_id);
                if (!$rel_prod) continue;
                
                $r_img = wp_get_attachment_image_url($rel_prod->get_image_id(), 'medium');
                if (!$r_img) {
                    $r_img = 'https://placehold.co/400x400/881337/ffffff?text=AL-MEHRAN+MART';
                }
                $r_price = $rel_prod->get_price_html();

                // Clean Category Extraction (Matches archive-product.php standard)
                $r_terms = get_the_terms($rel_prod->get_id(), 'product_cat');
                $r_cat_name = 'Grocery Item';
                if (!empty($r_terms) && !is_wp_error($r_terms)) {
                    foreach ($r_terms as $term) {
                        if (strtolower($term->slug) !== 'uncategorized') {
                            $r_cat_name = $term->name;
                            break;
                        }
                    }
                    if ($r_cat_name === 'Grocery Item' && !empty($r_terms[0])) {
                        $r_cat_name = $r_terms[0]->name;
                    }
                }
                ?>
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-card hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group relative">
                    <?php if ($rel_prod->is_on_sale()) : ?>
                        <span class="absolute top-2.5 left-2.5 z-10 bg-brand-800 text-white font-black text-[10px] px-2 py-0.5 rounded-md shadow">
                            SALE
                        </span>
                    <?php endif; ?>

                    <a href="<?php echo esc_url($rel_prod->get_permalink()); ?>" class="bg-slate-50 p-4 relative cursor-pointer overflow-hidden aspect-square flex items-center justify-center block">
                        <img 
                            src="<?php echo esc_url($r_img); ?>" 
                            alt="<?php echo esc_attr($rel_prod->get_name()); ?>" 
                            class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300"
                            loading="lazy"
                        />
                    </a>

                    <div class="p-3.5 flex-1 flex flex-col justify-between space-y-3">
                        <div class="space-y-1">
                            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider truncate">
                                <?php echo esc_html($r_cat_name); ?>
                            </div>
                            <h4 class="font-bold text-xs md:text-sm text-slate-800 line-clamp-2 hover:text-brand-800 leading-snug font-heading">
                                <a href="<?php echo esc_url($rel_prod->get_permalink()); ?>" class="text-inherit no-underline">
                                    <?php echo esc_html($rel_prod->get_name()); ?>
                                </a>
                            </h4>
                        </div>

                        <div class="pt-2 border-t border-slate-100 flex items-end justify-between gap-2">
                            <div>
                                <div class="text-sm md:text-base font-extrabold text-brand-800">
                                    <?php echo wp_kses_post($r_price); ?>
                                </div>
                            </div>

                            <a 
                                href="<?php echo esc_url($rel_prod->add_to_cart_url()); ?>" 
                                data-quantity="1" 
                                class="bg-brand-800 hover:bg-brand-900 active:scale-95 text-white font-extrabold text-xs px-3 py-2 rounded-xl transition-all flex items-center gap-1 shadow-sm no-underline"
                            >
                                <i class="fas fa-cart-plus"></i> Add
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            endforeach;
            ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- 5. WHAT MAKES OUR BRAND SPECIAL? (COMPARISON MATRIX) -->
    <section class="bg-white rounded-3xl p-6 md:p-10 border border-slate-200/90 shadow-card space-y-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 space-y-3">
                <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider block">
                    THE AL-MEHRAN STANDARD
                </span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight font-heading">
                    What Makes Our Brand Special?
                </h2>
                <p class="text-xs md:text-sm text-slate-600 leading-relaxed">
                    Thoughtfully selected products backed by the standards we believe every purchase in Batkhela should have.
                </p>
            </div>

            <div class="lg:col-span-7 overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse min-w-[420px]">
                    <thead>
                        <tr>
                            <th class="p-3 pb-4"></th>
                            <th class="p-3.5 pb-4 bg-brand-800 text-white font-extrabold text-center rounded-t-2xl uppercase tracking-wider text-[11px] shadow-md w-36">
                                AL-MEHRAN
                            </th>
                            <th class="p-3.5 pb-4 text-slate-400 font-bold text-center text-[11px] uppercase tracking-wider w-24">
                                other
                            </th>
                            <th class="p-3.5 pb-4 text-slate-400 font-bold text-center text-[11px] uppercase tracking-wider w-24">
                                other
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-3 font-extrabold text-slate-900 text-sm">Carefully Selected</td>
                            <td class="py-4 px-3 bg-brand-50 text-brand-800 font-black text-center text-sm border-x border-rose-100"><i class="fas fa-check text-brand-800 text-base"></i></td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                        </tr>
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-3 font-extrabold text-slate-900 text-sm">Quality Focused</td>
                            <td class="py-4 px-3 bg-brand-50 text-brand-800 font-black text-center text-sm border-x border-rose-100"><i class="fas fa-check text-brand-800 text-base"></i></td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                        </tr>
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-3 font-extrabold text-slate-900 text-sm">Customer-First Service</td>
                            <td class="py-4 px-3 bg-brand-50 text-brand-800 font-black text-center text-sm border-x border-rose-100"><i class="fas fa-check text-brand-800 text-base"></i></td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                        </tr>
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-3 font-extrabold text-slate-900 text-sm">Easy Returns</td>
                            <td class="py-4 px-3 bg-brand-50 text-brand-800 font-black text-center text-sm border-x border-rose-100"><i class="fas fa-check text-brand-800 text-base"></i></td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                        </tr>
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-4 px-3 font-extrabold text-slate-900 text-sm">Everyday Value</td>
                            <td class="py-4 px-3 bg-brand-50 text-brand-800 font-black text-center text-sm border-x border-b border-rose-100 rounded-b-2xl"><i class="fas fa-check text-brand-800 text-base"></i></td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                            <td class="py-4 px-3 text-slate-400 text-center text-base font-light">—</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <?php endwhile; ?>

</div>

<!-- TABS & RESTAURANT DYNAMIC CALCULATION JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tabs switching
    const tabBtns = document.querySelectorAll('.amm-tab-btn');
    const tabPanels = document.querySelectorAll('.amm-tab-panel');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.getAttribute('data-target');
            tabBtns.forEach(b => {
                b.classList.remove('border-brand-800', 'text-brand-800');
                b.classList.add('border-transparent', 'text-slate-400');
            });
            this.classList.add('border-brand-800', 'text-brand-800');
            this.classList.remove('border-transparent', 'text-slate-400');

            tabPanels.forEach(panel => {
                if (panel.id === target) {
                    panel.classList.remove('hidden');
                } else {
                    panel.classList.add('hidden');
                }
            });
        });
    });

    // Real-Time Dynamic Price Calculation Logic (Portions & Addons)
    const priceDisplay = document.getElementById('amm-dynamic-price-display');
    const portionInputs = document.querySelectorAll('input[name="almehran_selected_portion"]');
    const addonInputs = document.querySelectorAll('input[name="almehran_selected_addons[]"]');
    const waButton = document.getElementById('amm-whatsapp-order-btn');

    function updateRestaurantTotalPrice() {
        if (!priceDisplay) return;

        let total = 0;
        let basePrice = parseFloat(priceDisplay.getAttribute('data-base-price')) || 0;
        let selectedPortion = document.querySelector('input[name="almehran_selected_portion"]:checked');

        if (selectedPortion) {
            let portionParts = selectedPortion.value.split('|');
            let portionPrice = parseFloat(portionParts[1]) || 0;
            total = (portionPrice > 0) ? portionPrice : basePrice;
        } else {
            total = basePrice;
        }

        addonInputs.forEach(addon => {
            if (addon.checked) {
                let addonParts = addon.value.split('|');
                let addonPrice = parseFloat(addonParts[1]) || 0;
                total += addonPrice;
            }
        });

        priceDisplay.textContent = 'Rs. ' + total.toLocaleString();

        if (waButton) {
            let currentHref = decodeURIComponent(waButton.getAttribute('href'));
            let updatedHref = currentHref.replace(/\*Price:\* Rs\. [0-9,]+/i, '*Price:* Rs. ' + total.toLocaleString());
            waButton.setAttribute('href', encodeURI(updatedHref));
        }
    }

    if (portionInputs.length > 0 || addonInputs.length > 0) {
        portionInputs.forEach(input => input.addEventListener('change', updateRestaurantTotalPrice));
        addonInputs.forEach(input => input.addEventListener('change', updateRestaurantTotalPrice));
        updateRestaurantTotalPrice();
    }

    // =========================================================
    // Variable Product: Instant Variation Image & Data Switching
    // =========================================================
    const mainImg = document.getElementById('amm-main-product-img');
    const skuEl   = document.getElementById('amm-product-sku');

    function switchProductImage(newSrc, newSrcset, newAlt) {
        if (!mainImg || !newSrc || mainImg.src === newSrc) return;
        mainImg.style.transition = 'opacity 0.2s ease-in-out';
        mainImg.style.opacity = '0.3';
        setTimeout(() => {
            mainImg.src = newSrc;
            if (newSrcset) {
                mainImg.srcset = newSrcset;
            } else {
                mainImg.removeAttribute('srcset');
            }
            if (newAlt) mainImg.alt = newAlt;
            mainImg.style.opacity = '1';
        }, 150);
    }

    function resetProductImage() {
        if (!mainImg) return;
        const originalSrc    = mainImg.getAttribute('data-original-src');
        const originalSrcset = mainImg.getAttribute('data-original-srcset');
        const originalAlt    = mainImg.getAttribute('data-original-alt');
        if (originalSrc && mainImg.src !== originalSrc) {
            switchProductImage(originalSrc, originalSrcset, originalAlt);
        }
    }

    if (mainImg) {
        if (!mainImg.getAttribute('data-original-src')) {
            mainImg.setAttribute('data-original-src', mainImg.src);
            mainImg.setAttribute('data-original-alt', mainImg.alt || '');
            if (mainImg.srcset) {
                mainImg.setAttribute('data-original-srcset', mainImg.srcset);
            }
        }
    }

    // 1. Standard WooCommerce jQuery Event Integration
    if (typeof jQuery !== 'undefined') {
        jQuery(document).on('found_variation', 'form.variations_form', function(event, variation) {
            if (variation) {
                // Update Main Image to Variation Image
                if (variation.image && (variation.image.full_src || variation.image.src || variation.image.url)) {
                    const imgUrl = variation.image.full_src || variation.image.src || variation.image.url;
                    switchProductImage(imgUrl, variation.image.srcset || '', variation.image.alt || '');
                }

                // Update SKU if set
                if (skuEl && variation.sku) {
                    skuEl.textContent = variation.sku;
                }

                // Update Display Price
                if (priceDisplay && variation.display_price) {
                    priceDisplay.textContent = 'Rs. ' + parseFloat(variation.display_price).toLocaleString();
                }

                // Update WhatsApp link
                if (waButton && variation.display_price) {
                    let currentHref = decodeURIComponent(waButton.getAttribute('href'));
                    let updatedHref = currentHref.replace(/\*Price:\* Rs\. [0-9,]+/i, '*Price:* Rs. ' + parseFloat(variation.display_price).toLocaleString());
                    waButton.setAttribute('href', encodeURI(updatedHref));
                }
            }
        });

        jQuery(document).on('reset_data', 'form.variations_form', function() {
            resetProductImage();
            if (skuEl && skuEl.getAttribute('data-original-sku')) {
                skuEl.textContent = skuEl.getAttribute('data-original-sku');
            }
            if (priceDisplay && priceDisplay.getAttribute('data-base-price')) {
                priceDisplay.textContent = 'Rs. ' + parseFloat(priceDisplay.getAttribute('data-base-price')).toLocaleString();
            }
        });
    }

    // 2. Pure JavaScript Fallback (Direct DOM dropdown change listener)
    const variationsForm = document.querySelector('form.variations_form');
    if (variationsForm) {
        let variationsData = null;
        try {
            const rawData = variationsForm.getAttribute('data-product_variations');
            if (rawData) {
                variationsData = JSON.parse(rawData);
            }
        } catch (e) {
            variationsData = null;
        }

        const variationSelects = variationsForm.querySelectorAll('select');
        function checkAndSwitchVariation() {
            if (!variationsData || !Array.isArray(variationsData)) return;

            const selectedAttributes = {};
            let isAnySelected = false;
            let areAllSelected = true;

            variationSelects.forEach(select => {
                const name = select.name;
                const value = select.value;
                if (value) {
                    selectedAttributes[name] = value;
                    isAnySelected = true;
                } else {
                    areAllSelected = false;
                }
            });

            if (areAllSelected && isAnySelected) {
                const match = variationsData.find(v => {
                    const attrs = v.attributes || {};
                    for (const key in selectedAttributes) {
                        if (attrs[key] !== undefined && attrs[key] !== '' && attrs[key] !== selectedAttributes[key]) {
                            return false;
                        }
                    }
                    return true;
                });

                if (match && match.image && (match.image.full_src || match.image.src || match.image.url)) {
                    const targetSrc = match.image.full_src || match.image.src || match.image.url;
                    switchProductImage(targetSrc, match.image.srcset || '', match.image.alt || '');
                }
            } else if (!isAnySelected) {
                resetProductImage();
            }
        }

        variationSelects.forEach(sel => {
            sel.addEventListener('change', () => {
                setTimeout(checkAndSwitchVariation, 100);
            });
        });
    }

    // 3. Gallery Thumbnails Click (if gallery thumbs exist)
    const galleryThumbs = document.querySelectorAll('.amm-thumb-btn');
    if (galleryThumbs.length > 0) {
        galleryThumbs.forEach(thumb => {
            thumb.addEventListener('click', function() {
                const src = this.getAttribute('data-img-src');
                if (src) {
                    switchProductImage(src, '', '');
                    galleryThumbs.forEach(t => {
                        t.classList.remove('border-brand-800');
                        t.classList.add('border-slate-200');
                    });
                    this.classList.add('border-brand-800');
                    this.classList.remove('border-slate-200');
                }
            });
        });
    }
});
</script>

<?php
get_footer();