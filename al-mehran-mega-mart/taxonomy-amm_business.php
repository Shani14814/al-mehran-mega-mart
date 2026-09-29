<?php
/**
 * AL-MEHRAN MEGA MART - Business Archive Template
 * File: taxonomy-amm_business.php
 * Matches Master HTML Demo 1:1 with Real WooCommerce Integration
 */

get_header();

$current_term  = get_queried_object();
$business_slug = ($current_term && isset($current_term->slug)) ? $current_term->slug : '';
$business_name = ($current_term && isset($current_term->name)) ? $current_term->name : 'AL-MEHRAN Store';

// Customizer Dynamic Banners per Business
$archive_banner_img = '';
if ($business_slug === 'al-mehran-mega-mart') {
    $archive_banner_img = get_theme_mod('amm_mart_banner_img', '');
} elseif ($business_slug === 'al-mehran-bakers') {
    $archive_banner_img = get_theme_mod('amm_bakers_banner_img', '');
} elseif ($business_slug === 'al-mehran-restaurant') {
    $archive_banner_img = get_theme_mod('amm_restaurant_banner_img', '');
}
?>

<style>
/* =========================================================
   AL-MEHRAN BUSINESS PAGE PRODUCT CARD & BUTTON SYSTEM
========================================================= */
.woocommerce-cart-action .button,
.woocommerce-cart-action a.button,
.woocommerce-cart-action .add_to_cart_button {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 70px !important;
    height: 32px !important;
    padding: 0 10px !important;
    background: #881337 !important;
    color: #ffffff !important;
    border: 0 !important;
    border-radius: 10px !important;
    font-size: 9px !important;
    font-weight: 900 !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    box-shadow: 0 3px 8px rgba(136, 19, 55, 0.18) !important;
    transition: background-color 0.2s ease, transform 0.2s ease !important;
}

.woocommerce-cart-action .button:hover,
.woocommerce-cart-action a.button:hover,
.woocommerce-cart-action .add_to_cart_button:hover {
    background: #4c0519 !important;
    color: #ffffff !important;
    transform: translateY(-1px) !important;
}

.woocommerce-cart-action .button::before,
.woocommerce-cart-action a.button::before,
.woocommerce-cart-action .add_to_cart_button::before {
    content: "\f07a";
    font-family: "Font Awesome 6 Free", FontAwesome, sans-serif;
    font-weight: 900;
    font-size: 8px;
    margin-right: 4px;
}

.woocommerce-cart-action .added_to_cart {
    display: none !important;
}
</style>

