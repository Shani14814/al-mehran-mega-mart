<?php
/**
 * AL-MEHRAN MEGA MART - Master Production Homepage Template
 * File: front-page.php
 * Premium UI/UX Styled Sections, Dynamic Top Slider & Production Features
 */

get_header();

// 1. Fetch Dynamic Slider Slides from Customizer
$amm_slides = array();
for ($i = 1; $i <= 4; $i++) {
    $slide_img  = get_theme_mod("amm_slide_{$i}_img", '');
    $slide_link = get_theme_mod("amm_slide_{$i}_link", '');
    if (!empty($slide_img)) {
        $amm_slides[] = array(
            'img'  => $slide_img,
            'link' => $slide_link,
        );
    }
}

// Fallback to legacy single banner if no new slider images exist
if (empty($amm_slides)) {
    $fallback_img  = get_theme_mod('amm_home_banner_img', '');
    $fallback_link = get_theme_mod('amm_home_banner_link', '');
    if (!empty($fallback_img)) {
        $amm_slides[] = array(
            'img'  => $fallback_img,
            'link' => $fallback_link,
        );
    }
}

// Dynamic Business Background Images from WP Customizer
$mart_bg_img       = get_theme_mod('amm_mart_bg_img', 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=800');
$bakers_bg_img     = get_theme_mod('amm_bakers_bg_img', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&q=80&w=800');
$restaurant_bg_img = get_theme_mod('amm_restaurant_bg_img', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&q=80&w=800');

// Dynamic Taxonomy Term Links for Businesses
$mart_term       = get_term_by('slug', 'al-mehran-mega-mart', 'amm_business');
$mart_link       = ($mart_term && !is_wp_error($mart_term)) ? get_term_link($mart_term) : home_url('/shop');

$bakers_term     = get_term_by('slug', 'al-mehran-bakers', 'amm_business');
$bakers_link     = ($bakers_term && !is_wp_error($bakers_term)) ? get_term_link($bakers_term) : home_url('/shop');

$restaurant_term = get_term_by('slug', 'al-mehran-restaurant', 'amm_business');
$restaurant_link = ($restaurant_term && !is_wp_error($restaurant_term)) ? get_term_link($restaurant_term) : home_url('/shop');
?>

<style>
/* =========================================================
   TOP HERO SLIDER / CAROUSEL SYSTEM
========================================================= */
.amm-slider-section {
    width: 100%;
    max-width: 80rem;
    margin: 1.5rem auto 0.5rem;
    padding: 0 1rem;
}

.amm-slider-wrapper {
    position: relative;
    border-radius: 1.5rem;
    overflow: hidden;
    background: #0f172a;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12), 0 8px 10px -6px rgba(15, 23, 42, 0.08);
}

.amm-slider-track {
    display: flex;
    transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
    width: 100%;
}

.amm-slider-item {
    min-width: 100%;
    display: block;
    position: relative;
    text-decoration: none;
}

.amm-slider-item img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: contain;
}


.amm-slider-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}

.amm-slider-nav-btn:hover {
    background: #881337;
    border-color: #881337;
    color: #facc15;
    transform: translateY(-50%) scale(1.08);
}

.amm-slider-prev { left: 16px; }
.amm-slider-next { right: 16px; }

.amm-slider-pagination {
    position: absolute;
    bottom: 14px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 10;
    padding: 6px 12px;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.amm-slider-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.45);
    cursor: pointer;
    transition: all 0.3s ease;
}

.amm-slider-dot.active {
    background: #facc15;
    width: 24px;
    border-radius: 12px;
}

@media (max-width: 640px) {
    .amm-slider-nav-btn {
        width: 34px;
        height: 34px;
    }
    .amm-slider-prev { left: 8px; }
    .amm-slider-next { right: 8px; }
}

/* =========================================================
   PREMIUM AL-MEHRAN UI/UX PRODUCT CARDS & SECTION SYSTEM
========================================================= */
.amm-section-wrapper {
    position: relative;
    padding: 2.75rem 1rem;
}

.amm-section-alt {
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}

.amm-section-header-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 14px 20px;
    box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
    margin-bottom: 24px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.amm-home-product-card {
    min-width: 0;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 22px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
}

.amm-home-product-card:hover {
    transform: translateY(-4px);
    border-color: #cbd5e1;
    box-shadow: 0 16px 32px rgba(136, 19, 55, 0.09);
}

.amm-home-product-image {
    position: relative;
    aspect-ratio: 1 / 1;
    background: radial-gradient(circle, #ffffff 40%, #f8fafc 100%);
    padding: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.amm-home-product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

.amm-home-product-card:hover .amm-home-product-image img {
    transform: scale(1.06);
}

.amm-home-sale-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 5;
    background: #881337;
    color: #ffffff;
    padding: 4px 8px;
    border-radius: 8px;
    font-size: 9px;
    font-weight: 900;
    line-height: 1;
    box-shadow: 0 3px 8px rgba(136, 19, 55, 0.25);
}

.amm-home-popular-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 5;
    background: #facc15;
    color: #020617;
    padding: 4px 8px;
    border-radius: 8px;
    font-size: 9px;
    font-weight: 900;
    line-height: 1;
}

.amm-home-product-details {
    padding: 12px;
    display: flex;
    flex-direction: column;
    flex: 1;
    background: #ffffff;
}

.amm-home-business-label {
    color: #881337;
    font-size: 8.5px;
    font-weight: 900;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    line-height: 1.2;
    margin-bottom: 4px;
}

