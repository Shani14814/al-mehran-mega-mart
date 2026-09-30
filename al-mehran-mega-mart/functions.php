<?php
/**
 * AL-MEHRAN MEGA MART - Theme Functions
 * File: functions.php
 */

if (!defined('ABSPATH')) {
    exit;
}

/* =========================================================
   AL-MEHRAN WOOCOMMERCE COMPATIBILITY LAYER
   ========================================================= */

$amm_wc_compatibility_file = get_template_directory() . '/inc/woocommerce-compatibility.php';

if (file_exists($amm_wc_compatibility_file)) {
    require_once $amm_wc_compatibility_file;
}

/* =========================================================
   1. THEME SETUP
========================================================= */

function amm_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo', array(
        'height'      => 120,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        )
    );

    /*
     * WordPress Managed Menus
     */
    register_nav_menus(
        array(
            'amm_primary_menu' => __(
                'AL-MEHRAN Primary Menu',
                'al-mehran'
            ),
            'primary' => __(
                'Primary Menu',
                'al-mehran'
            ),
            'footer' => __(
                'Footer Menu',
                'al-mehran'
            ),
        )
    );
}

add_action(
    'after_setup_theme',
    'amm_theme_setup'
);

/* =========================================================
   2. ENQUEUE STYLE
========================================================= */

function amm_enqueue_scripts() {
    wp_enqueue_style(
        'amm-style',
        get_stylesheet_uri(),
        array(),
        time()
    );
}

add_action(
    'wp_enqueue_scripts',
    'amm_enqueue_scripts'
);

/**
 * Force Premium Polished UI for WooCommerce Order Received / Thank You Page
 */
add_action('wp_head', 'amm_thankyou_custom_inline_css');
function amm_thankyou_custom_inline_css() {
    if (
        function_exists('is_checkout')
        && function_exists('is_wc_endpoint_url')
        && is_checkout()
        && is_wc_endpoint_url('order-received')
    ) {
        ?>
        <style type="text/css">
            /* Thank You Page Container */
            .woocommerce-order {
                max-width: 920px !important;
                margin: 40px auto 70px auto !important;
                padding: 0 15px !important;
                font-family: inherit !important;
            }

            /* Success Header Banner */
            p.woocommerce-notice.woocommerce-notice--success.woocommerce-thankyou-order-received {
                font-size: 18px !important;
                font-weight: 700 !important;
                color: #065f46 !important;
                background: #ecfdf5 !important;
                border: 1px solid #a7f3d0 !important;
                border-left: 6px solid #10b981 !important;
                padding: 18px 24px !important;
                border-radius: 8px !important;
                margin-bottom: 25px !important;
                box-shadow: 0 2px 5px rgba(0,0,0,0.02) !important;
            }

            /* Order Meta Cards Grid */
            ul.woocommerce-order-overview.woocommerce-thankyou-order-details {
                display: grid !important;
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)) !important;
                gap: 15px !important;
                background: #ffffff !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 12px !important;
                padding: 20px !important;
                list-style: none !important;
                margin: 0 0 35px 0 !important;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03) !important;
            }

            ul.woocommerce-order-overview li {
                border-right: 1px solid #f1f5f9 !important;
                padding: 6px 14px !important;
                margin: 0 !important;
                font-size: 12px !important;
                color: #64748b !important;
                text-transform: uppercase !important;
                letter-spacing: 0.6px !important;
                line-height: 1.4 !important;
            }

            ul.woocommerce-order-overview li:last-child {
                border-right: none !important;
            }

            ul.woocommerce-order-overview li strong {
                display: block !important;
                font-size: 16px !important;
                color: #0f172a !important;
                font-weight: 700 !important;
                margin-top: 6px !important;
                text-transform: none !important;
                letter-spacing: 0 !important;
            }

            /* Section Headings */
            .woocommerce-order h2,
            .woocommerce-order .woocommerce-order-details__title,
            .woocommerce-order .woocommerce-column__title {
                font-size: 19px !important;
                font-weight: 700 !important;
                color: #0f172a !important;
                margin: 35px 0 16px 0 !important;
                padding-bottom: 10px !important;
                border-bottom: 2px solid #f1f5f9 !important;
                display: block !important;
            }

            /* Order Details Table */
            .woocommerce-order table.woocommerce-table--order-details {
                width: 100% !important;
                border-collapse: separate !important;
                border-spacing: 0 !important;
                background: #ffffff !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 12px !important;
                overflow: hidden !important;
                margin-bottom: 35px !important;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03) !important;
            }

            .woocommerce-order table.woocommerce-table--order-details th,
            .woocommerce-order table.woocommerce-table--order-details td {
                padding: 16px 20px !important;
                font-size: 14px !important;
                border-bottom: 1px solid #f1f5f9 !important;
            }

            .woocommerce-order table.woocommerce-table--order-details thead th {
                background: #f8fafc !important;
                color: #475569 !important;
                font-weight: 700 !important;
                text-transform: uppercase !important;
                font-size: 12px !important;
                letter-spacing: 0.5px !important;
            }

            .woocommerce-order table.woocommerce-table--order-details tbody td.woocommerce-table__product-name {
                color: #1e293b !important;
                font-weight: 600 !important;
            }

            .woocommerce-order table.woocommerce-table--order-details tfoot th {
                background: #fafbfc !important;
                color: #475569 !important;
                font-weight: 600 !important;
                border-top: 1px solid #e2e8f0 !important;
            }

            .woocommerce-order table.woocommerce-table--order-details tfoot td {
                background: #fafbfc !important;
                color: #0f172a !important;
                font-weight: 700 !important;
                border-top: 1px solid #e2e8f0 !important;
            }

            /* Billing Address Card */
            .woocommerce-order .woocommerce-customer-details address {
                background: #ffffff !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 12px !important;
                padding: 22px 24px !important;
                font-style: normal !important;
                line-height: 1.8 !important;
                color: #334155 !important;
                font-size: 14px !important;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03) !important;
            }

            @media (max-width: 768px) {
                ul.woocommerce-order-overview.woocommerce-thankyou-order-details {
                    grid-template-columns: 1fr 1fr !important;
                }
                ul.woocommerce-order-overview li {
                    border-right: none !important;
                    border-bottom: 1px solid #f1f5f9 !important;
                    padding-bottom: 10px !important;
                }
            }
        </style>
        <?php
    }
}

