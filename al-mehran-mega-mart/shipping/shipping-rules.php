<?php
/**
 * AL-MEHRAN MEGA MART - Dedicated Multi-Hub Shipping Rules & Rates Module
 * Hubs: Batkhela & Dargai (Malakand, KPK)
 * File: shipping/shipping-rules.php
 */

if (!defined('ABSPATH')) {
    exit;
}

/* =========================================================
   1. CONFIGURATION (MULTI-HUB & RATES)
========================================================= */
function amm_get_shipping_config() {
    return array(
        // Store Hubs Locations
        'hubs' => array(
            'batkhela' => array(
                'name' => 'Batkhela Hub',
                'lat'  => 34.6156,
                'lng'  => 71.9723,
            ),
            'dargai' => array(
                'name' => 'Dargai Hub',
                'lat'  => 34.5065,
                'lng'  => 71.9056,
            ),
        ),

        // Thresholds
        'local_radius_km'           => 15,      // Local delivery distance limit (per nearest hub)
        'free_delivery_min_amount'  => 10000,   // Free delivery minimum spend
        'heavy_order_min_weight'    => 10,      // Heavy weight limit (KG)

        // Rates (Within 15 KM Radius of Nearest Hub)
        'rate_local_standard'       => 200,     // Normal order under 10000 Rs
        'rate_local_free'           => 0,       // Spend >= 10000 Rs & Weight <= 10 KG
        'rate_local_heavy'          => 250,     // Spend >= 10000 Rs but Weight > 10 KG OR heavy items

        // Rates (Outside 15 KM Radius - Long Distance)
        'rate_far_qualified'        => 250,     // Spend >= 10000 Rs & Weight <= 10 KG
        'rate_far_standard'         => 350,     // Normal order under 10000 Rs
        'rate_far_heavy'            => 450,     // Heavy weight order > 10 KG
    );
}

/* =========================================================
   2. CHECKOUT GEOLOCATION UI & AUTO-DETECT
========================================================= */
add_action('woocommerce_before_checkout_billing_form', 'amm_render_shipping_geolocation_field');
function amm_render_shipping_geolocation_field() {
    ?>
    <div class="amm-gps-delivery-box" style="margin-bottom: 20px; padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div>
                <strong style="font-size: 13px; color: #0f172a; display: block;">Exact Delivery Calculation (Nearest Hub - Batkhela / Dargai 15km)</strong>
                <span id="amm-gps-status" style="font-size: 11px; color: #64748b;">Click below for automatic nearest-branch accurate delivery rates.</span>
            </div>
            <button type="button" id="amm-get-location-btn" style="background: #881337; color: #ffffff; border: 0; padding: 8px 14px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                <i class="fas fa-location-crosshairs"></i> Detect My Location
            </button>
        </div>
        <input type="hidden" name="amm_customer_lat" id="amm_customer_lat" value="" />
        <input type="hidden" name="amm_customer_lng" id="amm_customer_lng" value="" />
    </div>

    <script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        var btn = document.getElementById('amm-get-location-btn');
        var status = document.getElementById('amm-gps-status');

        if (btn) {
            btn.addEventListener('click', function() {
                if (navigator.geolocation) {
                    status.innerText = "Detecting your accurate location...";
                    btn.disabled = true;
                    navigator.geolocation.getCurrentPosition(function(position) {
                        var lat = position.coords.latitude;
                        var lng = position.coords.longitude;

                        document.getElementById('amm_customer_lat').value = lat;
                        document.getElementById('amm_customer_lng').value = lng;

                        jQuery.ajax({
                            type: 'POST',
                            url: wc_checkout_params.ajax_url,
                            data: {
                                action: 'amm_save_customer_coords',
                                lat: lat,
                                lng: lng
                            },
                            success: function(response) {
                                if (response.success) {
                                    status.innerText = "Location verified: " + response.data.distance + " KM from " + response.data.hub_name + ".";
                                    jQuery('body').trigger('update_checkout');
                                } else {
                                    status.innerText = "Could not calculate distance accurately.";
                                }
                                btn.disabled = false;
                            }
                        });
                    }, function(error) {
                        status.innerText = "Could not fetch GPS. Standard local rates applied.";
                        btn.disabled = false;
                    });
                } else {
                    status.innerText = "Geolocation not supported by browser.";
                }
            });
        }
    });
    </script>
    <?php
}