.amm-home-product-title {
    font-size: 12px;
    font-weight: 800;
    line-height: 1.35;
    color: #0f172a;
    min-height: 32px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.amm-home-product-title a {
    color: inherit;
    text-decoration: none;
}

.amm-home-product-title a:hover {
    color: #881337;
}

.amm-home-product-bottom {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 6px;
}

.amm-home-current-price {
    color: #881337;
    font-size: 13.5px;
    font-weight: 900;
    line-height: 1.15;
    white-space: nowrap;
}

.amm-home-old-price {
    color: #94a3b8;
    font-size: 8.5px;
    font-weight: 600;
    text-decoration: line-through;
    margin-top: 2px;
    white-space: nowrap;
}

.amm-home-product-card .woocommerce-cart-action .button,
.amm-home-product-card .woocommerce-cart-action a.button,
.amm-home-product-card .woocommerce-cart-action .add_to_cart_button {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 65px !important;
    height: 32px !important;
    padding: 0 9px !important;
    background: #881337 !important;
    color: #ffffff !important;
    border: 0 !important;
    border-radius: 10px !important;
    font-size: 8.5px !important;
    font-weight: 900 !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    box-shadow: 0 3px 8px rgba(136, 19, 55, 0.18) !important;
    transition: background-color 0.2s ease, transform 0.2s ease !important;
}

.amm-home-product-card .woocommerce-cart-action .button:hover,
.amm-home-product-card .woocommerce-cart-action a.button:hover,
.amm-home-product-card .woocommerce-cart-action .add_to_cart_button:hover {
    background: #4c0519 !important;
    transform: translateY(-1px) !important;
}

.amm-home-product-card .woocommerce-cart-action .button::before,
.amm-home-product-card .woocommerce-cart-action a.button::before,
.amm-home-product-card .woocommerce-cart-action .add_to_cart_button::before {
    content: "\f07a";
    font-family: "Font Awesome 6 Free", FontAwesome, sans-serif;
    font-weight: 900;
    font-size: 7.5px;
    margin-right: 4px;
}
</style>

<main class="space-y-4 pb-16 bg-slate-100/60">

<!-- 0. TOP HOMEPAGE SLIDER (DYNAMIC CAROUSEL) -->
<?php if (!empty($amm_slides)) : ?>
    <section class="amm-slider-section">
        <div class="amm-slider-wrapper" id="ammDedicatedSlider">
            <div class="amm-slider-track" id="ammSliderTrack">
                <?php foreach ($amm_slides as $index => $slide) : ?>
                    <a href="<?php echo !empty($slide['link']) ? esc_url($slide['link']) : '#'; ?>" class="amm-slider-item">
                        <img src="<?php echo esc_url($slide['img']); ?>" alt="Banner Slide <?php echo $index + 1; ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>" />
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (count($amm_slides) > 1) : ?>
                <button type="button" class="amm-slider-nav-btn amm-slider-prev" id="ammSliderPrev" aria-label="Previous Slide">
                    <i class="fas fa-chevron-left text-xs sm:text-sm"></i>
                </button>
                <button type="button" class="amm-slider-nav-btn amm-slider-next" id="ammSliderNext" aria-label="Next Slide">
                    <i class="fas fa-chevron-right text-xs sm:text-sm"></i>
                </button>
                <div class="amm-slider-pagination" id="ammSliderDots">
                    <?php for ($d = 0; $d < count($amm_slides); $d++) : ?>
                        <div class="amm-slider-dot <?php echo $d === 0 ? 'active' : ''; ?>" data-slide="<?php echo $d; ?>"></div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<!-- 1. HERO BANNER -->
<section class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 text-white relative overflow-hidden py-12 md:py-20 px-4">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#facc15_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
        
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 bg-gold-500/20 text-gold-300 border border-gold-500/30 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                <i class="fas fa-check-circle text-gold-400"></i> Main Bazar, Batkhela • Supermarket Online
            </div>
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight font-heading">
                Everything You Need. <br class="hidden sm:inline"/>
                <span class="text-gold-400">Right Around The Corner.</span>
            </h1>
            <p class="text-slate-200 text-xs md:text-base max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                Shop groceries, cooking oil, rice, tea, personal care, and daily household needs from <strong class="text-gold-300 font-bold">AL-MEHRAN MEGA MART</strong>. Fast doorstep local delivery in Batkhela with Cash on Delivery.
            </p>

            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 pt-2">
                <a href="#explore-collection" class="bg-gold-500 hover:bg-gold-400 text-slate-950 font-black px-8 py-3.5 rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider no-underline">
                    Shop Groceries <i class="fas fa-arrow-right ml-1"></i>
                </a>
                <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : home_url('/shop'); ?>" class="bg-white/10 hover:bg-white/20 text-white border border-white/20 font-extrabold px-7 py-3.5 rounded-2xl transition-all text-xs uppercase tracking-wider no-underline">
                    View Shop
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 flex justify-center">
            <div class="bg-white text-slate-900 rounded-3xl p-5 md:p-6 shadow-2xl max-w-md w-full border-4 border-gold-400/40">
                <span class="inline-block bg-brand-50 text-brand-800 border border-brand-100 font-extrabold text-[10px] uppercase tracking-widest px-3 py-1 rounded-full mb-4">
                    AL-MEHRAN GROUP
                </span>
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-12 h-12 bg-brand-100 rounded-2xl flex items-center justify-center text-brand-800 text-2xl font-bold">
                        <i class="fas fa-store text-gold-500"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-lg text-slate-900 leading-tight">AL-MEHRAN MART</h3>
                        <p class="text-xs text-slate-500">Main Bazar New Bus Stand, Batkhela</p>
                    </div>
                </div>
                <div class="space-y-2.5 bg-slate-50 p-3.5 rounded-2xl border border-slate-200 text-xs">
                    <div class="flex justify-between items-center text-slate-700">
                        <span><i class="fas fa-check-circle text-emerald-600 mr-1.5"></i> Free Delivery Over:</span>
                        <span class="font-extrabold">Rs. 10,000</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-700">
                        <span><i class="fas fa-check-circle text-emerald-600 mr-1.5"></i> Payment Option:</span>
                        <span class="font-extrabold text-brand-800">Cash on Delivery</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-700">
                        <span><i class="fas fa-check-circle text-emerald-600 mr-1.5"></i> Store Hours:</span>
                        <span class="font-extrabold">9 AM – 9 PM</span>
                    </div>
                </div>
                <a href="#businesses" class="block w-full bg-brand-800 hover:bg-brand-900 text-white font-extrabold py-3 rounded-xl text-xs uppercase tracking-wider transition-all shadow-md text-center mt-4 no-underline">
                    Choose Your Store
                </a>
            </div>
        </div>

    </div>
</section>

<!-- 2. DYNAMIC STAR DEAL SECTION -->
<?php
$deal_p = null;
$featured_p_args = array(
    'post_type'      => 'product',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
    'tax_query'      => array(
        array(
            'taxonomy' => 'product_visibility',
            'field'    => 'name',
            'terms'    => 'featured',
            'operator' => 'IN',
        ),
    ),
);
$feat_query = new WP_Query($featured_p_args);

if ($feat_query->have_posts()) {
    $feat_query->the_post();
    global $product;
    $deal_p = $product;
    wp_reset_postdata();
} else {
    $sale_p_args = array(
        'post_type'      => 'product',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
        'meta_query'     => array(
            array(
                'key'     => '_sale_price',
                'value'   => 0,
                'compare' => '>',
                'type'    => 'NUMERIC',
            ),
        ),
    );
    $sale_query = new WP_Query($sale_p_args);
    if ($sale_query->have_posts()) {
        $sale_query->the_post();
        global $product;
        $deal_p = $product;
        wp_reset_postdata();
    }
}

if ($deal_p && is_a($deal_p, 'WC_Product')) :
    $dp_id       = $deal_p->get_id();
    $dp_title    = $deal_p->get_name();
    $dp_reg      = (float) $deal_p->get_regular_price();
    $dp_price    = (float) $deal_p->get_price();
    $dp_img_url  = wp_get_attachment_image_url($deal_p->get_image_id(), 'large');
    if (!$dp_img_url) {
        $dp_img_url = 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&q=80&w=600';
    }
    $dp_rating   = $deal_p->get_average_rating();
    $dp_reviews  = $deal_p->get_rating_count();
    $dp_sku      = $deal_p->get_sku() ? $deal_p->get_sku() : 'AMM-' . $dp_id;
    $dp_in_stock = $deal_p->is_in_stock();

    $max_qty  = $deal_p->get_max_purchase_quantity();
    $max_attr = ($max_qty > 0) ? 'max="' . esc_attr($max_qty) . '"' : '';

    $dp_discount = 0;
    $dp_savings  = 0;
    if ($deal_p->is_on_sale() && $dp_reg > $dp_price) {
        $dp_savings  = $dp_reg - $dp_price;
        $dp_discount = round(($dp_savings / $dp_reg) * 100);
    }

    $dp_wa_text = rawurlencode("Assalam-o-Alaikum AL-MEHRAN MEGA MART,\nI want to order Today's Star Deal:\n*{$dp_title}*\nPrice: Rs. " . number_format($dp_price) . "\nSKU: {$dp_sku}\nPlease confirm delivery in Batkhela.");
    $dp_wa_url  = "https://wa.me/923443838170?text={$dp_wa_text}";
?>
<section class="max-w-7xl mx-auto px-4 my-6">
    <div class="relative bg-gradient-to-br from-slate-950 via-brand-950 to-slate-900 rounded-3xl p-6 md:p-10 border-2 border-gold-500/40 shadow-2xl overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6 border-b border-white/10 pb-4">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-2xl bg-gold-400 text-slate-950 flex items-center justify-center text-lg font-black shadow-glow">
                    <i class="fas fa-star"></i>
                </span>
                <div>
                    <span class="text-gold-400 font-extrabold text-[10px] md:text-xs uppercase tracking-widest block">AL-MEHRAN EXCLUSIVE</span>
                    <h2 class="text-xl md:text-3xl font-extrabold text-white font-heading">Today's Mega Star Deal</h2>
                </div>
            </div>
            <div class="bg-rose-950/80 border border-rose-600/40 px-3.5 py-1.5 rounded-full text-rose-200 text-xs font-bold flex items-center gap-2">
                <i class="fas fa-fire text-rose-500"></i>
                <span>Heavy Discount • Limited Batkhela Stock</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full aspect-square max-w-md bg-white rounded-3xl p-6 border-4 border-white/10 shadow-2xl flex items-center justify-center group">
                    <?php if ($dp_discount > 0) : ?>
                        <div class="absolute top-4 left-4 z-10 bg-brand-800 text-white text-xs font-black px-3.5 py-1.5 rounded-xl shadow-lg border border-brand-600">
                            <?php echo esc_html($dp_discount); ?>% OFF
                        </div>
                    <?php endif; ?>
                    <img src="<?php echo esc_url($dp_img_url); ?>" alt="<?php echo esc_attr($dp_title); ?>" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute bottom-4 left-4 right-4 bg-slate-950/85 backdrop-blur-md text-slate-200 px-3 py-1.5 rounded-xl text-[11px] font-bold text-center border border-white/10">
                        <i class="fas fa-shield-check text-emerald-400 mr-1"></i> 100% Original & Fresh Stock Guaranteed
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-4 text-white">
                <div class="flex items-center justify-between text-xs text-slate-400 border-b border-white/10 pb-2">
                    <span class="text-gold-400 font-bold uppercase tracking-wider"><?php echo wp_strip_all_tags(wc_get_product_category_list($dp_id)); ?></span>
                    <span class="font-mono bg-white/5 px-2.5 py-1 rounded-lg">SKU: <?php echo esc_html($dp_sku); ?></span>
                </div>
                <h3 class="text-2xl md:text-4xl font-extrabold text-white font-heading leading-tight"><?php echo esc_html($dp_title); ?></h3>
                <div class="flex flex-wrap items-center gap-3 text-xs">
                    <div class="flex items-center gap-1 bg-amber-400/20 text-amber-300 px-3 py-1 rounded-full font-extrabold border border-amber-400/30">
                        <i class="fas fa-star text-gold-400"></i>
                        <span><?php echo esc_html($dp_rating > 0 ? number_format((float)$dp_rating, 1) : '5.0'); ?></span>
                        <span class="text-slate-400">(<?php echo esc_html($dp_reviews > 0 ? $dp_reviews : '95+'); ?> Reviews)</span>
                    </div>
                    <span class="text-emerald-400 font-bold flex items-center gap-1">
                        <i class="fas fa-circle text-[8px]"></i> <?php echo $dp_in_stock ? 'In Stock at AL MEHRAN MART' : 'Out of Stock'; ?>
                    </span>
                </div>

                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider block">Special Deal Price</span>
                        <div class="flex items-baseline gap-3 mt-0.5">
                            <span class="text-3xl md:text-4xl font-black text-gold-400 font-heading">Rs. <?php echo number_format($dp_price); ?></span>
                            <?php if ($dp_reg > $dp_price) : ?>
                                <span class="text-sm md:text-base text-slate-400 line-through font-semibold">Rs. <?php echo number_format($dp_reg); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($dp_savings > 0) : ?>
                        <div class="bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 px-3.5 py-2 rounded-xl text-right">
                            <span class="text-[10px] uppercase font-bold block">Total Bachat</span>
                            <span class="text-sm font-extrabold">Save Rs. <?php echo number_format($dp_savings); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
                    <?php if ($deal_p->is_type('simple') && $deal_p->is_purchasable() && $dp_in_stock) : ?>
                        <form class="cart w-full sm:flex-1 flex gap-2" method="post" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $deal_p->get_permalink())); ?>">
                            <div class="w-20 shrink-0">
                                <input type="number" name="quantity" value="1" min="1" <?php echo $max_attr; ?> class="w-full h-12 bg-white/10 border border-white/20 rounded-2xl text-center text-sm font-black text-white focus:outline-none focus:ring-2 focus:ring-gold-400">
                            </div>
                            <input type="hidden" name="add-to-cart" value="<?php echo esc_attr($dp_id); ?>" />
                            <button type="submit" class="flex-1 bg-brand-800 hover:bg-brand-700 text-white font-extrabold h-12 rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 border border-brand-600 font-heading cursor-pointer">
                                <i class="fas fa-cart-plus text-gold-400 text-sm"></i> Add To Cart
                            </button>
                        </form>
                    <?php endif; ?>
                    <a href="<?php echo esc_url($dp_wa_url); ?>" target="_blank" rel="noreferrer" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold h-12 px-6 rounded-2xl transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 border border-emerald-400 font-heading shrink-0 shadow-lg no-underline">
                        <i class="fab fa-whatsapp text-lg"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. TRUST STRIP -->