/* =========================================================
   3. REGISTER BUSINESS TAXONOMY
========================================================= */

function amm_register_business_taxonomy() {

    $labels = array(
        'name'          => 'Businesses',
        'singular_name' => 'Business',
        'menu_name'     => 'Businesses',
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array(
            'slug' => 'business',
        ),
        'show_in_rest'      => true,
    );

    register_taxonomy(
        'amm_business',
        array('product'),
        $args
    );
}

add_action(
    'init',
    'amm_register_business_taxonomy'
);

/* =========================================================
   4. SAFE CUSTOMIZER REGISTER
========================================================= */

function amm_register_customizer_promotions($wp_customize) {

    $wp_customize->add_section(
        'amm_promotions_section',
        array(
            'title'       => __('AL-MEHRAN Banners & Promos', 'al-mehran'),
            'priority'    => 20,
            'description' => __('Manage promotional banners for AL-MEHRAN MEGA MART.', 'al-mehran'),
        )
    );

    /* HOMEPAGE BANNER IMAGE */
    $wp_customize->add_setting(
        'amm_home_banner_img',
        array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'amm_home_banner_img',
            array(
                'label'    => __('Homepage Hero/Promo Banner', 'al-mehran'),
                'section'  => 'amm_promotions_section',
                'settings' => 'amm_home_banner_img',
            )
        )
    );

    /* HOMEPAGE BANNER LINK */
    $wp_customize->add_setting(
        'amm_home_banner_link',
        array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'amm_home_banner_link',
        array(
            'label'    => __('Homepage Banner Link URL', 'al-mehran'),
            'section'  => 'amm_promotions_section',
            'type'     => 'url',
        )
    );

    /* MEGA MART ARCHIVE BANNER */
    $wp_customize->add_setting(
        'amm_mart_banner_img',
        array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'amm_mart_banner_img',
            array(
                'label'    => __('Mega Mart Archive Banner', 'al-mehran'),
                'section'  => 'amm_promotions_section',
                'settings' => 'amm_mart_banner_img',
            )
        )
    );

    /* BAKERS ARCHIVE BANNER */
    $wp_customize->add_setting(
        'amm_bakers_banner_img',
        array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'amm_bakers_banner_img',
            array(
                'label'    => __('Bakers Archive Banner', 'al-mehran'),
                'section'  => 'amm_promotions_section',
                'settings' => 'amm_bakers_banner_img',
            )
        )
    );

    /* RESTAURANT ARCHIVE BANNER */
    $wp_customize->add_setting(
        'amm_restaurant_banner_img',
        array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'amm_restaurant_banner_img',
            array(
                'label'    => __('Restaurant Archive Banner', 'al-mehran'),
                'section'  => 'amm_promotions_section',
                'settings' => 'amm_restaurant_banner_img',
            )
        )
    );
}

add_action('customize_register', 'amm_register_customizer_promotions');