/* =========================================================
   3. AJAX NEAREST HUB & DISTANCE CALCULATOR
========================================================= */
add_action('wp_ajax_amm_save_customer_coords', 'amm_handle_customer_coords');
add_action('wp_ajax_nopriv_amm_save_customer_coords', 'amm_handle_customer_coords');
function amm_handle_customer_coords() {
    if ( ! function_exists('WC') || ! WC() || ! isset(WC()->session) ) {
        wp_send_json_error(
            array(
                'message' => 'WooCommerce session is unavailable.',
            ),
            503
        );
    }

    $cfg = amm_get_shipping_config();
    $lat = isset($_POST['lat']) ? floatval($_POST['lat']) : 0;
    $lng = isset($_POST['lng']) ? floatval($_POST['lng']) : 0;

    $nearest_distance = 0;
    $nearest_hub_key  = 'batkhela';
    $nearest_hub_name = 'Batkhela Hub';

    if ($lat && $lng) {
        $earth_radius = 6371; // In KM
        $shortest = PHP_INT_MAX;

        foreach ($cfg['hubs'] as $key => $hub) {
            $dLat = deg2rad($lat - $hub['lat']);
            $dLon = deg2rad($lng - $hub['lng']);
            $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($hub['lat'])) * cos(deg2rad($lat)) * sin($dLon / 2) * sin($dLon / 2);
            $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
            $dist = $earth_radius * $c;

            if ($dist < $shortest) {
                $shortest = $dist;
                $nearest_hub_key  = $key;
                $nearest_hub_name = $hub['name'];
            }
        }

        $nearest_distance = round($shortest, 1);
    }

    if ( isset(WC()->session) ) {
        WC()->session->set('amm_customer_distance', $nearest_distance);
        WC()->session->set('amm_assigned_hub_key', $nearest_hub_key);
        WC()->session->set('amm_assigned_hub_name', $nearest_hub_name);
    }

    wp_send_json_success(array(
        'distance' => $nearest_distance,
        'hub_key'  => $nearest_hub_key,
        'hub_name' => $nearest_hub_name,
    ));
}

