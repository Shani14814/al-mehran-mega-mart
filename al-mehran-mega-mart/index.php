<?php
/**
 * AL-MEHRAN MEGA MART - Homepage Template
 * File: index.php
 * Master Reference: 100% Matches Master HTML Demo Layout
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="space-y-12 pb-12">
    
    <!-- 1. HERO BANNER SECTION -->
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
                    <a 
                        href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>"
                        class="bg-gold-500 hover:bg-gold-400 text-slate-950 font-black px-8 py-3.5 rounded-2xl shadow-glow transition-all text-xs md:text-sm flex items-center gap-2 uppercase tracking-wider no-underline"
                    >
                        <i class="fas fa-shopping-bag"></i> Shop Now
                    </a>
                    <a 
                        href="#categories-section"
                        class="bg-white/10 hover:bg-white/20 text-white font-bold px-6 py-3.5 rounded-2xl transition-all text-xs md:text-sm border border-white/20 no-underline"
                    >
                        Explore Categories
                    </a>
                </div>

                <div class="pt-4 grid grid-cols-3 gap-2 border-t border-brand-800/80 max-w-lg mx-auto lg:mx-0 text-xs">
                    <div>
                        <div class="font-extrabold text-gold-400 text-sm md:text-base font-heading">100% Original</div>
                        <div class="text-slate-300 text-[11px]">Guaranteed Quality</div>
                    </div>
                    <div>
                        <div class="font-extrabold text-gold-400 text-sm md:text-base font-heading">Local Express</div>
                        <div class="text-slate-300 text-[11px]">Batkhela Delivery</div>
                    </div>
                    <div>
                        <div class="font-extrabold text-gold-400 text-sm md:text-base font-heading">Pay On Delivery</div>
                        <div class="text-slate-300 text-[11px]">Cash At Doorstep</div>
                    </div>
                </div>
            </div>

            <!-- HERO FEATURE CARD -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="bg-white text-slate-900 rounded-3xl p-6 shadow-2xl border-4 border-gold-400/40 max-w-sm w-full space-y-4 relative">
                    <span class="absolute -top-3 right-4 bg-brand-800 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider shadow">
                        Akbarabad Mart
                    </span>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-brand-100 rounded-2xl flex items-center justify-center text-brand-800 text-2xl font-bold">
                            <i class="fas fa-store"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-lg text-slate-900 leading-tight font-heading">AL-MEHRAN MART</h3>
                            <p class="text-xs text-slate-500">Main Bazar New Bus Stand, Batkhela</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2.5 bg-slate-50 p-3.5 rounded-2xl border border-slate-200 text-xs">
                        <div class="flex justify-between items-center text-slate-700">
                            <span><i class="fas fa-check-circle text-emerald-600 mr-1.5"></i> Free Delivery Over:</span>
                            <span class="font-extrabold">Rs. 10,000
                            
                    </span>
                        </div>
                        <div class="flex justify-between items-center text-slate-700">
                            <span><i class="fas fa-check-circle text-emerald-600 mr-1.5"></i> Payment Option:</span>
                            <span class="font-extrabold text-brand-800">Cash on Delivery</span>
                        </div>
                        <div class="flex justify-between items-center text-slate-700">
                            <span><i class="fas fa-check-circle text-emerald-600 mr-1.5"></i> Store Hours:</span>
                            <span class="font-extrabold">9 AM – 11 PM</span>
                        </div>
                    </div>

                    <a 
                        href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>"
                        class="w-full bg-brand-800 hover:bg-brand-900 text-white font-extrabold py-3 rounded-xl text-xs uppercase tracking-wider transition-all shadow-md block text-center no-underline"
                    >
                        Browse Products Catalog
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- 2. DYNAMIC STAR / HEAVY DISCOUNT DEAL SECTION (EMBEDDED DIRECTLY) -->
    <?php
    $deal_p = null;

    // Step A: Starred (Featured) Product fetch karein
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
        // Step B: Agar star product na ho toh Sale item fetch karein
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
        } else {
            // Step C: Fallback: Jo bhi latest published product ho wo utha le
            $recent_p_args = array(
                'post_type'      => 'product',
                'posts_per_page' => 1,
                'post_status'    => 'publish',
            );
            $recent_query = new WP_Query($recent_p_args);
            if ($recent_query->have_posts()) {
                $recent_query->the_post();
                global $product;
                $deal_p = $product;
                wp_reset_postdata();
            }
        }
    }

    if ($deal_p && is_a($deal_p, 'WC_Product')) :
        $dp_id       = $deal_p->get_id();
        $dp_title    = $deal_p->get_name();
        $dp_reg      = (float) $deal_p->get_regular_price();
        $dp_price    = (float) $deal_p->get_price();
        $dp_img_url  = wp_get_attachment_image_url($deal_p->get_image_id(), 'large');
        if (!$dp_img_url) {
            $dp_img_url = 'https://placehold.co/600x600/881337/ffffff?text=AL-MEHRAN+STAR+DEAL';
        }
        $dp_rating   = $deal_p->get_average_rating();
        $dp_reviews  = $deal_p->get_rating_count();
        $dp_sku      = $deal_p->get_sku() ? $deal_p->get_sku() : 'AMM-' . $dp_id;
        $dp_in_stock = $deal_p->is_in_stock();

        $dp_discount = 0;
        $dp_savings  = 0;
        if ($deal_p->is_on_sale() && $dp_reg > $dp_price) {
            $dp_savings  = $dp_reg - $dp_price;
            $dp_discount = round(($dp_savings / $dp_reg) * 100);
        }

        $dp_wa_text = rawurlencode("Assalam-o-Alaikum AL-MEHRAN MEGA MART,\nI want to order Today's Star Deal:\n*{$dp_title}*\nPrice: Rs. " . number_format($dp_price) . "\nSKU: {$dp_sku}\nPlease confirm delivery in Batkhela.");
        $dp_wa_url  = "https://wa.me/923443838170?text={$dp_wa_text}";
    ?>
    <section class="max-w-7xl mx-auto px-4">
        <div class="relative bg-gradient-to-br from-slate-950 via-brand-950 to-slate-900 rounded-3xl p-6 md:p-10 border-2 border-gold-500/40 shadow-2xl overflow-hidden">
            
            <div class="absolute -right-24 -top-24 w-80 h-80 bg-brand-800/30 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-24 -bottom-24 w-80 h-80 bg-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="flex flex-wrap items-center justify-between gap-3 mb-6 relative z-10 border-b border-white/10 pb-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-2xl bg-gold-400 text-slate-950 flex items-center justify-center text-lg font-black shadow-glow animate-pulse">
                        <i class="fas fa-star"></i>
                    </span>
                    <div>
                        <span class="text-gold-400 font-extrabold text-[10px] md:text-xs uppercase tracking-widest block font-heading">
                            AL-MEHRAN EXCLUSIVE
                        </span>
                        <h2 class="text-xl md:text-3xl font-extrabold text-white font-heading">
                            Today's Mega Star Deal
                        </h2>
                    </div>
                </div>
                
                <div class="bg-rose-950/80 border border-rose-600/40 px-3.5 py-1.5 rounded-full text-rose-200 text-xs font-bold flex items-center gap-2">
                    <i class="fas fa-fire text-rose-500 animate-bounce"></i>
                    <span>Heavy Discount • Limited Batkhela Stock</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                
                <!-- LEFT IMAGE COLUMN -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full aspect-square max-w-md bg-white rounded-3xl p-6 border-4 border-white/10 shadow-2xl flex items-center justify-center group">
                        
                        <?php if ($dp_discount > 0) : ?>
                            <div class="absolute top-4 left-4 z-10 bg-brand-800 text-white text-xs font-black px-3.5 py-1.5 rounded-xl shadow-lg border border-brand-600">
                                <?php echo esc_html($dp_discount); ?>% OFF
                            </div>
                        <?php endif; ?>

                        <div class="absolute top-4 right-4 z-10 bg-gold-400 text-slate-950 text-[11px] font-black px-2.5 py-1 rounded-xl shadow flex items-center gap-1">
                            <i class="fas fa-bolt"></i> Star Deal
                        </div>

                        <img src="<?php echo esc_url($dp_img_url); ?>" alt="<?php echo esc_attr($dp_title); ?>" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-500">

                        <div class="absolute bottom-4 left-4 right-4 bg-slate-950/85 backdrop-blur-md text-slate-200 px-3 py-1.5 rounded-xl text-[11px] font-bold text-center border border-white/10 flex items-center justify-center gap-1.5">
                            <i class="fas fa-shield-check text-emerald-400"></i> 100% Original & Fresh Stock Guaranteed
                        </div>
                    </div>
                </div>

                <!-- RIGHT DETAILS & CART COLUMN -->
                <div class="lg:col-span-7 space-y-4 text-white">
                    
                    <div class="flex items-center justify-between text-xs text-slate-400 border-b border-white/10 pb-2">
                        <span class="text-gold-400 font-bold uppercase tracking-wider">
                            <?php echo wp_strip_all_tags(wc_get_product_category_list($dp_id)); ?>
                        </span>
                        <span class="font-mono bg-white/5 px-2.5 py-1 rounded-lg">SKU: <?php echo esc_html($dp_sku); ?></span>
                    </div>

                    <h3 class="text-2xl md:text-4xl font-extrabold text-white font-heading leading-tight">
                        <a href="<?php echo esc_url(get_permalink($dp_id)); ?>" class="text-white hover:text-gold-400 transition-colors no-underline">
                            <?php echo esc_html($dp_title); ?>
                        </a>
                    </h3>

                    <div class="flex flex-wrap items-center gap-3 text-xs">
                        <div class="flex items-center gap-1 bg-amber-400/20 text-amber-300 px-3 py-1 rounded-full font-extrabold border border-amber-400/30">
                            <i class="fas fa-star text-gold-400"></i>
                            <span><?php echo esc_html($dp_rating > 0 ? number_format((float)$dp_rating, 1) : '5.0'); ?></span>
                            <span class="text-slate-400">(<?php echo esc_html($dp_reviews > 0 ? $dp_reviews : '95+'); ?> Reviews)</span>
                        </div>
                        <span class="text-emerald-400 font-bold flex items-center gap-1">
                            <i class="fas fa-circle text-[8px]"></i> <?php echo $dp_in_stock ? 'In Stock at Akbarabad Mart' : 'Out of Stock'; ?>
                        </span>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider block">Special Deal Price</span>
                            <div class="flex items-baseline gap-3 mt-0.5">
                                <span class="text-3xl md:text-4xl font-black text-gold-400 font-heading">
                                    Rs. <?php echo number_format($dp_price); ?>
                                </span>
                                <?php if ($dp_reg > $dp_price) : ?>
                                    <span class="text-sm md:text-base text-slate-400 line-through font-semibold">
                                        Rs. <?php echo number_format($dp_reg); ?>
                                    </span>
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

                    <p class="text-slate-300 text-xs md:text-sm leading-relaxed line-clamp-2">
                        <?php echo esc_html(wp_strip_all_tags($deal_p->get_short_description() ? $deal_p->get_short_description() : $deal_p->get_description())); ?>
                    </p>

                    <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
                        <?php if ($deal_p->is_type('simple') && $deal_p->is_purchasable() && $dp_in_stock) : ?>
                            <form class="cart w-full sm:flex-1 flex gap-2" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $deal_p->get_permalink())); ?>" method="post" enctype='multipart/form-data'>
                                <div class="w-20 shrink-0">
                                    <input type="number" name="quantity" value="1" min="1" max="<?php echo esc_attr($deal_p->get_max_purchase_quantity()); ?>" class="w-full h-12 bg-white/10 border border-white/20 rounded-2xl text-center text-sm font-black text-white focus:outline-none focus:ring-2 focus:ring-gold-400">
                                </div>
                                <button type="submit" name="add-to-cart" value="<?php echo esc_attr($dp_id); ?>" class="flex-1 bg-brand-800 hover:bg-brand-700 text-white font-extrabold h-12 rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 border border-brand-600 font-heading">
                                    <i class="fas fa-cart-plus text-gold-400 text-sm"></i> Add To Cart
                                </button>
                            </form>
                        <?php else : ?>
                            <a href="<?php echo esc_url(get_permalink($dp_id)); ?>" class="w-full sm:flex-1 bg-brand-800 hover:bg-brand-700 text-white font-extrabold h-12 rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 border border-brand-600 font-heading no-underline">
                                View Deal Details
                            </a>
                        <?php endif; ?>

                        <a href="<?php echo esc_url($dp_wa_url); ?>" target="_blank" rel="noreferrer" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold h-12 px-6 rounded-2xl transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 border border-emerald-400 font-heading shrink-0 shadow-lg no-underline">
                            <i class="fab fa-whatsapp text-lg"></i> Buy on WhatsApp
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>
    <?php endif; ?>

    <!-- 3. TRUST STRIP (4 BADGES) -->
    <section class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-card flex items-center gap-3">
                <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-brand-800 text-lg shrink-0">
                    <i class="fas fa-bag-shopping"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-xs md:text-sm text-slate-900 font-heading">Wide Range</h4>
                    <p class="text-[11px] text-slate-500">1,000+ grocery essentials</p>
                </div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-card flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center text-amber-700 text-lg shrink-0">
                    <i class="fas fa-truck-ramp-box"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-xs md:text-sm text-slate-900 font-heading">Local Delivery</h4>
                    <p class="text-[11px] text-slate-500">Serving Batkhela areas</p>
                </div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-card flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-700 text-lg shrink-0">
                    <i class="fas fa-hand-holding-dollar"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-xs md:text-sm text-slate-900 font-heading">Cash on Delivery</h4>
                    <p class="text-[11px] text-slate-500">Pay cash upon arrival</p>
                </div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-card flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-700 text-lg shrink-0">
                    <i class="fas fa-store"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-xs md:text-sm text-slate-900 font-heading">Trusted Mart</h4>
                    <p class="text-[11px] text-slate-500">Physical store in Batkhela</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. CHOOSE YOUR STORE SECTION -->
    <section class="max-w-7xl mx-auto px-4 space-y-4">
        <div class="text-center max-w-xl mx-auto space-y-1">
            <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider">Our Businesses</span>
            <h2 class="text-xl md:text-3xl font-extrabold text-slate-900 font-heading">Choose Your Store</h2>
            <p class="text-xs text-slate-500">Shop groceries, fresh bakery delicacies, or hot restaurant meals</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-card hover:border-brand-800 transition-all flex flex-col justify-between space-y-4 group">
                <div class="space-y-2">
                    <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-brand-800 text-xl font-bold">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900 group-hover:text-brand-800 font-heading">AL-MEHRAN Mega Mart</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Complete daily grocery, household essentials, oils, pulses and personal care items.</p>
                </div>
                <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="text-xs font-bold text-brand-800 hover:text-brand-900 flex items-center gap-1.5 no-underline">
                    Explore Mega Mart <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-card hover:border-brand-800 transition-all flex flex-col justify-between space-y-4 group">
                <div class="space-y-2">
                    <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center text-amber-800 text-xl font-bold">
                        <i class="fas fa-bread-slice"></i>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900 group-hover:text-brand-800 font-heading">AL-MEHRAN Bakers</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Fresh cakes, pastries, traditional sweets, biscuits and daily fresh bakery delights.</p>
                </div>
                <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="text-xs font-bold text-amber-700 hover:text-amber-800 flex items-center gap-1.5 no-underline">
                    Explore Bakers <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-card hover:border-brand-800 transition-all flex flex-col justify-between space-y-4 group">
                <div class="space-y-2">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-800 text-xl font-bold">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900 group-hover:text-brand-800 font-heading">AL-MEHRAN Restaurant</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Freshly cooked pizzas, burgers, traditional karahi, BBQ, and hot food delivery in Batkhela.</p>
                </div>
                <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1.5 no-underline">
                    Explore Restaurant <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 5. SHOP BY CATEGORY CAROUSEL -->
    <section id="categories-section" class="max-w-7xl mx-auto px-4 space-y-4">
        <div class="flex justify-between items-end">
            <div>
                <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider">Browse Supermarket</span>
                <h2 class="text-xl md:text-3xl font-extrabold text-slate-900 font-heading">Shop by Category</h2>
            </div>
            <a 
                href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" 
                class="text-brand-800 hover:text-brand-900 text-xs md:text-sm font-bold flex items-center gap-1 no-underline"
            >
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="flex gap-3 overflow-x-auto pb-2" style="scrollbar-width: none;">
            <?php
            $product_categories = get_terms(array(
                'taxonomy'   => 'product_cat',
                'hide_empty' => false,
                'exclude'    => get_option('default_product_cat'),
            ));

            if (!empty($product_categories) && !is_wp_error($product_categories)) {
                foreach ($product_categories as $cat) {
                    $cat_link = get_term_link($cat, 'product_cat');
                    ?>
                    <a 
                        href="<?php echo esc_url($cat_link); ?>"
                        class="min-w-[140px] md:min-w-[160px] bg-white p-4 rounded-2xl border border-slate-200 hover:border-brand-800 hover:shadow-md cursor-pointer transition-all text-center flex flex-col items-center justify-center space-y-2 group shrink-0 no-underline"
                    >
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 group-hover:bg-brand-50 text-slate-700 group-hover:text-brand-800 flex items-center justify-center text-xl transition-all">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <h3 class="font-extrabold text-xs text-slate-800 group-hover:text-brand-800 line-clamp-1 font-heading">
                            <?php echo esc_html($cat->name); ?>
                        </h3>
                        <span class="text-[10px] text-slate-400 font-medium"><?php echo esc_html($cat->count); ?> Items</span>
                    </a>
                    <?php
                }
            } else {
                ?>
                <div class="text-xs text-slate-400 py-4">Categories will appear automatically as you create them in WooCommerce.</div>
                <?php
            }
            ?>
        </div>
    </section>

    <!-- 6. EXPLORE THE COLLECTION / FEATURED PRODUCTS -->
    <section class="max-w-7xl mx-auto px-4 space-y-6">
        <div class="flex justify-between items-end">
            <div>
                <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider">Popular Choice</span>
                <h2 class="text-xl md:text-3xl font-extrabold text-slate-900 font-heading">Featured Grocery Items</h2>
            </div>
            <a 
                href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" 
                class="text-brand-800 hover:text-brand-900 text-xs md:text-sm font-bold no-underline"
            >
                See Full Catalog <i class="fas fa-chevron-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
            <?php
            $featured_query = new WP_Query(array(
                'post_type'      => 'product',
                'posts_per_page' => 8,
                'status'         => 'publish',
            ));

            if ($featured_query->have_posts()) {
                while ($featured_query->have_posts()) : $featured_query->the_post();
                    global $product;
                    $price = $product->get_price_html();
                    $image_url = wp_get_attachment_image_url($product->get_image_id(), 'medium');
                    if (!$image_url) {
                        $image_url = 'https://placehold.co/400x400/881337/ffffff?text=AL-MEHRAN+MART';
                    }

                    // Clean Category Extraction
                    $terms = get_the_terms($product->get_id(), 'product_cat');
                    $cat_name = 'Grocery Item';
                    if (!empty($terms) && !is_wp_error($terms)) {
                        foreach ($terms as $t) {
                            if (strtolower($t->slug) !== 'uncategorized') {
                                $cat_name = $t->name;
                                break;
                            }
                        }
                        if ($cat_name === 'Grocery Item' && !empty($terms[0])) {
                            $cat_name = $terms[0]->name;
                        }
                    }
                    ?>
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-card hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group relative">
                        <?php if ($product->is_on_sale()) : ?>
                            <span class="absolute top-2.5 left-2.5 z-10 bg-brand-800 text-white font-black text-[10px] px-2 py-0.5 rounded-md shadow">
                                SALE
                            </span>
                        <?php endif; ?>

                        <a href="<?php the_permalink(); ?>" class="bg-slate-50 p-4 relative cursor-pointer overflow-hidden aspect-square flex items-center justify-center block">
                            <img 
                                src="<?php echo esc_url($image_url); ?>" 
                                alt="<?php the_title(); ?>"
                                class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300"
                                loading="lazy"
                            />
                        </a>

                        <div class="p-3.5 flex-1 flex flex-col justify-between space-y-3">
                            <div class="space-y-1">
                                <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider truncate">
                                    <?php echo esc_html($cat_name); ?>
                                </div>
                                <h3 class="font-bold text-xs md:text-sm text-slate-800 line-clamp-2 hover:text-brand-800 leading-snug font-heading">
                                    <a href="<?php the_permalink(); ?>" class="text-inherit no-underline"><?php the_title(); ?></a>
                                </h3>
                            </div>

                            <div class="pt-2 border-t border-slate-100 flex items-end justify-between gap-2">
                                <div class="text-sm md:text-base font-extrabold text-brand-800">
                                    <?php echo wp_kses_post($price); ?>
                                </div>
                                <a 
                                    href="<?php echo esc_url($product->add_to_cart_url()); ?>"
                                    class="bg-brand-800 hover:bg-brand-900 text-white font-extrabold text-xs px-3 py-2 rounded-xl transition-all flex items-center gap-1 shadow-sm no-underline"
                                >
                                    <i class="fas fa-cart-plus"></i> Add
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
                wp_reset_postdata();
            } else {
                ?>
                <div class="col-span-full bg-white p-8 rounded-3xl border border-slate-200 text-center text-xs text-slate-500">
                    No products added yet. Go to Products -> Add New in your admin panel.
                </div>
                <?php
            }
            ?>
        </div>
    </section>

    <!-- 7. SPECIAL DEALS BANNER -->
    <section class="max-w-7xl mx-auto px-4">
        <div class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 text-white p-6 md:p-8 rounded-3xl shadow-xl flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="bg-gold-500 text-slate-950 font-black text-xs px-3 py-0.5 rounded-full uppercase tracking-wider">
                    <i class="fas fa-bolt mr-1"></i> Special Offers
                </span>
                <h3 class="text-xl md:text-3xl font-extrabold mt-2 font-heading">Today's Best Supermarket Deals</h3>
                <p class="text-slate-300 text-xs mt-1">Save more on daily groceries & household staples in Batkhela</p>
            </div>
            <a 
                href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>"
                class="bg-gold-500 hover:bg-gold-400 text-slate-950 font-extrabold px-6 py-3 rounded-2xl text-xs uppercase tracking-wider transition-all no-underline"
            >
                View All Deals
            </a>
        </div>
    </section>

    <!-- 8. SHOPPING FOR THE WHOLE FAMILY (4 COLORFUL BOXES) -->
    <section class="max-w-7xl mx-auto px-4 space-y-4">
        <div class="text-center max-w-xl mx-auto space-y-1">
            <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider">Convenience Guaranteed</span>
            <h2 class="text-xl md:text-3xl font-extrabold text-slate-900 font-heading">Shopping For The Whole Family</h2>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="bg-gradient-to-br from-rose-900 to-brand-900 text-white p-5 rounded-3xl hover:shadow-xl transition-all space-y-2 relative overflow-hidden group no-underline">
                <div class="text-gold-400 text-2xl font-bold"><i class="fas fa-kitchen-set"></i></div>
                <h3 class="font-extrabold text-base font-heading">For Your Kitchen</h3>
                <p class="text-xs text-rose-100">Flour, Rice, Cooking Oils & Spices</p>
                <span class="inline-block text-[10px] font-extrabold text-gold-400 group-hover:translate-x-1 transition-transform">Shop Essentials →</span>
            </a>

            <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-5 rounded-3xl hover:shadow-xl transition-all space-y-2 relative overflow-hidden group no-underline">
                <div class="text-amber-400 text-2xl font-bold"><i class="fas fa-broom"></i></div>
                <h3 class="font-extrabold text-base font-heading">For Your Home</h3>
                <p class="text-xs text-slate-300">Detergents, Soaps & Cleaners</p>
                <span class="inline-block text-[10px] font-extrabold text-amber-400 group-hover:translate-x-1 transition-transform">Shop Cleaning →</span>
            </a>

            <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="bg-gradient-to-br from-brand-800 to-brand-950 text-white p-5 rounded-3xl hover:shadow-xl transition-all space-y-2 relative overflow-hidden group no-underline">
                <div class="text-gold-400 text-2xl font-bold"><i class="fas fa-pump-soap"></i></div>
                <h3 class="font-extrabold text-base font-heading">Personal Care</h3>
                <p class="text-xs text-rose-100">Shampoos, Soaps & Dental</p>
                <span class="inline-block text-[10px] font-extrabold text-gold-400 group-hover:translate-x-1 transition-transform">Shop Personal →</span>
            </a>

            <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="bg-gradient-to-br from-amber-700 to-amber-900 text-white p-5 rounded-3xl hover:shadow-xl transition-all space-y-2 relative overflow-hidden group no-underline">
                <div class="text-gold-300 text-2xl font-bold"><i class="fas fa-mug-hot"></i></div>
                <h3 class="font-extrabold text-base font-heading">Teatime & Snacks</h3>
                <p class="text-xs text-amber-100">Tapal, Lipton, Sooper Biscuits</p>
                <span class="inline-block text-[10px] font-extrabold text-gold-300 group-hover:translate-x-1 transition-transform">Shop Teatime →</span>
            </a>
        </div>
    </section>

    <!-- 9. WHY CHOOSE AL-MEHRAN & FAQ ACCORDION -->
    <section class="max-w-7xl mx-auto px-4 space-y-8">
        <div class="text-center max-w-xl mx-auto space-y-1">
            <span class="text-brand-800 font-extrabold text-xs uppercase tracking-wider">Trust & Quality</span>
            <h2 class="text-xl md:text-3xl font-extrabold text-slate-900 font-heading">Why Choose AL-MEHRAN?</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                <i class="fas fa-shield-alt text-brand-800 text-2xl"></i>
                <h4 class="font-extrabold text-sm text-slate-900 font-heading">100% Original Products</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Directly sourced from authorized distributors in Pakistan.</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                <i class="fas fa-truck-fast text-gold-600 text-2xl"></i>
                <h4 class="font-extrabold text-sm text-slate-900 font-heading">Express Local Delivery</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Fast home delivery across Akbarabad, Main Bazar & Batkhela.</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                <i class="fas fa-money-bill-wave text-emerald-600 text-2xl"></i>
                <h4 class="font-extrabold text-sm text-slate-900 font-heading">Cash on Delivery</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Inspect your order at your doorstep before paying cash.</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                <i class="fas fa-headset text-blue-600 text-2xl"></i>
                <h4 class="font-extrabold text-sm text-slate-900 font-heading">Dedicated Support</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Quick support and direct order assistance via WhatsApp.</p>
            </div>
        </div>

        <!-- FAQ SECTION -->
        <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-card space-y-4 max-w-3xl mx-auto">
            <h3 class="text-center font-extrabold text-lg text-slate-900 font-heading mb-4">Frequently Asked Questions</h3>
            <div class="space-y-2 text-xs">
                <details class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer">
                    <summary class="font-bold text-slate-800">What are the delivery charges in Batkhela?</summary>
                    <p class="mt-2 text-slate-600 leading-relaxed">Standard delivery is Rs. 120, and all orders above Rs. 10,000 qualify for FREE Local Delivery.</p>
                </details>
                <details class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer">
                    <summary class="font-bold text-slate-800">How do I place an order via WhatsApp?</summary>
                    <p class="mt-2 text-slate-600 leading-relaxed">Simply click the "Order via WhatsApp" button on any product or from your cart to message our store team directly.</p>
                </details>
                <details class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer">
                    <summary class="font-bold text-slate-800">Can I pay with Cash on Delivery (COD)?</summary>
                    <p class="mt-2 text-slate-600 leading-relaxed">Yes! Cash on Delivery is active for all neighborhoods and surrounding areas in Batkhela.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- 10. PROMOTIONAL YELLOW BANNER STRIP -->
    <section class="max-w-7xl mx-auto px-4">
        <div class="bg-gradient-to-r from-amber-500 via-gold-500 to-amber-600 rounded-3xl p-6 md:p-10 text-slate-950 shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2 text-center md:text-left">
                <span class="bg-slate-950 text-gold-400 font-black text-xs px-3.5 py-1 rounded-full uppercase tracking-wider">
                    <i class="fas fa-location-dot mr-1"></i> Serving Batkhela
                </span>
                <h3 class="text-2xl md:text-4xl font-extrabold tracking-tight font-heading">
                    Your Supermarket, Right In Your Pocket.
                </h3>
                <p class="text-slate-900 text-xs md:text-sm font-medium max-w-xl leading-relaxed">
                    Skip the market rush at Main Bazar. Order online or via WhatsApp and receive genuine grocery staples directly at your house.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <a 
                    href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>"
                    class="bg-slate-950 hover:bg-slate-900 text-white font-extrabold px-6 py-3.5 rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider text-center no-underline"
                >
                    Start Shopping Now
                </a>
                <a 
                    href="https://maps.app.goo.gl/m82Dg1duN3ePx47S8"
                    target="_blank"
                    rel="noreferrer"
                    class="bg-white/90 hover:bg-white text-slate-950 font-bold px-5 py-3.5 rounded-2xl transition-all text-xs text-center border border-slate-300 no-underline"
                >
                    <i class="fas fa-map-pin text-brand-800 mr-1"></i> View Store Location
                </a>
            </div>
        </div>
    </section>

</div>

<?php
get_footer();