function amm_business_customizer_settings($wp_customize) {
    $wp_customize->add_section('amm_business_section', array(
        'title'       => __('Choose Your Store Images', 'almehran-mega-mart'),
        'priority'    => 35,
        'description' => __('Upload background images for Mart, Bakers, and Restaurant cards.', 'almehran-mega-mart'),
    ));

    $wp_customize->add_setting('amm_mart_bg_img', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_mart_bg_img', array(
        'label'    => __('Al-Mehran Mega Mart Background Image', 'almehran-mega-mart'),
        'section'  => 'amm_business_section',
        'settings' => 'amm_mart_bg_img',
    )));

    $wp_customize->add_setting('amm_bakers_bg_img', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_bakers_bg_img', array(
        'label'    => __('Al-Mehran Bakers Background Image', 'almehran-mega-mart'),
        'section'  => 'amm_business_section',
        'settings' => 'amm_bakers_bg_img',
    )));

    $wp_customize->add_setting('amm_restaurant_bg_img', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_restaurant_bg_img', array(
        'label'    => __('Al-Mehran Restaurant Background Image', 'almehran-mega-mart'),
        'section'  => 'amm_business_section',
        'settings' => 'amm_restaurant_bg_img',
    )));
}
add_action('customize_register', 'amm_business_customizer_settings');

/**
 * AL-MEHRAN - Dedicated Homepage Top Slider Customizer Section
 */
function amm_force_register_top_slider_customizer($wp_customize) {
    $wp_customize->add_section('amm_homepage_slider_section', array(
        'title'       => 'Homepage Top Slider',
        'priority'    => 21,
        'description' => 'Upload up to 4 banner slides for the top homepage carousel. (Recommended size: 1200x450px)',
    ));

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("amm_slide_{$i}_img", array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "amm_slide_{$i}_img", array(
            'label'    => "Slide {$i} Image",
            'section'  => 'amm_homepage_slider_section',
            'settings' => "amm_slide_{$i}_img",
            'priority' => ($i * 2) - 1,
        )));

        $wp_customize->add_setting("amm_slide_{$i}_link", array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("amm_slide_{$i}_link", array(
            'label'    => "Slide {$i} Target Link (Optional)",
            'section'  => 'amm_homepage_slider_section',
            'settings' => "amm_slide_{$i}_link",
            'priority' => ($i * 2),
        ));
    }
}
add_action('customize_register', 'amm_force_register_top_slider_customizer', 99);

/* =========================================================
   5. PAYMENT GATEWAYS (JAZZCASH & EASYPAISA)
========================================================= */

