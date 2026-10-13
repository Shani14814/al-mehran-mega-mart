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
function amm_get_category_fallback_image($slug = '', $name = '') {
    $category_images = array(
        // Cosmetics & Beauty
        'cosmetics'                    => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=500',
        'makeup'                       => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=500',
        'skin-care'                    => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&q=80&w=500',
        'skincare'                     => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&q=80&w=500',
        'personal-care'                => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&q=80&w=500',
        
        // Perfume & Fragrances
        'perfume'                      => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&q=80&w=500',
        'fragrance'                    => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&q=80&w=500',
        'body-spray'                   => 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&q=80&w=500',
        
        // Soaps & Bath
        'beauty-soap'                  => 'https://images.unsplash.com/photo-1600857544200-b2f666a9a2ec?auto=format&fit=crop&q=80&w=500',
        'lifebuoy-care'                => 'https://images.unsplash.com/photo-1600857544200-b2f666a9a2ec?auto=format&fit=crop&q=80&w=500',
        
        // Hair Care & Grooming
        'hair-care-shampoo'            => 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?auto=format&fit=crop&q=80&w=500',
        'sunsilk-shempoo'              => 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?auto=format&fit=crop&q=80&w=500',
        'hair-clippers-trimmers'       => 'https://images.unsplash.com/photo-1621607512214-68297480165e?auto=format&fit=crop&q=80&w=500',
        
        // Mobile & Tech
        'mobiles-phone-accesries'      => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&q=80&w=500',
        
        // Kitchen & Dining
        'kitchen-appliances'           => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&q=80&w=500',
        'water-bottles-kitchen-dining' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&q=80&w=500',
        
        // Baby Care & Foods
        'baby-care'                    => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&q=80&w=500',
        'baby-food-baby-cereals'       => 'https://images.unsplash.com/photo-1584365685547-9a5fb6f3a70c?auto=format&fit=crop&q=80&w=500',
        'cerlac'                       => 'https://images.unsplash.com/photo-1584365685547-9a5fb6f3a70c?auto=format&fit=crop&q=80&w=500',
        
        // Dairy & Beverages
        'dairy-milk'                   => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&q=80&w=500',
        'lactogrow-milk'               => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&q=80&w=500',
        'dairy'                        => 'https://images.unsplash.com/photo-1528750997573-59b89d56f4f7?auto=format&fit=crop&q=80&w=500',
        'drinks'                       => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&q=80&w=500',
        'beverages'                    => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&q=80&w=500',
        'tea-coffee'                   => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&q=80&w=500',
        
        // Food, Bakery, Snacks
        'bakery-snacks'                => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&q=80&w=500',
        'biscuits'                     => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&q=80&w=500',
        'biscuits-snacks'              => 'https://images.unsplash.com/photo-1590080875515-8a3a8dc5735e?auto=format&fit=crop&q=80&w=500',
        'bread'                        => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&q=80&w=500',
        'fast-food'                    => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&q=80&w=500',
        'burgers-sandwiches'           => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&q=80&w=500',
        'burger'                       => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&q=80&w=500',
        'burgers'                      => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&q=80&w=500',
        'pizza'                        => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&q=80&w=500',
        'bbq'                          => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&q=80&w=500',
        'cakes'                        => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&q=80&w=500',
        'pastries'                     => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&q=80&w=500',
        'sweets'                       => 'https://images.unsplash.com/photo-1582293041079-7814c2f12063?auto=format&fit=crop&q=80&w=500',
        'chocolates'                   => 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&fit=crop&q=80&w=500',
        'chocolate'                    => 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&fit=crop&q=80&w=500',
        'cadbury'                      => 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&fit=crop&q=80&w=500',
        'cadbury-dairy-milk'           => 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&fit=crop&q=80&w=500',
        'custard-jelly'                => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&q=80&w=500',
        'instant-noodles'              => 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&q=80&w=500',
        'ketchup-mayonnaise-sauce'     => 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?auto=format&fit=crop&q=80&w=500',
        'sauces-condiments'            => 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?auto=format&fit=crop&q=80&w=500',
        'frozen-foods'                 => 'https://images.unsplash.com/photo-1584278860047-22db9ff82bed?auto=format&fit=crop&q=80&w=500',
        
        // Cooking & Staples
        'cooking-oil-ghee'             => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&q=80&w=500',
        'rice-biryani'                 => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&q=80&w=500',
        'rice-flour-pulses'            => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&q=80&w=500',
        'spices-condiments'            => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&q=80&w=500',
        
        // Cleaning
        'household-cleaning'           => 'https://images.unsplash.com/photo-1585421514738-01798e348b17?auto=format&fit=crop&q=80&w=500',
        'home-cleaning'                => 'https://images.unsplash.com/photo-1585421514738-01798e348b17?auto=format&fit=crop&q=80&w=500',
        
        // Medical & Health
        'health-personal-care'         => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&q=80&w=500',
        'medical-supplies-%e2%86%92-nebulizers' => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&q=80&w=500',
        
        // Toys & General Mart
        'toys'                         => 'https://images.unsplash.com/photo-1558060370-d644479cb6f7?auto=format&fit=crop&q=80&w=500',
        'genral-itams'                 => 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&q=80&w=500',
        'grocery'                      => 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&q=80&w=500',
    );

    // 1. Direct Slug Match
    if (!empty($slug) && isset($category_images[$slug])) {
        return $category_images[$slug];
    }

    // 2. Intelligent Keyword & Semantic Match on Slug + Name
    $str = strtolower(urldecode($slug . ' ' . $name));

    if (preg_match('/(cerlac|cereal|baby-food|baby food)/i', $str)) {
        return 'https://images.unsplash.com/photo-1584365685547-9a5fb6f3a70c?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(baby|infant|toddler|diaper)/i', $str)) {
        return 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(biryani)/i', $str)) {
        return 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(rice|flour|pulse|daal|atta|grain)/i', $str)) {
        return 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(shampoo|shempoo|sunsilk|hair)/i', $str)) {
        return 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(trimmer|clipper|grooming|shaver|razor)/i', $str)) {
        return 'https://images.unsplash.com/photo-1621607512214-68297480165e?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(body-spray|body spray|bodyspray|deodorant)/i', $str)) {
        return 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(perfume|fragrance|attar|scent|cologne|oud)/i', $str)) {
        return 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(soap|lifebuoy|handwash)/i', $str)) {
        return 'https://images.unsplash.com/photo-1600857544200-b2f666a9a2ec?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(cosmetic|makeup|beauty|skincare|skin|lipstick|lotion|face)/i', $str)) {
        return 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(medical|nebulizer|pharma|health|medicine)/i', $str)) {
        return 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(personal-care|personal care)/i', $str)) {
        return 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(mobile|phone|accesr|accessory|accessories|gadget|headphone|earphone|cable|charger|electronic)/i', $str)) {
        return 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(appliance|kettle|blender|juicer|toaster|microwave)/i', $str)) {
        return 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(water-bottle|bottle|dining|crockery|cutlery|flask|glassware)/i', $str)) {
        return 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(clean|cleaning|household|detergent|surf|wash|harpic|mop)/i', $str)) {
        return 'https://images.unsplash.com/photo-1585421514738-01798e348b17?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(chocolate|chocolates|cadbury|cocoa)/i', $str)) {
        return 'https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(milk|dairy|lactogrow|cheese|yogurt|butter)/i', $str)) {
        return 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(drink|beverage|juice|soda|cola|pepsi)/i', $str)) {
        return 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(tea|coffee|chai)/i', $str)) {
        return 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(burger|sandwich|fast-food|fast food|shawarma|wrap)/i', $str)) {
        return 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(pizza)/i', $str)) {
        return 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(bbq|grill|tikka|kebab|roast)/i', $str)) {
        return 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(biscuit|cookie|snack|chips|wafer|nimko)/i', $str)) {
        return 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(bread|bun|rusk|loaf)/i', $str)) {
        return 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(cake|pastry|pastries|cupcake|bakery)/i', $str)) {
        return 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(noodle|noodles|maggi)/i', $str)) {
        return 'https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(custard|jelly|pudding)/i', $str)) {
        return 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(sweet|sweets|mithai|halwa|dessert)/i', $str)) {
        return 'https://images.unsplash.com/photo-1582293041079-7814c2f12063?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(oil|ghee|canola|olive)/i', $str)) {
        return 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(spice|spices|masala|condiment|sauce)/i', $str)) {
        return 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&q=80&w=500';
    }
    if (preg_match('/(toy|game|play|doll)/i', $str)) {
        return 'https://images.unsplash.com/photo-1558060370-d644479cb6f7?auto=format&fit=crop&q=80&w=500';
    }

    // Default neutral modern supermarket / store image
    return 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&q=80&w=500';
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
                $image_url = amm_get_category_fallback_image($cat->slug, $cat->name);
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