<main class="max-w-7xl mx-auto px-4 py-8 space-y-6">

    <!-- BREADCRUMB -->
    <div class="text-xs text-slate-500 flex items-center gap-2">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-brand-800 transition-colors">Home</a>
        <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
        <span>Businesses</span>
        <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
        <span class="font-extrabold text-brand-800"><?php echo esc_html($business_name); ?></span>
    </div>

    <?php if (!empty($archive_banner_img)) : ?>
        <!-- PROMOTIONAL BANNER -->
        <section class="rounded-3xl overflow-hidden shadow-lg border border-slate-200/80">
            <img src="<?php echo esc_url($archive_banner_img); ?>" alt="<?php echo esc_attr($business_name); ?> Banner" class="w-full h-auto object-cover max-h-[320px] rounded-3xl" />
        </section>
    <?php endif; ?>

    <!-- BUSINESS HERO HEADER -->
    <section class="bg-gradient-to-r from-brand-950 via-brand-900 to-slate-900 text-white p-6 md:p-8 rounded-3xl shadow-xl flex flex-wrap justify-between items-center gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 bg-gold-500/20 text-gold-300 border border-gold-500/30 px-3 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">
                <i class="fas fa-store text-gold-400"></i> AL-MEHRAN BATKHELA
            </div>
            <h1 class="text-2xl md:text-4xl font-extrabold text-white tracking-tight"><?php echo esc_html($business_name); ?></h1>
            <p class="text-xs md:text-sm text-slate-300 max-w-xl leading-relaxed">
                Authentic items from <?php echo esc_html($business_name); ?>. Fresh preparation, verified quality, and fast Cash on Delivery in Batkhela.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="https://wa.me/923443838170" target="_blank" rel="noreferrer" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold px-5 py-3 rounded-2xl text-xs flex items-center gap-2 transition-all shadow-md">
                <i class="fab fa-whatsapp text-base"></i> Order On WhatsApp
            </a>
        </div>
    </section>

    <!-- CATALOG HEADER -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-card flex justify-between items-center">
        <div>
            <h2 class="font-extrabold text-base text-slate-900">Available Menu & Items</h2>
            <p class="text-xs text-slate-500">Showing verified products available for local delivery</p>
        </div>
        <span class="text-xs font-bold bg-slate-100 text-slate-700 px-3 py-1.5 rounded-xl">
            <i class="fas fa-truck-fast text-emerald-600 mr-1"></i> Cash on Delivery
        </span>
    </div>

    <!-- PRODUCTS GRID (MASTER DEMO MATCHING) -->
    <?php if (have_posts()) : ?>
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
            <?php while (have_posts()) : the_post(); global $product; ?>
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-card hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group relative">
                    
                    <!-- BADGES -->
                    <div class="absolute top-2.5 left-2.5 z-10 flex flex-col gap-1">
                        <?php if ($product->is_on_sale()) : ?>
                            <span class="bg-brand-800 text-white font-black text-[10px] px-2 py-0.5 rounded-md shadow">
                                SALE
                            </span>
                        <?php endif; ?>
                        <?php if ($product->is_featured()) : ?>
                            <span class="bg-amber-500 text-slate-950 font-black text-[10px] px-2 py-0.5 rounded-md shadow">
                                Popular
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- PRODUCT IMAGE -->
                    <a href="<?php the_permalink(); ?>" class="bg-slate-50 p-4 relative overflow-hidden aspect-square flex items-center justify-center">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium', array('class' => 'max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300')); ?>
                        <?php else : ?>
                            <img src="https://placehold.co/400x400/881337/ffffff?text=AL-MEHRAN" alt="<?php the_title_attribute(); ?>" class="max-h-full max-w-full object-contain" />
                        <?php endif; ?>
                    </a>

                    <!-- DETAILS -->
                    <div class="p-3.5 flex-1 flex flex-col justify-between space-y-3">
                        <div class="space-y-1">
                            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                                <?php echo esc_html($business_name); ?>
                            </div>
                            <h3 class="font-bold text-xs md:text-sm text-slate-800 line-clamp-2 hover:text-brand-800 transition-colors leading-snug">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                        </div>

                        <!-- PRICE & ADD BUTTON -->
                        <div class="pt-2 border-t border-slate-100 flex items-end justify-between gap-2">
                            <div>
                                <div class="text-sm md:text-base font-extrabold text-brand-800">
                                    <?php echo $product->get_price_html(); ?>
                                </div>
                            </div>

                            <div class="woocommerce-cart-action">
                                <?php woocommerce_template_loop_add_to_cart(); ?>
                            </div>
                        </div>
                    </div>

                </div>
            <?php endwhile; ?>
        </div>

        <!-- PAGINATION -->
        <nav class="amm-pagination flex flex-wrap items-center justify-center gap-1.5 md:gap-2 pt-8 pb-4" aria-label="Business Products Pagination">
            <?php
            $is_mobile = wp_is_mobile();
            echo paginate_links(array(
                'prev_text' => '<i class="fas fa-chevron-left text-xs"></i> <span>Prev</span>',
                'next_text' => '<span>Next</span> <i class="fas fa-chevron-right text-xs"></i>',
                'type'      => 'plain',
                'end_size'  => $is_mobile ? 1 : 2,
                'mid_size'  => $is_mobile ? 1 : 2,
            ));
            ?>
        </nav>

    <?php else : ?>
        <div class="bg-white p-12 rounded-3xl border border-slate-200 text-center space-y-4 shadow-card">
            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-400 text-2xl">
                <i class="fas fa-store"></i>
            </div>
            <h3 class="font-extrabold text-slate-800 text-lg">No Products Found</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto leading-relaxed">
                Products for <?php echo esc_html($business_name); ?> will appear here once assigned in the WordPress backend.
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block bg-brand-800 text-white text-xs font-extrabold px-6 py-3 rounded-2xl shadow-md">
                Return to Homepage
            </a>
        </div>
    <?php endif; ?>

</main>

<?php
get_footer();