function almehran_init_custom_payment_gateways() {
    if (!class_exists('WC_Payment_Gateway')) {
        return;
    }

    /* -----------------------------------------------------
       A. JAZZCASH GATEWAY CLASS
    ----------------------------------------------------- */
    class WC_Gateway_Almehran_Jazzcash extends WC_Payment_Gateway {

        public function __construct() {
            $this->id                 = 'almehran_jazzcash';
            $this->has_fields         = false;
            $this->method_title       = 'JazzCash (Manual Transfer)';
            $this->method_description = 'Customer transfers payment manually via JazzCash mobile account.';

            $this->init_form_fields();
            $this->init_settings();

            $this->title        = $this->get_option('title', 'JazzCash');
            $this->icon         = $this->get_option('icon_url', 'https://almehrangroup.com/wp-content/uploads/2026/08/jazzcash-logo.png.png');
            $this->description  = $this->get_option('description');
            $this->instructions = $this->get_option('instructions');
            $this->account_name = $this->get_option('account_name', 'Zeeshan Ali');
            $this->account_no   = $this->get_option('account_no', '03351938991');

            add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
            add_action('woocommerce_thankyou_' . $this->id, array($this, 'thankyou_page'));
            add_action('woocommerce_email_before_order_table', array($this, 'email_instructions'), 10, 3);
        }

        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Enable/Disable',
                    'type'    => 'checkbox',
                    'label'   => 'Enable JazzCash Payment Gateway',
                    'default' => 'yes'
                ),
                'title' => array(
                    'title'       => 'Title',
                    'type'        => 'text',
                    'description' => 'Title displayed to customer at checkout.',
                    'default'     => 'JazzCash',
                    'desc_tip'    => true,
                ),
                'icon_url' => array(
                    'title'       => 'Logo / Icon Image URL',
                    'type'        => 'text',
                    'description' => 'Direct Media Library URL of JazzCash logo.',
                    'default'     => 'https://almehrangroup.com/wp-content/uploads/2026/08/jazzcash-logo.png.png',
                ),
                'account_name' => array(
                    'title'   => 'Account Title',
                    'type'    => 'text',
                    'default' => 'Zeeshan Ali',
                ),
                'account_no' => array(
                    'title'   => 'JazzCash Mobile Number',
                    'type'    => 'text',
                    'default' => '03351938991',
                ),
                'description' => array(
                    'title'   => 'Description',
                    'type'    => 'textarea',
                    'default' => 'Pay easily via JazzCash. Please transfer the total amount to the account details below.',
                ),
                'instructions' => array(
                    'title'   => 'Instructions (Thank You page & Email)',
                    'type'    => 'textarea',
                    'default' => 'Please transfer the total order amount to our JazzCash account and send your Transaction ID / Screenshot on WhatsApp for quick dispatch.',
                )
            );
        }

        public function get_icon() {
            $icon_html = '';
            $icon_src  = !empty($this->icon) ? $this->icon : $this->get_option('icon_url');

            if ($icon_src) {
                $icon_html = '<img src="' . esc_url($icon_src) . '" alt="' . esc_attr($this->title) . '" style="max-height: 28px; width: auto; vertical-align: middle; margin-left: 8px; object-fit: contain;" />';
            }
            return apply_filters('woocommerce_gateway_icon', $icon_html, $this->id);
        }

        public function payment_fields() {
            if ($this->description) {
                echo wpautop(wp_kses_post($this->description));
            }
            echo '<div class="almehran-payment-box" style="padding: 12px; background: #fff8f5; border: 1px solid #f97316; border-radius: 6px; margin-top: 10px;">';
            echo '<p style="margin: 0 0 6px 0; font-size: 14px;"><strong>Account Title:</strong> ' . esc_html($this->account_name) . '</p>';
            echo '<p style="margin: 0; font-size: 14px;"><strong>JazzCash Number:</strong> <span style="font-family: monospace; font-size: 15px; font-weight: bold; color: #d90429;">' . esc_html($this->account_no) . '</span></p>';
            echo '</div>';
        }

        public function process_payment($order_id) {
            $order = wc_get_order($order_id);
            $order->update_status('on-hold', __('Awaiting JazzCash manual payment confirmation.', 'woocommerce'));
            wc_reduce_stock_levels($order_id);
            WC()->cart->empty_cart();

            return array(
                'result'   => 'success',
                'redirect' => $this->get_return_url($order),
            );
        }

        public function thankyou_page($order_id) {
            $order = wc_get_order($order_id);
            $order_number = $order ? $order->get_order_number() : $order_id;
            $order_total  = $order ? html_entity_decode(strip_tags(wc_price($order->get_total()))) : '';

            $whatsapp_number = '923443838170';
            $wa_text = urlencode("Salam Al-Mehran Mega Mart! Meine Order #" . $order_number . " (Amount: " . $order_total . ") JazzCash ke zariye place kiya hai. Ye raha payment ka screenshot:");
            $wa_link = "https://wa.me/" . $whatsapp_number . "?text=" . $wa_text;

            echo '<div class="almehran-thankyou-box" style="margin: 25px 0; padding: 20px; background: #fff8f5; border: 1px solid #fed7aa; border-left: 5px solid #ea580c; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">';
            echo '<h3 style="margin: 0 0 10px 0; color: #9a3412; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 8px;">';
            echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="color: #ea580c;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>';
            echo 'JazzCash Payment Confirmation Required</h3>';

            if ($this->instructions) {
                echo '<p style="margin: 0 0 12px 0; color: #4b5563; font-size: 14px; line-height: 1.5;">' . esc_html($this->instructions) . '</p>';
            }

            echo '<div style="background: #ffffff; padding: 12px 16px; border-radius: 6px; border: 1px dashed #fdba74; margin-bottom: 16px;">';
            echo '<p style="margin: 0 0 6px 0; font-size: 14px; color: #1f2937;"><strong>Account Title:</strong> <span style="color: #111827;">' . esc_html($this->account_name) . '</span></p>';
            echo '<p style="margin: 0; font-size: 14px; color: #1f2937;"><strong>JazzCash Number:</strong> <span style="font-family: monospace; font-size: 16px; font-weight: 700; color: #c2410c;">' . esc_html($this->account_no) . '</span></p>';
            echo '</div>';

            echo '<a href="' . esc_url($wa_link) . '" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; background-color: #25D366; color: #ffffff; text-decoration: none; padding: 12px 22px; border-radius: 6px; font-weight: 600; font-size: 14px; box-shadow: 0 2px 6px rgba(37,211,102,0.3);">';
            echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67M9.53 7.35C9.37 7.35 9.1 7.41 8.87 7.66C8.64 7.91 8 8.51 8 9.73C8 10.95 8.89 12.12 9.01 12.28C9.13 12.44 10.74 14.93 13.22 16C13.81 16.26 14.27 16.42 14.63 16.53C15.22 16.72 15.76 16.69 16.19 16.63C16.67 16.56 17.65 16.03 17.85 15.45C18.06 14.88 18.06 14.39 18 14.29C17.94 14.19 17.78 14.13 17.54 14.01C17.3 13.89 16.12 13.31 15.9 13.23C15.68 13.15 15.52 13.11 15.36 13.35C15.2 13.59 14.74 14.13 14.6 14.29C14.46 14.45 14.32 14.47 14.08 14.35C13.84 14.23 12.83 13.9 11.64 12.84C10.71 12.01 10.08 10.98 9.9 10.67C9.72 10.36 9.88 10.2 10 10.08C10.11 9.97 10.25 9.79 10.37 9.65C10.49 9.5 10.53 9.38 10.61 9.22C10.69 9.06 10.65 8.92 10.59 8.8C10.53 8.68 10.05 7.5 9.85 7.03C9.65 6.57 9.45 6.63 9.3 6.63C9.16 6.63 9 6.62 8.84 6.62L9.53 7.35Z"/></svg>';
            echo 'Send Payment Screenshot on WhatsApp';
            echo '</a>';
            echo '</div>';
        }

        public function email_instructions($order, $sent_to_admin, $plain_text = false) {
            if ($sent_to_admin || 'on-hold' !== $order->get_status() || $order->get_payment_method() !== $this->id) {
                return;
            }
            if ($this->instructions) {
                echo '<h2>' . __('JazzCash Payment Details', 'woocommerce') . '</h2>';
                echo wpautop(wp_kses_post($this->instructions));
                echo '<p><strong>Account Title:</strong> ' . esc_html($this->account_name) . '<br><strong>Account Number:</strong> ' . esc_html($this->account_no) . '</p>';
            }
        }
    }

    /* -----------------------------------------------------
       B. EASYPAISA GATEWAY CLASS
    ----------------------------------------------------- */
    class WC_Gateway_Almehran_Easypaisa extends WC_Payment_Gateway {

        public function __construct() {
            $this->id                 = 'almehran_easypaisa';
            $this->has_fields         = false;
            $this->method_title       = 'Easypaisa (Manual Transfer)';
            $this->method_description = 'Customer transfers payment manually via Easypaisa mobile account.';

            $this->init_form_fields();
            $this->init_settings();

            $this->title        = $this->get_option('title', 'Easypaisa');
            $this->icon         = $this->get_option('icon_url', 'https://almehrangroup.com/wp-content/uploads/2026/08/easypaisa-logo.png.png');
            $this->description  = $this->get_option('description');
            $this->instructions = $this->get_option('instructions');
            $this->account_name = $this->get_option('account_name', 'Zeeshan Ali');
            $this->account_no   = $this->get_option('account_no', '03351938991');

            add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
            add_action('woocommerce_thankyou_' . $this->id, array($this, 'thankyou_page'));
            add_action('woocommerce_email_before_order_table', array($this, 'email_instructions'), 10, 3);
        }

        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Enable/Disable',
                    'type'    => 'checkbox',
                    'label'   => 'Enable Easypaisa Payment Gateway',
                    'default' => 'yes'
                ),
                'title' => array(
                    'title'       => 'Title',
                    'type'        => 'text',
                    'description' => 'Title displayed to customer at checkout.',
                    'default'     => 'Easypaisa',
                    'desc_tip'    => true,
                ),
                'icon_url' => array(
                    'title'       => 'Logo / Icon Image URL',
                    'type'        => 'text',
                    'description' => 'Direct Media Library URL of Easypaisa logo.',
                    'default'     => 'https://almehrangroup.com/wp-content/uploads/2026/08/easypaisa-logo.png.png',
                ),
                'account_name' => array(
                    'title'   => 'Account Title',
                    'type'    => 'text',
                    'default' => 'Zeeshan Ali',
                ),
                'account_no' => array(
                    'title'   => 'Easypaisa Mobile Number',
                    'type'    => 'text',
                    'default' => '03351938991',
                ),
                'description' => array(
                    'title'   => 'Description',
                    'type'    => 'textarea',
                    'default' => 'Pay easily via Easypaisa. Please transfer the total amount to the account details below.',
                ),
                'instructions' => array(
                    'title'   => 'Instructions (Thank You page & Email)',
                    'type'    => 'textarea',
                    'default' => 'Please transfer the total order amount to our Easypaisa account and send your Transaction ID / Screenshot on WhatsApp for quick dispatch.',
                )
            );
        }

        public function get_icon() {
            $icon_html = '';
            $icon_src  = !empty($this->icon) ? $this->icon : $this->get_option('icon_url');

            if ($icon_src) {
                $icon_html = '<img src="' . esc_url($icon_src) . '" alt="' . esc_attr($this->title) . '" style="max-height: 28px; width: auto; vertical-align: middle; margin-left: 8px; object-fit: contain;" />';
            }
            return apply_filters('woocommerce_gateway_icon', $icon_html, $this->id);
        }

        public function payment_fields() {
            if ($this->description) {
                echo wpautop(wp_kses_post($this->description));
            }
            echo '<div class="almehran-payment-box" style="padding: 12px; background: #f0fdf4; border: 1px solid #22c55e; border-radius: 6px; margin-top: 10px;">';
            echo '<p style="margin: 0 0 6px 0; font-size: 14px;"><strong>Account Title:</strong> ' . esc_html($this->account_name) . '</p>';
            echo '<p style="margin: 0; font-size: 14px;"><strong>Easypaisa Number:</strong> <span style="font-family: monospace; font-size: 15px; font-weight: bold; color: #15803d;">' . esc_html($this->account_no) . '</span></p>';
            echo '</div>';
        }

        public function process_payment($order_id) {
            $order = wc_get_order($order_id);
            $order->update_status('on-hold', __('Awaiting Easypaisa manual payment confirmation.', 'woocommerce'));
            wc_reduce_stock_levels($order_id);
            WC()->cart->empty_cart();

            return array(
                'result'   => 'success',
                'redirect' => $this->get_return_url($order),
            );
        }

        public function thankyou_page($order_id) {
            $order = wc_get_order($order_id);
            $order_number = $order ? $order->get_order_number() : $order_id;
            $order_total  = $order ? html_entity_decode(strip_tags(wc_price($order->get_total()))) : '';

            $whatsapp_number = '923443838170';
            $wa_text = urlencode("Salam Al-Mehran Mega Mart! Meine Order #" . $order_number . " (Amount: " . $order_total . ") Easypaisa ke zariye place kiya hai. Ye raha payment ka screenshot:");
            $wa_link = "https://wa.me/" . $whatsapp_number . "?text=" . $wa_text;

            echo '<div class="almehran-thankyou-box" style="margin: 25px 0; padding: 20px; background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 5px solid #16a34a; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">';
            echo '<h3 style="margin: 0 0 10px 0; color: #166534; font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 8px;">';
            echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="color: #16a34a;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>';
            echo 'Easypaisa Payment Confirmation Required</h3>';

            if ($this->instructions) {
                echo '<p style="margin: 0 0 12px 0; color: #4b5563; font-size: 14px; line-height: 1.5;">' . esc_html($this->instructions) . '</p>';
            }

            echo '<div style="background: #ffffff; padding: 12px 16px; border-radius: 6px; border: 1px dashed #86efac; margin-bottom: 16px;">';
            echo '<p style="margin: 0 0 6px 0; font-size: 14px; color: #1f2937;"><strong>Account Title:</strong> <span style="color: #111827;">' . esc_html($this->account_name) . '</span></p>';
            echo '<p style="margin: 0; font-size: 14px; color: #1f2937;"><strong>Easypaisa Number:</strong> <span style="font-family: monospace; font-size: 16px; font-weight: 700; color: #15803d;">' . esc_html($this->account_no) . '</span></p>';
            echo '</div>';

            echo '<a href="' . esc_url($wa_link) . '" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; background-color: #25D366; color: #ffffff; text-decoration: none; padding: 12px 22px; border-radius: 6px; font-weight: 600; font-size: 14px; box-shadow: 0 2px 6px rgba(37,211,102,0.3);">';
            echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67M9.53 7.35C9.37 7.35 9.1 7.41 8.87 7.66C8.64 7.91 8 8.51 8 9.73C8 10.95 8.89 12.12 9.01 12.28C9.13 12.44 10.74 14.93 13.22 16C13.81 16.26 14.27 16.42 14.63 16.53C15.22 16.72 15.76 16.69 16.19 16.63C16.67 16.56 17.65 16.03 17.85 15.45C18.06 14.88 18.06 14.39 18 14.29C17.94 14.19 17.78 14.13 17.54 14.01C17.3 13.89 16.12 13.31 15.9 13.23C15.68 13.15 15.52 13.11 15.36 13.35C15.2 13.59 14.74 14.13 14.6 14.29C14.46 14.45 14.32 14.47 14.08 14.35C13.84 14.23 12.83 13.9 11.64 12.84C10.71 12.01 10.08 10.98 9.9 10.67C9.72 10.36 9.88 10.2 10 10.08C10.11 9.97 10.25 9.79 10.37 9.65C10.49 9.5 10.53 9.38 10.61 9.22C10.69 9.06 10.65 8.92 10.59 8.8C10.53 8.68 10.05 7.5 9.85 7.03C9.65 6.57 9.45 6.63 9.3 6.63C9.16 6.63 9 6.62 8.84 6.62L9.53 7.35Z"/></svg>';
            echo 'Send Payment Screenshot on WhatsApp';
            echo '</a>';
            echo '</div>';
        }

        public function email_instructions($order, $sent_to_admin, $plain_text = false) {
            if ($sent_to_admin || 'on-hold' !== $order->get_status() || $order->get_payment_method() !== $this->id) {
                return;
            }
            if ($this->instructions) {
                echo '<h2>' . __('Easypaisa Payment Details', 'woocommerce') . '</h2>';
                echo wpautop(wp_kses_post($this->instructions));
                echo '<p><strong>Account Title:</strong> ' . esc_html($this->account_name) . '<br><strong>Account Number:</strong> ' . esc_html($this->account_no) . '</p>';
            }
        }
    }
}
add_action('init', 'almehran_init_custom_payment_gateways', 0);

