<?php
/**
 * Custom Product Type: Restaurant Item for Al Mehran Restaurant
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. Register New Product Type Class
add_action('init', 'almehran_register_restaurant_product_type');
function almehran_register_restaurant_product_type() {
    if ( ! class_exists('WC_Product') ) {
        return;
    }

    if ( ! class_exists('WC_Product_Restaurant') ) {
        class WC_Product_Restaurant extends WC_Product {
            public function get_type() {
                return 'restaurant';
            }
        }
    }
}

// 2. Add 'Restaurant Item' to Product Data Dropdown
add_filter('product_type_selector', 'almehran_add_restaurant_product_type');
function almehran_add_restaurant_product_type($types) {
    $types['restaurant'] = __('Restaurant Item', 'almehran');
    return $types;
}

// 3. Add Custom Tab in Product Data Meta Box
add_filter('woocommerce_product_data_tabs', 'almehran_restaurant_product_tab');
function almehran_restaurant_product_tab($tabs) {
    $tabs['restaurant_options'] = array(
        'label'    => __('Restaurant Options', 'almehran'),
        'target'   => 'restaurant_product_data',
        'class'    => array('show_if_restaurant', 'show_if_simple'),
        'priority' => 21,
    );
    return $tabs;
}

// 4. Show/Hide Relevant Tabs via JS for 'restaurant' type
add_action('admin_footer', 'almehran_restaurant_custom_js');
function almehran_restaurant_custom_js() {
    if ('product' !== get_post_type()) {
        return;
    }
    ?>
    <script type='text/javascript'>
        jQuery(document).ready(function($) {
            $('.options_group.pricing').addClass('show_if_restaurant');
            $('select#product-type').change(function() {
                if ($(this).val() === 'restaurant') {
                    $('.show_if_restaurant').show();
                    $('.general_options').show();
                }
            }).change();
        });
    </script>
    <?php
}

// 5. Fields inside 'Restaurant Options' Tab
add_action('woocommerce_product_data_panels', 'almehran_restaurant_options_product_tab_content');
function almehran_restaurant_options_product_tab_content() {
    ?>
    <div id='restaurant_product_data' class='panel woocommerce_options_panel show_if_restaurant show_if_simple'>
        <div class="options_group">
            <p class="form-field" style="padding-left: 12px; margin-bottom: 5px;">
                <strong style="color: #800020; font-size: 13px;"><?php _e('Portion & Serving Sizes (e.g. Small 500 ya Medium 900)', 'almehran'); ?></strong>
            </p>
            <?php
            woocommerce_wp_textarea_input(array(
                'id'          => '_restaurant_portions',
                'label'       => __('Portions with Price', 'almehran'),
                'placeholder' => "Small 500\nMedium 900\nLarge 1300",
                'desc_tip'    => 'true',
                'description' => __('Enter format: Name Price (e.g. Small 500)', 'almehran'),
                'rows'        => 5
            ));
            ?>
        </div>

        <div class="options_group">
            <p class="form-field" style="padding-left: 12px; margin-bottom: 5px;">
                <strong style="color: #800020; font-size: 13px;"><?php _e('Add-ons & Extras (e.g. Cold Drink 150 ya Cheezie 300)', 'almehran'); ?></strong>
            </p>
            <?php
            woocommerce_wp_textarea_input(array(
                'id'          => '_restaurant_addons',
                'label'       => __('Add-ons with Price', 'almehran'),
                'placeholder' => "Cold Drink 150\nCheezie 300",
                'desc_tip'    => 'true',
                'description' => __('Enter format: Name Price (e.g. Cold Drink 150)', 'almehran'),
                'rows'        => 5
            ));
            ?>
        </div>
    </div>
    <?php
}

// 6. Save Custom Fields Meta Data
add_action('woocommerce_process_product_meta', 'almehran_save_restaurant_options');
function almehran_save_restaurant_options($post_id) {
    if (isset($_POST['_restaurant_portions'])) {
        update_post_meta($post_id, '_restaurant_portions', sanitize_textarea_field($_POST['_restaurant_portions']));
    }
    if (isset($_POST['_restaurant_addons'])) {
        update_post_meta($post_id, '_restaurant_addons', sanitize_textarea_field($_POST['_restaurant_addons']));
    }
}

// 7. Add Selected Addons and Size to Cart Item Data
add_filter('woocommerce_add_cart_item_data', 'almehran_add_restaurant_addons_to_cart', 20, 3);
function almehran_add_restaurant_addons_to_cart($cart_item_data, $product_id, $variation_id) {
    $extra_price = 0;
    $custom_options = array();

    // Size / Portion
    if (!empty($_POST['almehran_selected_portion'])) {
        $raw_portion = sanitize_text_field($_POST['almehran_selected_portion']);
        $parts = explode('|', $raw_portion);
        $size_name = trim($parts[0]);
        $size_price = isset($parts[1]) ? floatval(preg_replace('/[^0-9.]/', '', $parts[1])) : 0;

        $custom_options['Size'] = $size_name . ($size_price > 0 ? ' (Rs. ' . number_format($size_price) . ')' : '');
        if ($size_price > 0) {
            $cart_item_data['almehran_custom_base_price'] = $size_price;
        }
    }

    // Add-ons
    if (!empty($_POST['almehran_selected_addons']) && is_array($_POST['almehran_selected_addons'])) {
        $addon_names = array();
        foreach ($_POST['almehran_selected_addons'] as $raw_addon) {
            $parts = explode('|', sanitize_text_field($raw_addon));
            $addon_name = trim($parts[0]);
            $addon_price = isset($parts[1]) ? floatval(preg_replace('/[^0-9.]/', '', $parts[1])) : 0;

            $addon_names[] = $addon_name . ' (+Rs. ' . number_format($addon_price) . ')';
            $extra_price += $addon_price;
        }
        if (!empty($addon_names)) {
            $custom_options['Add-ons'] = implode(', ', $addon_names);
        }
    }

    if (!empty($custom_options)) {
        $cart_item_data['almehran_restaurant_data'] = $custom_options;
        $cart_item_data['almehran_extra_price']     = $extra_price;
        $cart_item_data['unique_key']               = md5(microtime() . rand());
    }

    return $cart_item_data;
}

// 8. Calculate Cart Item Price Based on Selected Options
add_action('woocommerce_before_calculate_totals', 'almehran_calculate_restaurant_cart_price', 99, 1);
function almehran_calculate_restaurant_cart_price($cart) {
    if (is_admin() && !defined('DOING_AJAX')) {
        return;
    }

    foreach ($cart->get_cart() as $cart_item) {
        $extra_price = isset($cart_item['almehran_extra_price']) ? floatval($cart_item['almehran_extra_price']) : 0;

        if (isset($cart_item['almehran_custom_base_price'])) {
            $base_price = floatval($cart_item['almehran_custom_base_price']);
            $final_unit_price = $base_price + $extra_price;
            $cart_item['data']->set_price($final_unit_price);
        } elseif ($extra_price > 0) {
            $base_price = floatval($cart_item['data']->get_price());
            $cart_item['data']->set_price($base_price + $extra_price);
        }
    }
}

// 9. Display Custom Options in Cart & Checkout
add_filter('woocommerce_get_item_data', 'almehran_render_restaurant_cart_item_data', 20, 2);
function almehran_render_restaurant_cart_item_data($item_data, $cart_item) {
    if (isset($cart_item['almehran_restaurant_data'])) {
        foreach ($cart_item['almehran_restaurant_data'] as $key => $value) {
            $item_data[] = array(
                'key'     => esc_html($key),
                'value'   => esc_html($value),
                'display' => '',
            );
        }
    }
    return $item_data;
}

// 10. Save Custom Options to Final Order Meta (Admin & Invoice)
add_action('woocommerce_checkout_create_order_line_item', 'almehran_save_restaurant_order_line_item_meta', 20, 4);
function almehran_save_restaurant_order_line_item_meta($item, $cart_item_key, $values, $order) {
    if (isset($values['almehran_restaurant_data'])) {
        foreach ($values['almehran_restaurant_data'] as $key => $value) {
            $item->add_meta_data($key, $value, true);
        }
    }
}