/* =========================================================
   4. DYNAMIC SHIPPING CALCULATION CORE
========================================================= */
add_filter('woocommerce_package_rates', 'amm_apply_modular_shipping_rates', 10, 2);
function amm_apply_modular_shipping_rates($rates, $package) {
    if (is_admin() && !defined('DOING_AJAX')) {
        return $rates;
    }

    if (
        ! function_exists('WC')
        || ! WC()
        || ! isset(WC()->cart)
        || ! WC()->cart instanceof WC_Cart
    ) {
        return $rates;
    }

    $cfg           = amm_get_shipping_config();
    $cart_subtotal = WC()->cart->get_displayed_subtotal();
    $total_weight  = WC()->cart->get_cart_contents_weight(); // In KG
    $distance      = WC()->session ? WC()->session->get('amm_customer_distance', 0) : 0;
    $hub_name      = WC()->session ? WC()->session->get('amm_assigned_hub_name', 'Batkhela Hub') : 'Batkhela Hub';

    $is_within_local = ($distance > 0 && $distance <= $cfg['local_radius_km']) || ($distance === 0);

    foreach ($rates as $rate_key => $rate) {
        if ('flat_rate' === $rate->method_id) {

            // SCENARIO 1: WITHIN LOCAL RADIUS (<= 15 KM of Nearest Hub)
            if ($is_within_local) {
                if ($cart_subtotal >= $cfg['free_delivery_min_amount'] && $total_weight <= $cfg['heavy_order_min_weight']) {
                    $rates[$rate_key]->label = 'Free Local Delivery (' . esc_html($hub_name) . ' 15km)';
                    $rates[$rate_key]->cost  = $cfg['rate_local_free'];
                } elseif ($total_weight > $cfg['heavy_order_min_weight']) {
                    $rates[$rate_key]->label = 'Heavy Order Delivery Fee (>10kg - ' . esc_html($hub_name) . ')';
                    $rates[$rate_key]->cost  = $cfg['rate_local_heavy'];
                } else {
                    $rates[$rate_key]->label = 'Standard Local Delivery (' . esc_html($hub_name) . ' 15km)';
                    $rates[$rate_key]->cost  = $cfg['rate_local_standard'];
                }
            }
            // SCENARIO 2: OUTSIDE LOCAL RADIUS (> 15 KM of Nearest Hub)
            else {
                if ($cart_subtotal >= $cfg['free_delivery_min_amount'] && $total_weight <= $cfg['heavy_order_min_weight']) {
                    $rates[$rate_key]->label = 'Long Distance Delivery (>15km from ' . esc_html($hub_name) . ')';
                    $rates[$rate_key]->cost  = $cfg['rate_far_qualified'];
                } elseif ($total_weight > $cfg['heavy_order_min_weight']) {
                    $rates[$rate_key]->label = 'Heavy Long Distance Delivery (>15km & >10kg)';
                    $rates[$rate_key]->cost  = $cfg['rate_far_heavy'];
                } else {
                    $rates[$rate_key]->label = 'Standard Distance Delivery (>15km from ' . esc_html($hub_name) . ')';
                    $rates[$rate_key]->cost  = $cfg['rate_far_standard'];
                }
            }

            $rates[$rate_key]->taxes = array();
        }
    }

    return $rates;
}

/* =========================================================
   5. BACKEND ORDER ASSIGNMENT & ADMIN DISPLAY
========================================================= */
// Save Assigned Hub to Order Meta
add_action('woocommerce_checkout_create_order', 'amm_save_assigned_hub_to_order_meta', 20, 2);
function amm_save_assigned_hub_to_order_meta($order, $data) {
    $hub_name = (function_exists('WC') && WC() && isset(WC()->session))
        ? WC()->session->get('amm_assigned_hub_name', 'Batkhela Hub')
        : 'Batkhela Hub';

    $distance = (function_exists('WC') && WC() && isset(WC()->session))
        ? WC()->session->get('amm_customer_distance', 0)
        : 0;

    $order->update_meta_data('_amm_fulfillment_hub', sanitize_text_field($hub_name));
    $order->update_meta_data('_amm_fulfillment_distance', sanitize_text_field($distance . ' KM'));
}

// Show Assigned Hub in Admin Order Details Screen
add_action('woocommerce_admin_order_data_after_billing_address', 'amm_display_hub_in_admin_order', 10, 1);
function amm_display_hub_in_admin_order($order) {
    $hub      = $order->get_meta('_amm_fulfillment_hub');
    $distance = $order->get_meta('_amm_fulfillment_distance');

    if ($hub) {
        $color = (strpos(strtolower($hub), 'dargai') !== false) ? '#0284c7' : '#881337';
        echo '<div style="margin-top: 15px; padding: 10px; border-radius: 8px; background: #f8fafc; border: 1px solid #cbd5e1;">';
        echo '<strong style="display:block; font-size: 11px; text-transform: uppercase; color: #64748b;">Fulfillment Branch:</strong>';
        echo '<span style="display:inline-block; margin-top: 4px; padding: 4px 10px; border-radius: 6px; font-weight: 800; color: #fff; background:' . esc_attr($color) . ';">' . esc_html($hub) . '</span>';
        if ($distance) {
            echo '<span style="display:block; font-size: 11px; color: #334155; margin-top: 5px;">Distance: <strong>' . esc_html($distance) . '</strong></span>';
        }
        echo '</div>';
    }
}