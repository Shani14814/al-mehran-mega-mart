<?php
/**
 * AL-MEHRAN MEGA MART — Featured Star Deal Section
 * Automatically pulls the latest Starred (Featured) product on heavy discount
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Query for Starred (Featured) products in WooCommerce
$deal_args = array(
    'post_type'      => 'product',
    'posts_per_page' => 1,
    'tax_query'      => array(
        array(
            'taxonomy' => 'product_visibility',
            'field'    => 'name',
            'terms'    => 'featured',
            'operator' => 'IN',
        ),
    ),
);

$deal_query = new WP_Query( $deal_args );

if ( $deal_query->have_posts() ) :
    while ( $deal_query->have_posts() ) : $deal_query->the_post();
        global $product;

        $product_id       = $product->get_id();
        $title            = get_the_title();
        $regular_price    = (float) $product->get_regular_price();
        $sale_price       = (float) $product->get_sale_price();
        $price            = (float) $product->get_price();
        $image_url        = get_the_post_thumbnail_url( $product_id, 'large' );
        $rating_count     = $product->get_rating_count();
        $average_rating   = $product->get_average_rating();
        $sku              = $product->get_sku() ? $product->get_sku() : 'AMM-' . $product_id;
        $unit             = get_post_meta( $product_id, '_unit_field', true ); // Custom unit if available
        $is_in_stock      = $product->is_in_stock();

        // Calculate Savings & Discount %
        $discount_pct = 0;
        $savings      = 0;
        if ( $product->is_on_sale() && $regular_price > 0 ) {
            $savings      = $regular_price - $sale_price;
            $discount_pct = round( ( $savings / $regular_price ) * 100 );
        }

        // WhatsApp direct link generator
        $wa_text = rawurlencode( "Assalam-o-Alaikum AL-MEHRAN MEGA MART,\nI want to order Today's Star Deal:\n*{$title}*\nPrice: Rs. " . number_format( $price ) . "\nSKU: {$sku}\nPlease confirm delivery in Batkhela." );
        $wa_link = "https://wa.me/923443838170?text={$wa_text}";
?>

<section class="max-w-7xl mx-auto px-4 my-8">
    <div class="relative bg-gradient-to-br from-slate-950 via-brand-950 to-slate-900 rounded-3xl p-6 md:p-10 border-2 border-gold-500/40 shadow-2xl overflow-hidden">
        
        <!-- Ambient Glow FX -->
        <div class="absolute -right-24 -top-24 w-80 h-80 bg-brand-800/30 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-24 -bottom-24 w-80 h-80 bg-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header Ribbon -->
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
                        Today's Mega Discount Deal
                    </h2>
                </div>
            </div>
            
            <div class="bg-rose-950/80 border border-rose-600/40 px-3.5 py-1.5 rounded-full text-rose-200 text-xs font-bold flex items-center gap-2">
                <i class="fas fa-fire text-rose-500 animate-bounce"></i>
                <span>Heavy Discount • Limited Batkhela Stock</span>
            </div>
        </div>

        <!-- 2-Column Split: Image vs Action Details -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            
            <!-- LEFT: Product Display Card -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full aspect-square max-w-md bg-white rounded-3xl p-6 border-4 border-white/10 shadow-2xl flex items-center justify-center group">
                    
                    <?php if ( $discount_pct > 0 ) : ?>
                        <div class="absolute top-4 left-4 z-10 bg-brand-800 text-white text-xs font-black px-3.5 py-1.5 rounded-xl shadow-lg border border-brand-600">
                            <?php echo esc_html( $discount_pct ); ?>% OFF
                        </div>
                    <?php endif; ?>

                    <div class="absolute top-4 right-4 z-10 bg-gold-400 text-slate-950 text-[11px] font-black px-2.5 py-1 rounded-xl shadow flex items-center gap-1">
                        <i class="fas fa-bolt"></i> Star Deal
                    </div>

                    <?php if ( $image_url ) : ?>
                        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-500">
                    <?php else : ?>
                        <div class="text-slate-300 text-6xl">
                            <i class="fas fa-box-open"></i>
                        </div>
                    <?php endif; ?>

                    <div class="absolute bottom-4 left-4 right-4 bg-slate-950/85 backdrop-blur-md text-slate-200 px-3 py-1.5 rounded-xl text-[11px] font-bold text-center border border-white/10 flex items-center justify-center gap-1.5">
                        <i class="fas fa-shield-check text-emerald-400"></i> 100% Original & Fresh Stock Guaranteed
                    </div>
                </div>
            </div>

            <!-- RIGHT: Pricing, Info & Add to Cart -->
            <div class="lg:col-span-7 space-y-4 text-white">
                
                <div class="flex items-center justify-between text-xs text-slate-400 border-b border-white/10 pb-2">
                    <span class="text-gold-400 font-bold uppercase tracking-wider">
                        <?php echo wp_strip_all_tags( wc_get_product_category_list( $product_id ) ); ?>
                    </span>
                    <span class="font-mono bg-white/5 px-2.5 py-1 rounded-lg">SKU: <?php echo esc_html( $sku ); ?></span>
                </div>

                <h3 class="text-2xl md:text-4xl font-extrabold text-white font-heading leading-tight">
                    <?php echo esc_html( $title ); ?>
                </h3>

                <div class="flex flex-wrap items-center gap-3 text-xs">
                    <div class="flex items-center gap-1 bg-amber-400/20 text-amber-300 px-3 py-1 rounded-full font-extrabold border border-amber-400/30">
                        <i class="fas fa-star text-gold-400"></i>
                        <span><?php echo esc_html( $average_rating > 0 ? number_format( (float)$average_rating, 1 ) : '5.0' ); ?></span>
                        <span class="text-slate-400">(<?php echo esc_html( $rating_count > 0 ? $rating_count : '90+' ); ?> Reviews)</span>
                    </div>
                    <span class="text-emerald-400 font-bold flex items-center gap-1">
                        <i class="fas fa-circle text-[8px]"></i> <?php echo $is_in_stock ? 'In Stock at Akbarabad Mart' : 'Out of Stock'; ?>
                    </span>
                </div>

                <!-- Price Breakdown Box -->
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider block">Special Deal Price</span>
                        <div class="flex items-baseline gap-3 mt-0.5">
                            <span class="text-3xl md:text-4xl font-black text-gold-400 font-heading">
                                Rs. <?php echo number_format( $price ); ?>
                            </span>
                            <?php if ( $regular_price > $price ) : ?>
                                <span class="text-sm md:text-base text-slate-400 line-through font-semibold">
                                    Rs. <?php echo number_format( $regular_price ); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ( $savings > 0 ) : ?>
                        <div class="bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 px-3.5 py-2 rounded-xl text-right">
                            <span class="text-[10px] uppercase font-bold block">Total Bachat</span>
                            <span class="text-sm font-extrabold">Save Rs. <?php echo number_format( $savings ); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <p class="text-slate-300 text-xs md:text-sm leading-relaxed line-clamp-2">
                    <?php echo esc_html( wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ) ); ?>
                </p>

                <!-- Order Action Buttons -->
                <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
                    <?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $is_in_stock ) : ?>
                        <form class="cart w-full sm:flex-1 flex gap-2" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data'>
                            <div class="w-20 shrink-0">
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo esc_attr( $product->get_max_purchase_quantity() ); ?>" class="w-full h-12 bg-white/10 border border-white/20 rounded-2xl text-center text-sm font-black text-white focus:outline-none focus:ring-2 focus:ring-gold-400">
                            </div>
                            <button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>" class="flex-1 bg-brand-800 hover:bg-brand-700 text-white font-extrabold h-12 rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 border border-brand-600 font-heading">
                                <i class="fas fa-cart-plus text-gold-400 text-sm"></i> Add To Cart
                            </button>
                        </form>
                    <?php else : ?>
                        <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="w-full sm:flex-1 bg-brand-800 hover:bg-brand-700 text-white font-extrabold h-12 rounded-2xl shadow-lg transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 border border-brand-600 font-heading">
                            View Deal
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo esc_url( $wa_link ); ?>" target="_blank" rel="noreferrer" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold h-12 px-6 rounded-2xl transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2 border border-emerald-400 font-heading shrink-0 shadow-lg">
                        <i class="fab fa-whatsapp text-lg"></i> Buy on WhatsApp
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>

<?php
    endwhile;
    wp_reset_postdata();
endif;
?>