<section class="max-w-7xl mx-auto px-4 py-4">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-card flex items-center gap-3">
            <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-brand-800 text-lg shrink-0">
                <i class="fas fa-bag-shopping"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-xs md:text-sm text-slate-900 font-heading">Wide Range</h4>
                <p class="text-[11px] text-slate-500">1,000+ grocery essentials</p>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-card flex items-center gap-3">
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center text-amber-700 text-lg shrink-0">
                <i class="fas fa-truck-ramp-box"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-xs md:text-sm text-slate-900 font-heading">Local Delivery</h4>
                <p class="text-[11px] text-slate-500">Serving Batkhela areas</p>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-card flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-700 text-lg shrink-0">
                <i class="fas fa-hand-holding-dollar"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-xs md:text-sm text-slate-900 font-heading">Cash on Delivery</h4>
                <p class="text-[11px] text-slate-500">Pay cash upon arrival</p>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-card flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-700 text-lg shrink-0">
                <i class="fab fa-whatsapp"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-xs md:text-sm text-slate-900 font-heading">WhatsApp Support</h4>
                <p class="text-[11px] text-slate-500">Direct customer assistance</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. CHOOSE YOUR STORE (CUSTOMIZER POWERED BACKGROUNDS) -->
<section id="businesses" class="amm-section-wrapper amm-section-alt">
    <div class="max-w-7xl mx-auto">
        <div class="amm-section-header-box bg-gradient-to-r from-white via-rose-50/40 to-white">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-brand-800 text-gold-400 flex items-center justify-center text-sm shadow">
                    <i class="fas fa-store"></i>
                </span>
                <div>
                    <span class="text-[10px] font-extrabold text-brand-800 uppercase tracking-widest block">One Platform. Three Businesses.</span>
                    <h2 class="text-lg md:text-2xl font-extrabold text-slate-900 font-heading">Choose Your Store</h2>
                </div>
            </div>
            <span class="text-xs text-slate-500 hidden sm:inline font-medium">Authentic Mart, Bakers & Restaurant items</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $businesses = array(
                array(
                    'slug'       => 'al-mehran-mega-mart',
                    'tag'        => 'GROCERY & DAILY NEEDS',
                    'title'      => 'AL-MEHRAN MEGA MART',
                    'desc'       => 'Groceries, household essentials, beverages, personal care and everyday products.',
                    'icon'       => 'fa-shopping-cart',
                    'bg_img'     => $mart_bg_img,
                    'theme_badge'=> 'bg-brand-500/20 text-gold-300 border-gold-500/40',
                    'btn_style'  => 'bg-gold-500 hover:bg-gold-400 text-slate-950',
                ),
                array(
                    'slug'       => 'al-mehran-bakers',
                    'tag'        => 'FRESH BAKERY',
                    'title'      => 'AL-MEHRAN BAKERS',
                    'desc'       => 'Fresh bread, cakes, pastries, biscuits, sweets and bakery favourites.',
                    'icon'       => 'fa-bread-slice',
                    'bg_img'     => $bakers_bg_img,
                    'theme_badge'=> 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                    'btn_style'  => 'bg-amber-500 hover:bg-amber-400 text-slate-950',
                ),
                array(
                    'slug'       => 'al-mehran-restaurant',
                    'tag'        => 'FOOD & DINING',
                    'title'      => 'AL-MEHRAN RESTAURANT',
                    'desc'       => 'Restaurant meals, fast food, BBQ, rice, drinks and more.',
                    'icon'       => 'fa-utensils',
                    'bg_img'     => $restaurant_bg_img,
                    'theme_badge'=> 'bg-rose-500/20 text-rose-300 border-rose-500/40',
                    'btn_style'  => 'bg-rose-600 hover:bg-rose-500 text-white',
                )
            );

            foreach ($businesses as $biz) :
                $term = get_term_by('slug', $biz['slug'], 'amm_business');
                $link = ($term && !is_wp_error($term)) ? get_term_link($term) : home_url('/shop');
            ?>
                <div class="relative overflow-hidden rounded-3xl min-h-[340px] shadow-xl hover:shadow-2xl transition-all duration-300 group flex flex-col justify-between p-6 border border-slate-700/30">
                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 ease-out group-hover:scale-110" style="background-image: url('<?php echo esc_url($biz['bg_img']); ?>');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/85 to-slate-900/60 group-hover:via-slate-950/75 transition-colors"></div>

                    <div class="relative z-10 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-gold-400 flex items-center justify-center text-xl shadow-lg">
                                <i class="fas <?php echo esc_attr($biz['icon']); ?>"></i>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-full border backdrop-blur-md <?php echo esc_attr($biz['theme_badge']); ?>">
                                <?php echo esc_html($biz['tag']); ?>
                            </span>
                        </div>
                        
                        <h3 class="font-extrabold text-xl md:text-2xl text-white font-heading pt-2 leading-tight drop-shadow-sm">
                            <?php echo esc_html($biz['title']); ?>
                        </h3>
                        <p class="text-xs text-slate-300 leading-relaxed drop-shadow-sm">
                            <?php echo esc_html($biz['desc']); ?>
                        </p>
                    </div>

                    <div class="relative z-10 pt-4">
                        <a href="<?php echo esc_url($link); ?>" class="inline-flex items-center justify-between w-full font-black text-xs uppercase tracking-wider px-5 py-3 rounded-2xl shadow-lg transition-all no-underline font-heading <?php echo esc_attr($biz['btn_style']); ?>">
                            <span>Explore Store</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1.5 transition-transform"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- 5. SHOP BY CATEGORY (SOFT LUXURY UI + AUTO-SCROLL ANIMATION) -->