function almehran_add_all_custom_gateways($gateways) {
    $gateways[] = 'WC_Gateway_Almehran_Jazzcash';
    $gateways[] = 'WC_Gateway_Almehran_Easypaisa';
    return $gateways;
}
add_filter('woocommerce_payment_gateways', 'almehran_add_all_custom_gateways');

/**
 * Load Almehran Category Cards Module
 */
if (file_exists(get_template_directory() . '/inc/category-cards.php')) {
    require_once get_template_directory() . '/inc/category-cards.php';
}

/**
 * AL-MEHRAN Modular Shipping Integration
 */
if (file_exists(get_template_directory() . '/shipping/shipping-rules.php')) {
    require_once get_template_directory() . '/shipping/shipping-rules.php';
}

// =========================================================
// AL-MEHRAN SECURITY HARDENING
// =========================================================
// 1. WordPress Version Number Hide Karein (Attacker ko WP version na pata chale)
remove_action('wp_head', 'wp_generator');

// 5. Disable XML-RPC Pingbacks (Prevents DDoS amplification and brute force attacks)
add_filter('xmlrpc_methods', function($methods) {
    unset($methods['pingback.ping']);
    return $methods;
});

// 6. Block PHP Execution inside Uploads (Prevents malicious script uploads)
// Note: Place an .htaccess file inside wp-content/uploads/ with "Deny from all" or disable script execution via Hostinger hPanel.

