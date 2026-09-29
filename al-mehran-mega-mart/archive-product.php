<?php
/**
 * AL-MEHRAN MEGA MART - Shop / Category Archive Template
 * File: woocommerce/archive-product.php
 * Master Reference: Matches Master HTML Demo ShopView Exactly
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="max-w-7xl mx-auto px-4 py-8 space-y-6">
    
    <!-- 1. BREADCRUMB -->
    <div class="text-xs text-slate-500 flex items-center gap-2" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-brand-800 text-inherit no-underline">Home</a>
        <i class="fas fa-chevron-right text-[9px] text-slate-300"></i>
        <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="hover:text-brand-800 text-inherit no-underline font-bold text-slate-800">Shop Catalog</a>
        <?php if (is_product_category()) : ?>
            <i class="fas fa-chevron-right text-[9px] text-slate-300"></i>
            <span class="font-bold text-brand-800"><?php single_term_title(); ?></span>
        <?php endif; ?>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- 2. SIDEBAR FILTERS (DESKTOP) -->
        <div class="hidden lg:block w-64 space-y-6 shrink-0">
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-card space-y-6">
                
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h3 class="font-extrabold text-slate-900 text-sm uppercase tracking-wider font-heading">
                        Filters
                    </h3>
                    <a href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>" class="text-[11px] font-bold text-brand-800 hover:underline no-underline">
                        Reset All
                    </a>
                </div>

                <!-- CATEGORIES FILTER -->
                <div class="space-y-2">
                    <h4 class="font-bold text-xs text-slate-800 uppercase tracking-wider font-heading">Categories</h4>
                    <div class="space-y-1 max-h-[420px] overflow-y-auto pr-1">
                        <a 
                            href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>"
                            class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold flex items-center justify-between transition-all no-underline <?php echo (!is_product_category()) ? 'bg-brand-800 text-white font-bold shadow-sm' : 'text-slate-600 hover:bg-slate-100'; ?>"
                        >
                            <span class="flex items-center gap-2">
                                <i class="fas fa-border-all text-xs <?php echo (!is_product_category()) ? 'text-gold-400' : 'text-slate-400'; ?>"></i>
                                All Products
                            </span>
                        </a>

                        <?php
                        $product_categories = get_terms(array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => false,
                            'exclude'    => get_option('default_product_cat'),
                        ));

                        if (!empty($product_categories) && !is_wp_error($product_categories)) {
                            foreach ($product_categories as $cat) {
                                $is_active = is_product_category($cat->slug);
                                ?>
                                <a 
                                    href="<?php echo esc_url(get_term_link($cat)); ?>"
                                    class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold flex items-center justify-between transition-all no-underline <?php echo $is_active ? 'bg-brand-800 text-white font-bold shadow-sm' : 'text-slate-600 hover:bg-slate-100'; ?>"
                                >
                                    <span class="flex items-center gap-2 truncate">
                                        <i class="fas fa-layer-group text-xs <?php echo $is_active ? 'text-gold-400' : 'text-slate-400'; ?>"></i>
                                        <?php echo esc_html($cat->name); ?>
                                    </span>
                                    <span class="text-[10px] opacity-75">(<?php echo esc_html($cat->count); ?>)</span>
                                </a>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>

                <!-- PRICE RANGE FILTER -->
                <div class="space-y-2 border-t border-slate-100 pt-4">
                    <h4 class="font-bold text-slate-800 uppercase tracking-wider text-xs font-heading">Price Filter</h4>
                    <form method="get" action="<?php echo esc_url(get_pagenum_link(1)); ?>" class="space-y-2">
                        <?php if (isset($_GET['s'])) : ?>
                            <input type="hidden" name="s" value="<?php echo esc_attr(wp_unslash($_GET['s'])); ?>">
                        <?php endif; ?>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" placeholder="Min" value="<?php echo isset($_GET['min_price']) ? esc_attr($_GET['min_price']) : ''; ?>" class="w-1/2 p-2 border border-slate-300 rounded-xl text-xs outline-none">
                            <input type="number" name="max_price" placeholder="Max" value="<?php echo isset($_GET['max_price']) ? esc_attr($_GET['max_price']) : ''; ?>" class="w-1/2 p-2 border border-slate-300 rounded-xl text-xs outline-none">
                        </div>
                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2 rounded-xl transition-colors cursor-pointer">Apply Filter</button>
                    </form>
                </div>

            </div>
        </div>

        <!-- 3. PRODUCT CATALOG MAIN PANEL -->
        <div class="flex-1 space-y-6">
            
            <!-- TOP CONTROLS -->
            <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-card flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h1 class="font-extrabold text-lg text-slate-900 font-heading">
                        <?php
                        if (is_product_category()) {
                            single_term_title();
                        } elseif (is_search()) {
                            echo 'Search Results for "' . esc_html(get_search_query()) . '"';
                        } else {
                            echo 'All Grocery Products';
                        }
                        ?>
                    </h1>
                    <p class="text-xs text-slate-500">
                        <?php
                        global $wp_query;
                        echo 'Showing ' . esc_html($wp_query->found_posts) . ' items available at AL-MEHRAN Batkhela';
                        ?>
                    </p>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <!-- MOBILE FILTER BUTTON -->
                    <button 
                        type="button"
                        id="amm-open-shop-filters"
                        class="lg:hidden bg-slate-100 hover:bg-slate-200 text-slate-800 px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 cursor-pointer"
                    >
                        <i class="fas fa-sliders text-brand-800"></i> Filters
                    </button>

                    <!-- SORTING DROPDOWN -->
                    <div class="flex items-center gap-2 flex-1 sm:flex-initial">
                        <label class="text-xs font-bold text-slate-600 whitespace-nowrap">Sort:</label>
                        <form class="woocommerce-ordering" method="get">
                            <select name="orderby" class="bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-brand-800 focus:outline-none w-full sm:w-auto" aria-label="Shop order" onchange="this.form.submit()">
                                <option value="menu_order" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'menu_order'); ?>>Default sorting</option>
                                <option value="popularity" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'popularity'); ?>>Sort by popularity</option>
                                <option value="rating" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'rating'); ?>>Sort by average rating</option>
                                <option value="date" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'date'); ?>>Sort by latest</option>
                                <option value="price" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'price'); ?>>Sort by price: low to high</option>
                                <option value="price-desc" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', 'price-desc'); ?>>Sort by price: high to low</option>
                            </select>
                            <input type="hidden" name="paged" value="1" />
                            <?php wc_query_string_form_fields( null, array( 'orderby', 'submit', 'paged', 'product-page' ) ); ?>
                        </form>
                    </div>
                </div>
            </div>

            <!-- PRODUCT GRID -->
            <?php if (have_posts()) : ?>
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-3 md:gap-5">
                    <?php
                    while (have_posts()) : the_post();
                        global $product;
                        
                        if (!is_a($product, 'WC_Product')) {
                            $product = wc_get_product(get_the_ID());
                        }

                        $price = $product->get_price_html();
                        $image_url = wp_get_attachment_image_url($product->get_image_id(), 'medium');
                        if (!$image_url) {
                            $image_url = 'https://placehold.co/400x400/881337/ffffff?text=AL-MEHRAN+MART';
                        }

                        // Clean Plain-Text Category Extraction (No Raw HTML Links)
                        $terms = get_the_terms($product->get_id(), 'product_cat');
                        $cat_name = 'Grocery Item';
                        if (!empty($terms) && !is_wp_error($terms)) {
                            $cat_name = $terms[0]->name;
                        }
                        ?>
                        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-card hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group relative">
                            
                            <!-- SALE BADGE -->
                            <?php if ($product->is_on_sale()) : ?>
                                <span class="absolute top-2.5 left-2.5 z-10 bg-brand-800 text-white font-black text-[10px] px-2 py-0.5 rounded-md shadow">
                                    SALE
                                </span>
                            <?php endif; ?>

                            <!-- PRODUCT IMAGE -->
                            <a href="<?php the_permalink(); ?>" class="bg-slate-50 p-4 relative cursor-pointer overflow-hidden aspect-square flex items-center justify-center block">
                                <img 
                                    src="<?php echo esc_url($image_url); ?>" 
                                    alt="<?php the_title_attribute(); ?>"
                                    class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300"
                                    loading="lazy"
                                />
                            </a>

                            <!-- DETAILS -->
                            <div class="p-3.5 flex-1 flex flex-col justify-between space-y-3">
                                <div class="space-y-1">
                                    <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider truncate">
                                        <?php echo esc_html($cat_name); ?>
                                    </div>
                                    <h3 class="font-bold text-xs md:text-sm text-slate-800 line-clamp-2 hover:text-brand-800 leading-snug font-heading">
                                        <a href="<?php the_permalink(); ?>" class="text-inherit no-underline"><?php the_title(); ?></a>
                                    </h3>
                                </div>

                                <!-- PRICE & ADD BUTTON -->
                                <div class="pt-2 border-t border-slate-100 flex items-end justify-between gap-2">
                                    <div>
                                        <div class="text-sm md:text-base font-extrabold text-brand-800">
                                            <?php echo wp_kses_post($price); ?>
                                        </div>
                                    </div>

                                    <a 
                                        href="<?php echo esc_url($product->add_to_cart_url()); ?>"
                                        data-quantity="1"
                                        class="bg-brand-800 hover:bg-brand-900 active:scale-95 text-white font-extrabold text-xs px-3 py-2 rounded-xl transition-all flex items-center gap-1 shadow-sm no-underline"
                                    >
                                        <i class="fas fa-cart-plus"></i> Add
                                    </a>
                                </div>
                            </div>

                        </div>
                        <?php
                    endwhile;
                    ?>
                </div>

                <!-- PAGINATION -->
                <nav class="amm-pagination flex flex-wrap items-center justify-center gap-1.5 md:gap-2 pt-8 pb-4" aria-label="Product Catalog Pagination">
                    <?php
                    $is_mobile = wp_is_mobile();
                    echo paginate_links(array(
                        'base'         => esc_url_raw(str_replace(999999999, '%#%', remove_query_arg('add-to-cart', get_pagenum_link(999999999, false)))),
                        'format'       => '',
                        'current'      => max(1, get_query_var('paged')),
                        'total'        => $wp_query->max_num_pages,
                        'prev_text'    => '<i class="fas fa-chevron-left text-xs"></i> <span>Prev</span>',
                        'next_text'    => '<span>Next</span> <i class="fas fa-chevron-right text-xs"></i>',
                        'type'         => 'plain',
                        'end_size'     => $is_mobile ? 1 : 2,
                        'mid_size'     => $is_mobile ? 1 : 2,
                    ));
                    ?>
                </nav>

            <?php else : ?>
                <!-- EMPTY STATE -->
                <div class="bg-white p-12 rounded-3xl border border-slate-200 text-center space-y-4 shadow-card">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-400 text-2xl">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="font-extrabold text-slate-800 text-lg font-heading">No Products Found</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto leading-relaxed">
                        We couldn't find any grocery products matching your filters or search term in Batkhela Mart. Try resetting filters.
                    </p>
                    <a 
                        href="<?php echo function_exists('wc_get_page_permalink') ? esc_url(wc_get_page_permalink('shop')) : esc_url(home_url('/shop')); ?>"
                        class="inline-block bg-brand-800 text-white text-xs font-extrabold px-5 py-2.5 rounded-xl shadow-md no-underline"
                    >
                        Reset All Filters
                    </a>
                </div>
            <?php endif; ?>

        </div>

    </div>
</div>

<!-- MOBILE FILTER DRAWER -->
<div id="amm-mobile-filters-drawer" class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm hidden flex justify-end">
    <div class="bg-white w-4/5 max-w-xs h-full p-6 space-y-6 overflow-y-auto">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 class="font-extrabold text-sm uppercase text-slate-900 font-heading">Filters</h3>
            <button type="button" id="amm-close-shop-filters" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <div class="space-y-2">
            <h4 class="font-bold text-xs uppercase text-slate-800 font-heading">Categories</h4>
            <div class="space-y-1">
                <?php
                if (!empty($product_categories) && !is_wp_error($product_categories)) {
                    foreach ($product_categories as $cat) {
                        ?>
                        <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="block px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100 no-underline">
                            <?php echo esc_html($cat->name); ?> (<?php echo esc_html($cat->count); ?>)
                        </a>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const openBtn = document.getElementById('amm-open-shop-filters');
    const closeBtn = document.getElementById('amm-close-shop-filters');
    const drawer = document.getElementById('amm-mobile-filters-drawer');

    if (openBtn && drawer) {
        openBtn.addEventListener('click', () => drawer.classList.remove('hidden'));
    }
    if (closeBtn && drawer) {
        closeBtn.addEventListener('click', () => drawer.classList.add('hidden'));
    }
    if (drawer) {
        drawer.addEventListener('click', (e) => {
            if (e.target === drawer) drawer.classList.add('hidden');
        });
    }
});
</script>

<?php
get_footer();