<section id="shop-categories" class="amm-section-wrapper py-4 md:py-10 bg-gradient-to-b from-slate-50/70 via-white to-slate-50/40 relative">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Section Header: Super Compact on Mobile, Full Luxury on PC -->
        <div class="flex items-center justify-between gap-3 mb-3 md:mb-7">
            <div class="space-y-0.5 md:space-y-1.5">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 md:px-3 md:py-1 rounded-full bg-brand-50 border border-brand-200/60 shadow-sm">
                    <span class="w-1.5 h-1.5 md:w-2 md:h-2 rounded-full bg-gold-500 animate-pulse"></span>
                    <span class="text-[9px] md:text-[11px] font-black text-brand-800 uppercase tracking-widest">Curated Collections</span>
                </div>
                <h2 class="text-base sm:text-xl md:text-3xl font-extrabold text-slate-900 font-heading tracking-tight leading-tight">
                    Shop By Category
                </h2>
                <p class="hidden md:block text-xs sm:text-sm text-slate-500 font-medium leading-relaxed max-w-xl">
                    Explore 40+ departments with fresh arrivals, grocery staples, bakery delights & everyday essentials.
                </p>
            </div>

            <!-- Controls (Desktop Only - Avoid Clutter on Mobile) -->
            <div class="hidden md:flex items-center gap-2 self-end">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mr-2 bg-white px-3 py-1.5 rounded-full border border-slate-200 shadow-sm">
                    <i class="fas fa-arrows-left-right text-brand-800 text-[10px]"></i> Auto-Scrolling
                </span>
                <button type="button" id="ammCatPrev" aria-label="Previous Categories" class="w-9 h-9 sm:w-10 sm:h-10 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:bg-brand-800 hover:text-white hover:border-brand-800 flex items-center justify-center text-xs sm:text-sm shadow-sm hover:shadow-md transition-all active:scale-95 cursor-pointer">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button type="button" id="ammCatNext" aria-label="Next Categories" class="w-9 h-9 sm:w-10 sm:h-10 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:bg-brand-800 hover:text-white hover:border-brand-800 flex items-center justify-center text-xs sm:text-sm shadow-sm hover:shadow-md transition-all active:scale-95 cursor-pointer">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Carousel Container with Soft Edge Fades -->
        <div class="relative group/carousel">
            <!-- Left Soft Gradient Mask -->
            <div class="pointer-events-none absolute left-0 top-0 bottom-0 w-8 md:w-16 bg-gradient-to-r from-white via-white/80 to-transparent z-10 hidden sm:block"></div>
            <!-- Right Soft Gradient Mask -->
            <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 md:w-16 bg-gradient-to-l from-white via-white/80 to-transparent z-10 hidden sm:block"></div>

            <div id="ammCategoryTrack" class="amm-category-scroll-track flex gap-2.5 sm:gap-3.5 md:gap-4 overflow-x-auto pb-2.5 md:pb-4 pt-1 md:pt-2" style="scrollbar-width: none; -ms-overflow-style: none;">
                <?php
                $categories = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => false, 'parent' => 0));
                
                if (!empty($categories) && !is_wp_error($categories)) :
                    foreach ($categories as $cat) :
                        if ($cat->slug === 'uncategorized') continue;
                        
                        $thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
                        $cat_bg = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : '';
                        
                        if (!$cat_bg) {
                            $cat_bg = function_exists('amm_get_category_fallback_image') 
                                ? amm_get_category_fallback_image($cat->slug, $cat->name) 
                                : 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&q=80&w=500';
                        }
                        
                        $cat_link = get_term_link($cat);
                ?>
                        <a href="<?php echo esc_url($cat_link); ?>" class="amm-category-soft-card group relative min-w-[105px] max-w-[105px] sm:min-w-[130px] sm:max-w-[130px] md:min-w-[185px] md:max-w-none h-[130px] sm:h-[155px] md:h-[215px] rounded-2xl md:rounded-3xl overflow-hidden shadow-[0_4px_14px_-3px_rgba(15,23,42,0.1)] md:shadow-[0_8px_20px_-6px_rgba(15,23,42,0.12)] hover:shadow-[0_20px_35px_-8px_rgba(15,23,42,0.3)] cursor-pointer transition-all duration-400 md:duration-500 hover:-translate-y-1.5 md:hover:-translate-y-2 flex flex-col justify-end p-2.5 md:p-4 shrink-0 no-underline border border-slate-200/80 hover:border-gold-400/50 bg-slate-900">
                            <!-- Background Image with Soft Zoom -->
                            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 ease-out group-hover:scale-110" style="background-image: url('<?php echo esc_url($cat_bg); ?>');"></div>
                            
                            <!-- Soft Gradient Vignette -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/50 to-slate-900/15 group-hover:via-slate-950/40 transition-colors duration-500"></div>
                            
                            <!-- Card Content -->
                            <div class="relative z-10 space-y-1 md:space-y-1.5 text-center">
                                <!-- Soft Pill Badge -->
                                <span class="inline-flex items-center gap-1 md:gap-1.5 text-[8.5px] sm:text-[9.5px] md:text-[11px] font-bold text-slate-200 bg-black/45 backdrop-blur-md px-1.5 py-0.5 md:px-2.5 md:py-0.5 rounded-full border border-white/15 shadow-sm group-hover:bg-gold-400/25 group-hover:text-gold-200 group-hover:border-gold-400/30 transition-all">
                                    <span class="w-1 h-1 md:w-1.5 md:h-1.5 rounded-full bg-emerald-400 group-hover:bg-gold-400 animate-pulse"></span>
                                    <?php echo esc_html($cat->count); ?> Items
                                </span>

                                <!-- Title -->
                                <h3 class="font-extrabold text-[11px] sm:text-xs md:text-[15px] text-white font-heading tracking-tight drop-shadow-md group-hover:text-gold-300 transition-colors line-clamp-1 px-0.5 md:px-1 leading-tight">
                                    <?php echo esc_html($cat->name); ?>
                                </h3>

                                <!-- Soft "Explore" Micro Interaction (Desktop Only) -->
                                <div class="hidden md:block overflow-hidden h-0 group-hover:h-4 transition-all duration-300">
                                    <span class="text-[10px] text-gold-300 font-bold inline-flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        Explore <i class="fas fa-arrow-right text-[8px] transform group-hover:translate-x-0.5 transition-transform"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- 6. PRODUCT CARD RENDER FUNCTION -->
<?php
if (!function_exists('amm_render_product_card')) {
    function amm_render_product_card($product, $biz_label) {
        if (!$product || !is_a($product, 'WC_Product')) return;
        $price         = $product->get_price();
        $regular_price = $product->get_regular_price();
        $sale_price    = $product->get_sale_price();
        $discount      = 0;
        if ($product->is_on_sale() && $regular_price > 0 && $sale_price > 0) {
            $discount = round((($regular_price - $sale_price) / $regular_price) * 100);
        }
        ?>
        <article class="amm-home-product-card">
            <a href="<?php the_permalink(); ?>" class="amm-home-product-image">
                <?php if ($discount > 0) : ?>
                    <span class="amm-home-sale-badge"><?php echo esc_html($discount); ?>% OFF</span>
                <?php endif; ?>
                <?php if ($product->is_featured()) : ?>
                    <span class="amm-home-popular-badge"><i class="fas fa-star text-[8px]"></i> Popular</span>
                <?php endif; ?>
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('woocommerce_thumbnail', array('class' => 'max-h-full max-w-full object-contain', 'loading' => 'lazy')); ?>
                <?php else : ?>
                    <div class="w-14 h-14 bg-brand-50 text-brand-800 rounded-2xl flex items-center justify-center text-xl"><i class="fas fa-image"></i></div>
                <?php endif; ?>
            </a>
            <div class="amm-home-product-details">
                <div class="amm-home-business-label"><?php echo esc_html($biz_label); ?></div>
                <h3 class="amm-home-product-title font-heading">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>
                <div class="amm-home-product-bottom">
                    <div class="amm-home-price">
                        <div class="amm-home-current-price font-heading">Rs. <?php echo number_format((float)$price); ?></div>
                        <?php if ($product->is_on_sale() && $regular_price) : ?>
                            <div class="amm-home-old-price">Rs. <?php echo number_format((float)$regular_price); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="woocommerce-cart-action">
                        <?php woocommerce_template_loop_add_to_cart(); ?>
                    </div>
                </div>
            </div>
        </article>
        <?php
    }
}
?>