// 2. XML-RPC Disable Karein (DDoS aur Brute Force attack block karne ke liye)
add_filter('xmlrpc_enabled', '__return_false');

// 3. Login Error Messages Generic Karein (Usernames leak na hon)
add_filter('login_errors', function() {
    return 'Invalid login credentials. Please try again.';
});

// 4. REST API User Enumeration Block Karein (/wp-json/wp/v2/users se usernames hide hon)
add_filter('rest_endpoints', function($endpoints) {
    if (isset($endpoints['/wp/v2/users']) && !is_user_logged_in()) {
        unset($endpoints['/wp/v2/users']);
    }
    if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)']) && !is_user_logged_in()) {
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// Al Mehran Restaurant Product Type
if (class_exists('WooCommerce')) {
    $amm_restaurant_file = get_template_directory() . '/inc/restaurant-product-type.php';

    if (file_exists($amm_restaurant_file)) {
        require_once $amm_restaurant_file;
    }
}

/* =========================================================
   6. DYNAMIC SEO & SCHEMA MARKUP FOR BUSINESSES
========================================================= */

// Business pages ke liye HTML head me Meta Tags aur JSON-LD Schema inject karein
add_action('wp_head', 'amm_business_seo_and_schema', 1);
function amm_business_seo_and_schema() {
    if (!is_tax('amm_business')) {
        return;
    }

    $term = get_queried_object();
    if (!$term || !isset($term->slug)) {
        return;
    }

    $current_url = get_term_link($term);
    $logo_url = 'https://almehrangroup.com/wp-content/uploads/2026/08/ChatGPT-Image-Aug-31-2026-12_41_46-PM.png';

    $meta_title = '';
    $meta_desc  = '';
    $schema_type = 'LocalBusiness';

    if ($term->slug === 'al-mehran-restaurant') {
        $meta_title  = 'Al Mehran Restaurant Batkhela - Fast Food, BBQ & Dining Menu';
        $meta_desc   = 'Order hot meals, fast food, burgers, BBQ, and karahi online from Al Mehran Restaurant Batkhela. Fast doorstep delivery across Batkhela and Malakand.';
        $schema_type = 'Restaurant';
    } elseif ($term->slug === 'al-mehran-bakers') {
        $meta_title  = 'Al Mehran Bakers Batkhela - Fresh Cakes, Sweets & Bakery Items';
        $meta_desc   = 'Order fresh cakes, sweets, traditional biscuits, bread and pastries online from Al Mehran Bakers Batkhela with Cash on Delivery.';
        $schema_type = 'Bakery';
    } elseif ($term->slug === 'al-mehran-mega-mart') {
        $meta_title  = 'Al Mehran Mega Mart Batkhela - Online Grocery Supermarket';
        $meta_desc   = 'Shop daily groceries, spices, cooking oil, rice, household and personal care items online at Al Mehran Mega Mart Batkhela. Cash on Delivery available.';
        $schema_type = 'GroceryStore';
    }

    if (!empty($meta_title)) {
        echo '<meta name="description" content="' . esc_attr($meta_desc) . '" />' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($meta_title) . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($meta_desc) . '" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url($current_url) . '" />' . "\n";
        echo '<meta property="og:type" content="website" />' . "\n";
        echo '<link rel="canonical" href="' . esc_url($current_url) . '" />' . "\n";

        // JSON-LD Structured Data
        $schema_data = array(
            '@context'      => 'https://schema.org',
            '@type'         => $schema_type,
            'name'          => $term->name,
            'url'           => $current_url,
            'logo'          => $logo_url,
            'telephone'     => '+923443838170',
            'priceRange'    => 'PKR',
            'address'       => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Main Bazar, New Bus Stand',
                'addressLocality' => 'Batkhela',
                'addressRegion'   => 'Khyber Pakhtunkhwa',
                'addressCountry'  => 'PK'
            ),
            'geo'           => array(
                '@type'     => 'GeoCoordinates',
                'latitude'  => 34.6156,
                'longitude' => 71.9723
            ),
            'openingHours'  => 'Mo-Su 09:00-21:00'
        );

        echo '<script type="application/ld+json">' . wp_json_encode($schema_data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }
}

// Browser tab aur Google index ke liye Page Title override
add_filter('pre_get_document_title', 'amm_business_custom_document_title', 99);
function amm_business_custom_document_title($title) {
    if (is_tax('amm_business')) {
        $term = get_queried_object();
        if ($term && isset($term->slug)) {
            if ($term->slug === 'al-mehran-restaurant') {
                return 'Al Mehran Restaurant Batkhela - Fast Food, BBQ & Dining Menu';
            } elseif ($term->slug === 'al-mehran-bakers') {
                return 'Al Mehran Bakers Batkhela - Fresh Cakes, Sweets & Bakery Items';
            } elseif ($term->slug === 'al-mehran-mega-mart') {
                return 'Al Mehran Mega Mart Batkhela - Online Grocery Supermarket';
            }
        }
    }
    return $title;
}

/* =========================================================
   WOOCOMMERCE GLOBAL STORE ATTRIBUTES SEEDER (Fragrance & Color)
   ========================================================= */

function amm_register_store_attributes() {
    if ( ! function_exists( 'wc_create_attribute' ) || ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
        return;
    }

    $seeded_version = get_option( 'amm_store_attributes_seeded_v1' );
    if ( $seeded_version && ! isset( $_GET['amm_force_seed_attributes'] ) ) {
        return;
    }

    $attributes_def = array(
        'fragrance' => array(
            'name'         => 'Fragrance',
            'slug'         => 'fragrance',
            'type'         => 'select',
            'order_by'     => 'menu_order',
            'has_archives' => true,
            'terms'        => array(
                'Floral', 'Fruity', 'Citrus', 'Woody', 'Oud', 'Musky', 'Amber',
                'Vanilla', 'Sweet', 'Fresh', 'Aquatic', 'Spicy', 'Oriental',
                'Aromatic', 'Leather', 'Powdery', 'Green', 'Earthy', 'Smoky',
                'Gourmand', 'Chypre', 'Fougere', 'Unisex'
            ),
        ),
        'color' => array(
            'name'         => 'Color',
            'slug'         => 'color',
            'type'         => 'select',
            'order_by'     => 'menu_order',
            'has_archives' => true,
            'terms'        => array(
                'Black', 'White', 'Dark Blue', 'Navy Blue', 'Royal Blue', 'Light Blue',
                'Green', 'Dark Green', 'Red', 'Maroon', 'Pink', 'Rose Gold',
                'Gold', 'Silver', 'Bronze', 'Brown', 'Beige', 'Cream',
                'Purple', 'Violet', 'Grey', 'Amber', 'Transparent'
            ),
        ),
    );

    $existing_taxonomies = wc_get_attribute_taxonomies();
    $existing_slugs = array();
    if ( ! empty( $existing_taxonomies ) ) {
        foreach ( $existing_taxonomies as $tax ) {
            $existing_slugs[] = $tax->attribute_name;
        }
    }

    foreach ( $attributes_def as $slug => $data ) {
        if ( ! in_array( $slug, $existing_slugs, true ) ) {
            wc_create_attribute( array(
                'name'         => $data['name'],
                'slug'         => $slug,
                'type'         => $data['type'],
                'order_by'     => $data['order_by'],
                'has_archives' => $data['has_archives'],
            ) );
        }

        $taxonomy = 'pa_' . $slug;

        if ( ! taxonomy_exists( $taxonomy ) ) {
            register_taxonomy(
                $taxonomy,
                apply_filters( 'woocommerce_taxonomy_objects_' . $taxonomy, array( 'product' ) ),
                apply_filters( 'woocommerce_taxonomy_args_' . $taxonomy, array(
                    'hierarchical' => false,
                    'show_ui'      => true,
                    'query_var'    => true,
                    'rewrite'      => false,
                ) )
            );
        }

        foreach ( $data['terms'] as $term_name ) {
            if ( ! term_exists( $term_name, $taxonomy ) ) {
                wp_insert_term( $term_name, $taxonomy );
            }
        }
    }

    delete_transient( 'wc_attribute_taxonomies' );
    update_option( 'amm_store_attributes_seeded_v1', 1 );
}
add_action( 'init', 'amm_register_store_attributes', 20 );