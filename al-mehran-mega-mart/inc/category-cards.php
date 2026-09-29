<?php
/**
 * AL-MEHRAN MEGA MART - Dynamic Category Cards Module
 * File: inc/category-cards.php
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Category Slug ke mutabiq default realistic background images ki mapping.
 * Future me koi nayi category add karni ho toh sirf yahan slug aur image link add karna hoga.
 */
function amm_get_category_fallback_image($slug) {
    $category_images = array(
        'baby-care'         => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?w=400&q=80',
        'bakery-snacks'     => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&q=80',
        'bbq'               => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400&q=80',
        'beverages'         => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=400&q=80',
        'biscuits'          => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&q=80',
        'biscuits-snacks'   => 'https://images.unsplash.com/photo-1590080875515-8a3a8dc5735e?w=400&q=80',
        'bread'             => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=400&q=80',
        'burger'            => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80',
        'burgers'           => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80',
        'dairy'             => 'https://images.unsplash.com/photo-1528750997573-59b89d56f4f7?w=400&q=80',
        'frozen-foods'      => 'https://images.unsplash.com/photo-1584278860047-22db9ff82bed?w=400&q=80',
        'grocery'           => 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=400&q=80',
        'personal-care'     => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=400&q=80',
    );

    return isset($category_images[$slug]) ? $category_images[$slug] : 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=400&q=80';
}

/**
 * Render Function: Shop by Category Section
 */
function amm_render_shop_by_category_section() {
    $categories = get_terms(array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
        'exclude'    => array(get_option('default_product_cat')),
    ));

    if (empty($categories) || is_wp_error($categories)) {
        return;
    }
    ?>
    <style>
        .amm-category-carousel-wrapper {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding: 10px 5px 20px 5px;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
        .amm-category-carousel-wrapper::-webkit-scrollbar {
            height: 6px;
        }
        .amm-category-carousel-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .amm-category-card {
            flex: 0 0 140px;
            height: 160px;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            padding: 15px 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            background-size: cover;
            background-position: center;
        }
        .amm-category-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .amm-category-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.1) 0%, rgba(15, 23, 42, 0.75) 100%);
            z-index: 1;
        }
        .amm-category-content {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 100%;
        }
        .amm-category-title {
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 3px 0;
            text-shadow: 0 1px 3px rgba(0,0,0,0.6);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .amm-category-count {
            color: #e2e8f0;
            font-size: 11px;
            font-weight: 500;
            margin: 0;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        }
    </style>

    <div class="amm-category-carousel-wrapper">
        <?php foreach ($categories as $cat) : 
            $thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
            $image_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : '';
            
            if (!$image_url) {
                $image_url = amm_get_category_fallback_image($cat->slug);
            }
            $cat_link = get_term_link($cat);
        ?>
            <a href="<?php echo esc_url($cat_link); ?>" class="amm-category-card" style="background-image: url('<?php echo esc_url($image_url); ?>');">
                <div class="amm-category-overlay"></div>
                <div class="amm-category-content">
                    <h4 class="amm-category-title"><?php echo esc_html($cat->name); ?></h4>
                    <p class="amm-category-count"><?php echo esc_html($cat->count); ?> Items</p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
}