<!-- 7. EXPLORE THE COLLECTION (STYLED HEADER - LINKED TO MART) -->
<section id="explore-collection" class="amm-section-wrapper amm-section-alt">
    <div class="max-w-7xl mx-auto">
        <div class="amm-section-header-box bg-white">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-brand-800 text-gold-400 flex items-center justify-center text-sm shadow">
                    <i class="fas fa-basket-shopping"></i>
                </span>
                <div>
                    <span class="text-[10px] font-extrabold text-brand-800 uppercase tracking-widest block">AL-MEHRAN GROCERY CATALOG</span>
                    <h2 class="text-lg md:text-2xl font-extrabold text-slate-900 font-heading">Explore the Collection</h2>
                </div>
            </div>
            <a href="<?php echo esc_url($mart_link); ?>" class="text-brand-800 hover:text-brand-900 text-xs font-bold flex items-center gap-1 no-underline font-heading">
                See Full Catalog <i class="fas fa-chevron-right ml-1"></i>
            </a>
        </div>

        <?php
        $explore_query = new WP_Query(array(
            'post_type'      => 'product',
            'posts_per_page' => 4,
            'post_status'    => 'publish',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'amm_business',
                    'field'    => 'slug',
                    'terms'    => 'al-mehran-mega-mart',
                ),
            ),
        ));

        if ($explore_query->have_posts()) :
        ?>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
                <?php
                while ($explore_query->have_posts()) : $explore_query->the_post();
                    global $product;
                    amm_render_product_card($product, 'AL-MEHRAN MEGA MART');
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 8. BEST SELLERS (STYLED HEADER) -->
<section id="best-sellers" class="amm-section-wrapper max-w-7xl mx-auto">
    <div class="amm-section-header-box bg-white">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-gold-500 text-slate-950 flex items-center justify-center text-sm shadow">
                <i class="fas fa-fire"></i>
            </span>
            <div>
                <span class="text-[10px] font-extrabold text-amber-700 uppercase tracking-widest block">CUSTOMER FAVOURITES</span>
                <h2 class="text-lg md:text-2xl font-extrabold text-slate-900 font-heading">Best Sellers</h2>
            </div>
        </div>
        <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : home_url('/shop'); ?>" class="text-brand-800 hover:text-brand-900 text-xs font-bold flex items-center gap-1 no-underline font-heading">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <?php
    $best_sellers_query = new WP_Query(array(
        'post_type'      => 'product',
        'posts_per_page' => 4,
        'post_status'    => 'publish',
        'meta_key'       => 'total_sales',
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
    ));

    if ($best_sellers_query->have_posts()) :
    ?>
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
            <?php
            while ($best_sellers_query->have_posts()) : $best_sellers_query->the_post();
                global $product;
                if (!$product || !$product->is_visible()) continue;
                amm_render_product_card($product, 'BEST SELLER');
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    <?php endif; ?>
</section>

<!-- 9. TODAY'S SUPERMARKET DEALS (BANNER) -->
<section id="today-deals" class="max-w-7xl mx-auto px-4 my-4">
    <div class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 text-white p-6 md:p-8 rounded-3xl shadow-xl flex flex-wrap items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="bg-gold-500 text-slate-950 font-black text-[10px] md:text-xs px-3 py-1 rounded-full uppercase tracking-wider inline-flex items-center gap-1.5 font-heading">
                <i class="fas fa-bolt"></i> Limited Time Offers
            </span>
            <h2 class="text-xl md:text-3xl font-extrabold text-white font-heading">Today's Best Supermarket Deals</h2>
            <p class="text-xs md:text-sm text-slate-300">Save more on daily grocery staples, bakery treats & meals in Batkhela.</p>
        </div>
        <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : home_url('/shop'); ?>" class="bg-gold-500 hover:bg-gold-400 text-slate-950 font-extrabold px-6 py-3 rounded-2xl text-xs uppercase tracking-wider transition-all shadow-md no-underline font-heading">
            View All Deals
        </a>
    </div>
</section>

<!-- 10. BAKERS SPECIALS (SOFT LUXURY UI + PRODUCT CAROUSEL ANIMATION) -->
<section id="featured-bakers" class="amm-section-wrapper py-6 md:py-10 bg-gradient-to-b from-amber-50/40 via-white to-amber-50/20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="flex items-center justify-between gap-3 mb-4 md:mb-6">
            <div class="space-y-0.5 md:space-y-1">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 md:px-3 md:py-1 rounded-full bg-amber-100/80 border border-amber-300/60 shadow-sm mb-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span>
                    <span class="text-[9px] md:text-[10px] font-black text-amber-900 uppercase tracking-widest">Fresh Daily Bakes</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center text-xs md:text-sm shadow-sm">
                        <i class="fas fa-bread-slice"></i>
                    </span>
                    <h2 class="text-base sm:text-xl md:text-2xl font-extrabold text-slate-900 font-heading tracking-tight leading-tight">
                        AL-MEHRAN Bakers Specials
                    </h2>
                </div>
                <p class="hidden md:block text-xs md:text-sm text-slate-500 font-medium leading-relaxed max-w-xl">
                    Freshly baked artisanal cakes, crispy biscuits, traditional mithai, pastries and hot snacks.
                </p>
            </div>

            <!-- Controls (Desktop & Mobile) -->
            <div class="flex items-center gap-2 self-end">
                <a href="<?php echo esc_url($bakers_link); ?>" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-amber-800 hover:text-amber-900 bg-amber-100/60 hover:bg-amber-100 border border-amber-200 px-3 py-1.5 rounded-xl transition-all no-underline font-heading mr-1">
                    See Bakers Menu <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
                <button type="button" id="ammBakersPrev" aria-label="Previous Bakery Products" class="w-8 h-8 sm:w-9 sm:h-9 md:w-10 md:h-10 rounded-xl md:rounded-2xl bg-white border border-amber-200/80 text-amber-900 hover:bg-amber-600 hover:text-white hover:border-amber-600 flex items-center justify-center text-xs sm:text-sm shadow-sm hover:shadow-md transition-all active:scale-95 cursor-pointer">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button type="button" id="ammBakersNext" aria-label="Next Bakery Products" class="w-8 h-8 sm:w-9 sm:h-9 md:w-10 md:h-10 rounded-xl md:rounded-2xl bg-white border border-amber-200/80 text-amber-900 hover:bg-amber-600 hover:text-white hover:border-amber-600 flex items-center justify-center text-xs sm:text-sm shadow-sm hover:shadow-md transition-all active:scale-95 cursor-pointer">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Carousel Container with Soft Fade Masks -->
        <div class="relative group/bakers">
            <!-- Left Soft Gradient Mask -->
            <div class="pointer-events-none absolute left-0 top-0 bottom-0 w-6 md:w-12 bg-gradient-to-r from-amber-50/70 to-transparent z-10 hidden sm:block"></div>
            <!-- Right Soft Gradient Mask -->
            <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-6 md:w-12 bg-gradient-to-l from-amber-50/70 to-transparent z-10 hidden sm:block"></div>

            <div id="ammBakersTrack" class="amm-bakers-scroll-track flex gap-3 md:gap-4 overflow-x-auto pb-4 pt-1" style="scrollbar-width: none; -ms-overflow-style: none;">
                <?php
                $bakers_query = new WP_Query(array(
                    'post_type'      => 'product',
                    'posts_per_page' => 12,
                    'post_status'    => 'publish',
                    'tax_query'      => array(
                        'relation' => 'OR',
                        array(
                            'taxonomy' => 'amm_business',
                            'field'    => 'slug',
                            'terms'    => array('al-mehran-bakers'),
                        ),
                        array(
                            'taxonomy' => 'product_cat',
                            'field'    => 'slug',
                            'terms'    => array('bakery-snacks', 'biscuits', 'biscuits-snacks', 'bread', 'cakes', 'pastries', 'sweets', 'sweet-bakers'),
                        ),
                    ),
                ));

                if ($bakers_query->have_posts()) :
                    while ($bakers_query->have_posts()) : $bakers_query->the_post();
                        global $product;
                ?>
                        <div class="amm-bakers-product-slide shrink-0 min-w-[160px] max-w-[165px] sm:min-w-[195px] sm:max-w-[200px] md:min-w-[240px] md:max-w-[245px]">
                            <?php amm_render_product_card($product, 'AL-MEHRAN BAKERS'); ?>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </div>
</section>

<!-- 11. RESTAURANT SPECIALS (STYLED HEADER - LINKED TO RESTAURANT) -->
<section id="featured-restaurant" class="amm-section-wrapper max-w-7xl mx-auto">
    <div class="amm-section-header-box bg-white">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-rose-100 text-rose-800 flex items-center justify-center text-sm shadow">
                <i class="fas fa-utensils"></i>
            </span>
            <div>
                <span class="text-[10px] font-extrabold text-rose-700 uppercase tracking-widest block">Hot Meals & Fast Food</span>
                <h2 class="text-lg md:text-2xl font-extrabold text-slate-900 font-heading">AL-MEHRAN Restaurant Specials</h2>
            </div>
        </div>
        <a href="<?php echo esc_url($restaurant_link); ?>" class="text-rose-700 hover:text-rose-900 text-xs font-bold flex items-center gap-1 no-underline font-heading">
            See Restaurant Menu <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <?php
    $restaurant_query = new WP_Query(array(
        'post_type'      => 'product',
        'posts_per_page' => 4,
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => 'amm_business',
                'field'    => 'slug',
                'terms'    => 'al-mehran-restaurant',
            ),
        ),
    ));

    if ($restaurant_query->have_posts()) :
    ?>
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
            <?php
            while ($restaurant_query->have_posts()) : $restaurant_query->the_post();
                global $product;
                amm_render_product_card($product, 'AL-MEHRAN RESTAURANT');
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    <?php endif; ?>
</section>

<!-- 11.5 OUR TRUSTED BRANDS (HORIZONTAL SCROLLING + AUTO-SCROLL ANIMATION LIKE CATEGORY) -->
<section id="our-brands-section" class="amm-section-wrapper py-4 md:py-8 bg-gradient-to-b from-slate-50/70 via-white to-slate-50/40 relative">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Section Header: Super Compact on Mobile, Full Luxury on PC -->
        <div class="flex items-center justify-between gap-3 mb-3 md:mb-6">
            <div class="space-y-0.5 md:space-y-1.5">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 md:px-3 md:py-1 rounded-full bg-brand-50 border border-brand-200/60 shadow-sm">
                    <span class="w-1.5 h-1.5 md:w-2 md:h-2 rounded-full bg-gold-500 animate-pulse"></span>
                    <span class="text-[9px] md:text-[11px] font-black text-brand-800 uppercase tracking-widest">100% Original & Authentic</span>
                </div>
                <h2 class="text-base sm:text-xl md:text-3xl font-extrabold text-slate-900 font-heading tracking-tight leading-tight">
                    Our Trusted Brands
                </h2>
                <p class="hidden md:block text-xs sm:text-sm text-slate-500 font-medium leading-relaxed max-w-xl">
                    Explore top national & international brands available at AL-MEHRAN Mega Mart.
                </p>
            </div>

            <!-- Controls (Desktop Only - Matching Category Section) -->
            <div class="hidden md:flex items-center gap-2 self-end">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mr-2 bg-white px-3 py-1.5 rounded-full border border-slate-200 shadow-sm">
                    <i class="fas fa-arrows-left-right text-brand-800 text-[10px]"></i> Auto-Scrolling
                </span>
                <button type="button" id="ammBrandPrev" aria-label="Previous Brands" class="w-9 h-9 sm:w-10 sm:h-10 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:bg-brand-800 hover:text-white hover:border-brand-800 flex items-center justify-center text-xs sm:text-sm shadow-sm hover:shadow-md transition-all active:scale-95 cursor-pointer">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button type="button" id="ammBrandNext" aria-label="Next Brands" class="w-9 h-9 sm:w-10 sm:h-10 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:bg-brand-800 hover:text-white hover:border-brand-800 flex items-center justify-center text-xs sm:text-sm shadow-sm hover:shadow-md transition-all active:scale-95 cursor-pointer">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Carousel Container with Soft Edge Fades -->
        <div class="relative group/carousel">
            <!-- Left Soft Gradient Mask -->
            <div class="pointer-events-none absolute left-0 top-0 bottom-0 w-8 md:w-16 bg-gradient-to-r from-white via-white/80 to-transparent z-10 hidden sm:block"></div>
            <!-- Right Soft Gradient Mask -->
            <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 md:w-16 bg-gradient-to-l from-white via-white/80 to-transparent z-10 hidden sm:block"></div>

            <div id="ammBrandTrack" class="amm-category-scroll-track flex gap-2.5 sm:gap-3.5 md:gap-4 overflow-x-auto pb-2.5 md:pb-4 pt-1 md:pt-2" style="scrollbar-width: none; -ms-overflow-style: none;">
                <?php
                $brand_logos = array(
                    array('name' => 'LUX', 'file' => 'brand-1.png'),
                    array('name' => 'Farm Fresh', 'file' => 'brand-2.png'),
                    array('name' => 'Gabriel', 'file' => 'brand-3.png'),
                    array('name' => 'Mitchells', 'file' => 'brand-4.png'),
                    array('name' => 'Olpers', 'file' => 'brand-5.png'),
                    array('name' => 'Tapal Tea', 'file' => 'brand-6.png'),
                    array('name' => 'Everyday', 'file' => 'brand-7.png'),
                    array('name' => 'Surf Excel', 'file' => 'brand-8.png'),
                    array('name' => 'Colgate', 'file' => 'brand-9.png'),
                    array('name' => 'PepsiCo', 'file' => 'brand-10.png'),
                    array('name' => 'K&Ns', 'file' => 'brand-11.png'),
                    array('name' => 'Knorr', 'file' => 'brand-12.png'),
                    array('name' => 'Menu Foods', 'file' => 'brand-13.png'),
                    array('name' => 'Procter & Gamble', 'file' => 'brand-14.png'),
                    array('name' => 'Peek Freans', 'file' => 'brand-15.png'),
                    array('name' => 'Rooh Afza', 'file' => 'brand-16.png'),
                    array('name' => 'Sabroso', 'file' => 'brand-17.png'),
                    array('name' => 'Shan Foods', 'file' => 'brand-18.png'),
                    array('name' => 'Unilever', 'file' => 'brand-19.png'),
                );
                $brands_uri = get_template_directory_uri() . '/assets/images/brands/';
                foreach ($brand_logos as $b) :
                ?>
                    <div class="group relative flex-shrink-0 w-28 sm:w-36 md:w-44 h-16 sm:h-20 md:h-24 rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md hover:border-brand-800 transition-all duration-300 flex items-center justify-center p-2.5 sm:p-3 md:p-3.5 amm-water-hover cursor-pointer" title="<?php echo esc_attr($b['name']); ?>">
                        <img src="<?php echo esc_url($brands_uri . $b['file']); ?>" alt="<?php echo esc_attr($b['name']); ?>" class="max-h-full max-w-full object-contain filter group-hover:scale-105 transition-transform duration-300" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 12. SHOPPING FOR THE WHOLE FAMILY -->
<section class="amm-section-wrapper amm-section-alt">
    <div class="max-w-7xl mx-auto space-y-6">
        <div class="text-center max-w-xl mx-auto space-y-1">
            <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider">Convenience Guaranteed</span>
            <h2 class="text-xl md:text-3xl font-extrabold text-slate-900 font-heading">Shopping For The Whole Family</h2>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="<?php echo home_url('/shop'); ?>" class="bg-gradient-to-br from-rose-900 to-brand-900 text-white p-5 rounded-3xl hover:shadow-xl transition-all space-y-2 relative overflow-hidden group no-underline">
                <div class="text-gold-400 text-2xl font-bold"><i class="fas fa-kitchen-set"></i></div>
                <h3 class="font-extrabold text-base font-heading">For Your Kitchen</h3>
                <p class="text-xs text-rose-100">Flour, Rice, Cooking Oils & Spices</p>
                <span class="inline-block text-[10px] font-extrabold text-gold-400 group-hover:translate-x-1 transition-transform">Shop Essentials →</span>
            </a>

            <a href="<?php echo home_url('/shop'); ?>" class="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-5 rounded-3xl hover:shadow-xl transition-all space-y-2 relative overflow-hidden group no-underline">
                <div class="text-amber-400 text-2xl font-bold"><i class="fas fa-broom"></i></div>
                <h3 class="font-extrabold text-base font-heading">For Your Home</h3>
                <p class="text-xs text-slate-300">Detergents, Soaps & Cleaners</p>
                <span class="inline-block text-[10px] font-extrabold text-amber-400 group-hover:translate-x-1 transition-transform">Shop Cleaning →</span>
            </a>

            <a href="<?php echo home_url('/shop'); ?>" class="bg-gradient-to-br from-brand-800 to-brand-950 text-white p-5 rounded-3xl hover:shadow-xl transition-all space-y-2 relative overflow-hidden group no-underline">
                <div class="text-gold-400 text-2xl font-bold"><i class="fas fa-pump-soap"></i></div>
                <h3 class="font-extrabold text-base font-heading">Personal Care</h3>
                <p class="text-xs text-rose-100">Shampoos, Soaps & Dental</p>
                <span class="inline-block text-[10px] font-extrabold text-gold-400 group-hover:translate-x-1 transition-transform">Shop Personal →</span>
            </a>

            <a href="<?php echo home_url('/shop'); ?>" class="bg-gradient-to-br from-amber-700 to-amber-900 text-white p-5 rounded-3xl hover:shadow-xl transition-all space-y-2 relative overflow-hidden group no-underline">
                <div class="text-gold-300 text-2xl font-bold"><i class="fas fa-mug-hot"></i></div>
                <h3 class="font-extrabold text-base font-heading">Teatime & Snacks</h3>
                <p class="text-xs text-amber-100">Tapal, Lipton, Sooper Biscuits</p>
                <span class="inline-block text-[10px] font-extrabold text-gold-300 group-hover:translate-x-1 transition-transform">Shop Teatime →</span>
            </a>
        </div>
    </div>
</section>

<!-- 13. WHY CHOOSE AL-MEHRAN -->
<section class="max-w-7xl mx-auto px-4 py-8 space-y-8">
    <div class="text-center max-w-2xl mx-auto space-y-1">
        <span class="bg-brand-50 text-brand-800 border border-brand-200 font-extrabold text-[10px] uppercase tracking-widest px-3.5 py-1 rounded-full inline-block">TRUSTED LOCAL SERVICE</span>
        <h2 class="text-2xl md:text-4xl font-extrabold text-slate-900 font-heading">Why Choose AL-MEHRAN?</h2>
        <p class="text-xs md:text-sm text-slate-500">Batkhela's trusted shopping platform committed to freshness, reliability, and doorstep comfort.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-card hover:shadow-xl hover:border-brand-800 transition-all space-y-3.5 group">
            <div class="w-14 h-14 bg-rose-50 text-brand-800 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-brand-800 group-hover:text-white transition-all shadow-sm">
                <i class="fas fa-certificate"></i>
            </div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">100% Genuine & Fresh</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Directly sourced from authorized manufacturers & distributors. Quality guaranteed.</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-card hover:shadow-xl hover:border-brand-800 transition-all space-y-3.5 group">
            <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-amber-500 group-hover:text-slate-950 transition-all shadow-sm">
                <i class="fas fa-truck-fast"></i>
            </div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Express Local Delivery</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Riders active in Main Bazar, Akbarabad & Batkhela surrounding areas.</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-card hover:shadow-xl hover:border-brand-800 transition-all space-y-3.5 group">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-sm">
                <i class="fas fa-hand-holding-dollar"></i>
            </div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Cash on Delivery</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Shop with complete confidence. Inspect your items before paying cash.</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-card hover:shadow-xl hover:border-brand-800 transition-all space-y-3.5 group">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                <i class="fab fa-whatsapp"></i>
            </div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Dedicated Support</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Direct WhatsApp line for custom orders, urgent requests, and delivery support.</p>
        </div>
    </div>
</section>

<!-- 14. FAQS ACCORDION -->
<section class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <div class="text-center space-y-2">
        <span class="bg-brand-50 text-brand-800 border border-brand-200 font-extrabold text-[10px] uppercase tracking-widest px-3.5 py-1 rounded-full inline-block">HAVE QUESTIONS?</span>
        <h2 class="text-2xl md:text-4xl font-extrabold text-slate-900 font-heading">Frequently Asked Questions</h2>
    </div>

    <div class="space-y-3">
        <?php
        $faqs = array(
            array('q' => 'Do you offer Cash on Delivery (COD) in Batkhela?', 'a' => 'Yes, 100% Cash on Delivery is available across Batkhela, Akbarabad, New Bus Stand, and nearby areas.'),
            array('q' => 'How long does local delivery take in Batkhela?', 'a' => 'Standard local orders are delivered within 45 to 90 minutes directly to your doorstep.'),
            array('q' => 'What are the delivery charges and free delivery criteria?', 'a' => 'Free delivery on orders above Rs. 5,000. Standard Rs. 120 delivery fee below Rs. 5,000.'),
            array('q' => 'Can I order directly through WhatsApp?', 'a' => 'Yes, you can click the WhatsApp button on any item or cart to order directly.')
        );

        foreach ($faqs as $index => $faq) :
        ?>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-card overflow-hidden">
                <button type="button" onclick="ammToggleFaq(<?php echo $index; ?>)" class="w-full p-4 text-left flex justify-between items-center gap-4 font-bold text-xs md:text-sm text-slate-800 hover:text-brand-800 transition-colors cursor-pointer font-heading">
                    <span class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-brand-50 text-brand-800 flex items-center justify-center text-xs font-black shrink-0">?</span>
                        <?php echo esc_html($faq['q']); ?>
                    </span>
                    <i id="faq-icon-<?php echo $index; ?>" class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-300 shrink-0"></i>
                </button>
                <div id="faq-answer-<?php echo $index; ?>" class="hidden px-5 pb-5 pt-1 text-xs md:text-sm text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
                    <?php echo esc_html($faq['a']); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 15. LOCAL BATKHELA PROMO STRIP -->
<section class="max-w-7xl mx-auto px-4 my-8">
    <div class="bg-gradient-to-r from-amber-500 via-gold-500 to-amber-600 rounded-3xl p-6 md:p-10 text-slate-950 shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2 text-center md:text-left">
            <span class="bg-slate-950 text-gold-400 font-black text-xs px-3.5 py-1 rounded-full uppercase tracking-wider">
                <i class="fas fa-location-dot mr-1"></i> Serving Batkhela
            </span>
            <h3 class="text-2xl md:text-4xl font-extrabold tracking-tight font-heading">Your Supermarket, Right In Your Pocket.</h3>
            <p class="text-slate-900 text-xs md:text-sm font-medium max-w-xl leading-relaxed">
                Skip the market rush at Main Bazar. Order online or via WhatsApp and receive genuine grocery staples directly at your house.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <a href="https://wa.me/923443838170?text=Assalam-o-Alaikum%20AL-MEHRAN,%20I%20want%20to%20place%20an%20order." target="_blank" rel="noreferrer" class="bg-slate-950 hover:bg-slate-900 text-white font-extrabold px-6 py-3.5 rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider text-center no-underline font-heading">
                <i class="fab fa-whatsapp mr-1"></i> WhatsApp Order
            </a>
        </div>
    </div>
</section>

</main>

<script>
// Carousel Auto-play & Touch/Swipe Controls
(function() {
    const track = document.getElementById('ammSliderTrack');
    if (!track) return;

    const slides = track.querySelectorAll('.amm-slider-item');
    const prevBtn = document.getElementById('ammSliderPrev');
    const nextBtn = document.getElementById('ammSliderNext');
    const dots = document.querySelectorAll('#ammSliderDots .amm-slider-dot');
    const total = slides.length;
    let current = 0;
    let timer = null;

    if (total <= 1) return;

    function goTo(idx) {
        current = (idx + total) % total;
        track.style.transform = `translateX(-${current * 100}%)`;
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === current);
        });
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    function startAuto() {
        stopAuto();
        timer = setInterval(next, 4500);
    }

    function stopAuto() {
        if (timer) clearInterval(timer);
    }

    if (nextBtn) nextBtn.addEventListener('click', () => { next(); startAuto(); });
    if (prevBtn) prevBtn.addEventListener('click', () => { prev(); startAuto(); });

    dots.forEach((dot) => {
        dot.addEventListener('click', function() {
            const idx = parseInt(this.getAttribute('data-slide'), 10);
            goTo(idx);
            startAuto();
        });
    });

    const container = document.getElementById('ammDedicatedSlider');
    if (container) {
        container.addEventListener('mouseenter', stopAuto);
        container.addEventListener('mouseleave', startAuto);

        let startX = 0;
        let endX = 0;
        container.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            stopAuto();
        }, { passive: true });

        container.addEventListener('touchend', (e) => {
            endX = e.changedTouches[0].clientX;
            if (startX - endX > 40) next();
            else if (endX - startX > 40) prev();
            startAuto();
        }, { passive: true });
    }

    startAuto();
})();

// Category Carousel Auto-scrolling Animation Engine
(function() {
    const track = document.getElementById('ammCategoryTrack');
    const prevBtn = document.getElementById('ammCatPrev');
    const nextBtn = document.getElementById('ammCatNext');
    if (!track) return;

    let isPaused = false;
    let isTouching = false;
    let resumeTimeout = null;
    let animationId = null;
    let scrollSpeed = 0.85; // Silky smooth speed
    let accumulator = 0;

    // Start auto-scroll after exactly 1 second as user requested
    setTimeout(() => {
        startAutoScroll();
    }, 1000);

    function autoScrollStep() {
        if (!isPaused && !isTouching && track) {
            accumulator += scrollSpeed;
            if (accumulator >= 1) {
                const step = Math.floor(accumulator);
                accumulator -= step;
                track.scrollLeft += step;

                // When reaching the end, smooth rewind to beginning
                const maxScroll = track.scrollWidth - track.clientWidth;
                if (maxScroll > 10 && track.scrollLeft >= maxScroll - 4) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                    isPaused = true;
                    clearTimeout(resumeTimeout);
                    resumeTimeout = setTimeout(() => {
                        if (!isTouching) isPaused = false;
                    }, 1400);
                }
            }
        }
        animationId = requestAnimationFrame(autoScrollStep);
    }

    function startAutoScroll() {
        if (!animationId) {
            animationId = requestAnimationFrame(autoScrollStep);
        }
    }

    function pauseTemporarily(delay = 1200) {
        isPaused = true;
        clearTimeout(resumeTimeout);
        resumeTimeout = setTimeout(() => {
            if (!isTouching) isPaused = false;
        }, delay);
    }

    // Pause on Mouse Hover (Desktop)
    track.addEventListener('mouseenter', () => { isPaused = true; });
    track.addEventListener('mouseleave', () => { pauseTemporarily(600); });

    // Touch & Swipe Support (Mobile iOS / Android)
    track.addEventListener('touchstart', () => {
        isTouching = true;
        isPaused = true;
    }, { passive: true });

    track.addEventListener('touchend', () => {
        isTouching = false;
        pauseTemporarily(1000);
    }, { passive: true });

    track.addEventListener('touchcancel', () => {
        isTouching = false;
        pauseTemporarily(1000);
    }, { passive: true });

    // Arrow Buttons Controls (Desktop)
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            pauseTemporarily(2500);
            const cardWidth = track.firstElementChild ? track.firstElementChild.offsetWidth + 16 : 200;
            track.scrollBy({ left: cardWidth * 2, behavior: 'smooth' });
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            pauseTemporarily(2500);
            const cardWidth = track.firstElementChild ? track.firstElementChild.offsetWidth + 16 : 200;
            track.scrollBy({ left: -(cardWidth * 2), behavior: 'smooth' });
        });
    }
})();

// Bakers Specials Carousel Auto-scrolling Animation Engine (Mobile & PC)
(function() {
    const track = document.getElementById('ammBakersTrack');
    const prevBtn = document.getElementById('ammBakersPrev');
    const nextBtn = document.getElementById('ammBakersNext');
    if (!track) return;

    let isPaused = false;
    let isTouching = false;
    let resumeTimeout = null;
    let animationId = null;
    let scrollSpeed = 0.75; // Calm, appetizing glide speed
    let accumulator = 0;

    // Start auto-scroll after 1.5 seconds
    setTimeout(() => {
        startAutoScroll();
    }, 1500);

    function autoScrollStep() {
        if (!isPaused && !isTouching && track) {
            accumulator += scrollSpeed;
            if (accumulator >= 1) {
                const step = Math.floor(accumulator);
                accumulator -= step;
                track.scrollLeft += step;

                // When reaching the end, smooth rewind to beginning
                const maxScroll = track.scrollWidth - track.clientWidth;
                if (maxScroll > 10 && track.scrollLeft >= maxScroll - 4) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                    isPaused = true;
                    clearTimeout(resumeTimeout);
                    resumeTimeout = setTimeout(() => {
                        if (!isTouching) isPaused = false;
                    }, 1500);
                }
            }
        }
        animationId = requestAnimationFrame(autoScrollStep);
    }

    function startAutoScroll() {
        if (!animationId) {
            animationId = requestAnimationFrame(autoScrollStep);
        }
    }

    function pauseTemporarily(delay = 1200) {
        isPaused = true;
        clearTimeout(resumeTimeout);
        resumeTimeout = setTimeout(() => {
            if (!isTouching) isPaused = false;
        }, delay);
    }

    // Pause on Mouse Hover (Desktop)
    track.addEventListener('mouseenter', () => { isPaused = true; });
    track.addEventListener('mouseleave', () => { pauseTemporarily(600); });

    // Touch & Swipe Support (Mobile iOS / Android)
    track.addEventListener('touchstart', () => {
        isTouching = true;
        isPaused = true;
    }, { passive: true });

    track.addEventListener('touchend', () => {
        isTouching = false;
        pauseTemporarily(1000);
    }, { passive: true });

    track.addEventListener('touchcancel', () => {
        isTouching = false;
        pauseTemporarily(1000);
    }, { passive: true });

    // Arrow Buttons Controls (Desktop & Mobile)
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            pauseTemporarily(2500);
            const slide = track.querySelector('.amm-bakers-product-slide');
            const cardWidth = slide ? slide.offsetWidth + 16 : 220;
            track.scrollBy({ left: cardWidth * 2, behavior: 'smooth' });
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            pauseTemporarily(2500);
            const slide = track.querySelector('.amm-bakers-product-slide');
            const cardWidth = slide ? slide.offsetWidth + 16 : 220;
            track.scrollBy({ left: -(cardWidth * 2), behavior: 'smooth' });
        });
    }
})();

function ammToggleFaq(index) {
    const answer = document.getElementById('faq-answer-' + index);
    const icon   = document.getElementById('faq-icon-' + index);
    if (!answer) return;
    const isHidden = answer.classList.contains('hidden');
    document.querySelectorAll('[id^="faq-answer-"]').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('[id^="faq-icon-"]').forEach(el => el.classList.remove('rotate-180'));
    if (isHidden) {
        answer.classList.remove('hidden');
        if (icon) icon.classList.add('rotate-180');
    }
}

// Brand Carousel Auto-scrolling Animation Engine (Exact Category Engine)
(function() {
    const track = document.getElementById('ammBrandTrack');
    const prevBtn = document.getElementById('ammBrandPrev');
    const nextBtn = document.getElementById('ammBrandNext');
    if (!track) return;

    let isPaused = false;
    let isTouching = false;
    let resumeTimeout = null;
    let animationId = null;
    let scrollSpeed = 0.85; // Matches Category scroll speed
    let accumulator = 0;

    setTimeout(() => {
        startAutoScroll();
    }, 1200);

    function autoScrollStep() {
        if (!isPaused && !isTouching && track) {
            accumulator += scrollSpeed;
            if (accumulator >= 1) {
                const step = Math.floor(accumulator);
                accumulator -= step;
                track.scrollLeft += step;

                // When reaching the end, smooth rewind to beginning
                const maxScroll = track.scrollWidth - track.clientWidth;
                if (maxScroll > 10 && track.scrollLeft >= maxScroll - 4) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                    isPaused = true;
                    clearTimeout(resumeTimeout);
                    resumeTimeout = setTimeout(() => {
                        if (!isTouching) isPaused = false;
                    }, 1400);
                }
            }
        }
        animationId = requestAnimationFrame(autoScrollStep);
    }

    function startAutoScroll() {
        if (!animationId) {
            animationId = requestAnimationFrame(autoScrollStep);
        }
    }

    function pauseTemporarily(delay = 1200) {
        isPaused = true;
        clearTimeout(resumeTimeout);
        resumeTimeout = setTimeout(() => {
            if (!isTouching) isPaused = false;
        }, delay);
    }

    // Pause on Mouse Hover (Desktop)
    track.addEventListener('mouseenter', () => { isPaused = true; });
    track.addEventListener('mouseleave', () => { pauseTemporarily(600); });

    // Touch & Swipe Support (Mobile iOS / Android)
    track.addEventListener('touchstart', () => {
        isTouching = true;
        isPaused = true;
    }, { passive: true });

    track.addEventListener('touchend', () => {
        isTouching = false;
        pauseTemporarily(1000);
    }, { passive: true });

    track.addEventListener('touchcancel', () => {
        isTouching = false;
        pauseTemporarily(1000);
    }, { passive: true });

    // Arrow Buttons Controls (Desktop & Mobile)
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            pauseTemporarily(2500);
            const cardWidth = track.firstElementChild ? track.firstElementChild.offsetWidth + 16 : 180;
            track.scrollBy({ left: cardWidth * 2, behavior: 'smooth' });
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            pauseTemporarily(2500);
            const cardWidth = track.firstElementChild ? track.firstElementChild.offsetWidth + 16 : 180;
            track.scrollBy({ left: -(cardWidth * 2), behavior: 'smooth' });
        });
    }
})();

</script>

<a href="https://wa.me/923443838170?text=Assalam-o-Alaikum%20AL-MEHRAN,%20I%20want%20to%20place%20an%20order." target="_blank" rel="noreferrer" class="fixed bottom-16 md:bottom-6 right-4 z-40 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full p-3.5 shadow-2xl flex items-center gap-2 font-extrabold text-xs md:text-sm transition-all hover:scale-105 border-2 border-emerald-400 no-underline">
    <i class="fab fa-whatsapp text-2xl"></i>
    <span class="hidden sm:inline">Order via WhatsApp</span>
</a>

<?php
get_footer();
?>