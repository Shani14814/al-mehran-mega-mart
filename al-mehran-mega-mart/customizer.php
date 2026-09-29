<?php
/**
 * AL-MEHRAN MEGA MART - Master Production Customizer Settings
 * File: inc/customizer.php
 */

if (!defined('ABSPATH')) {
    exit;
}

function amm_customize_register($wp_customize) {

    // =========================================================
    // 1. HOMEPAGE TOP SLIDER (DEDICATED CAROUSEL SECTION)
    // =========================================================
    $wp_customize->add_section('amm_home_slider_section', array(
        'title'       => __('Homepage Top Slider', 'al-mehran'),
        'priority'    => 28,
        'capability'  => 'edit_theme_options',
        'description' => __('Upload banner slides for the top homepage carousel slider. (Recommended: 1200x450px)', 'al-mehran'),
    ));

    for ($i = 1; $i <= 4; $i++) {
        // Slide Image
        $wp_customize->add_setting("amm_slide_{$i}_img", array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "amm_slide_{$i}_img", array(
            'label'    => sprintf(__('Slide %d Banner Image', 'al-mehran'), $i),
            'section'  => 'amm_home_slider_section',
            'settings' => "amm_slide_{$i}_img",
        )));

        // Slide URL Link
        $wp_customize->add_setting("amm_slide_{$i}_link", array(
            'default'           => '',
            'type'              => 'theme_mod',
            'capability'        => 'edit_theme_options',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("amm_slide_{$i}_link", array(
            'label'    => sprintf(__('Slide %d Click URL (Optional)', 'al-mehran'), $i),
            'section'  => 'amm_home_slider_section',
            'settings' => "amm_slide_{$i}_link",
            'type'     => 'url',
        ));
    }


    // =========================================================
    // 2. AL-MEHRAN BANNERS & PROMOS (STORE ARCHIVES)
    // =========================================================
    $wp_customize->add_section('amm_promotions_section', array(
        'title'       => __('AL-MEHRAN Banners & Promos', 'al-mehran'),
        'priority'    => 30,
        'capability'  => 'edit_theme_options',
        'description' => __('Manage promotional header banners for store archive pages.', 'al-mehran'),
    ));

    // Fallback Banner
    $wp_customize->add_setting('amm_home_banner_img', array(
        'default'           => '',
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_home_banner_img', array(
        'label'    => __('Homepage Fallback Static Banner', 'al-mehran'),
        'section'  => 'amm_promotions_section',
        'settings' => 'amm_home_banner_img',
    )));

    $wp_customize->add_setting('amm_home_banner_link', array(
        'default'           => '',
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('amm_home_banner_link', array(
        'label'    => __('Fallback Banner Link URL', 'al-mehran'),
        'section'  => 'amm_promotions_section',
        'settings' => 'amm_home_banner_link',
        'type'     => 'url',
    ));

    // Mega Mart Banner
    $wp_customize->add_setting('amm_mart_banner_img', array(
        'default'           => '',
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_mart_banner_img', array(
        'label'    => __('Mega Mart Archive Banner', 'al-mehran'),
        'section'  => 'amm_promotions_section',
        'settings' => 'amm_mart_banner_img',
    )));

    // Bakers Banner
    $wp_customize->add_setting('amm_bakers_banner_img', array(
        'default'           => '',
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_bakers_banner_img', array(
        'label'    => __('Bakers Archive Banner', 'al-mehran'),
        'section'  => 'amm_promotions_section',
        'settings' => 'amm_bakers_banner_img',
    )));

    // Restaurant Banner
    $wp_customize->add_setting('amm_restaurant_banner_img', array(
        'default'           => '',
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_restaurant_banner_img', array(
        'label'    => __('Restaurant Archive Banner', 'al-mehran'),
        'section'  => 'amm_promotions_section',
        'settings' => 'amm_restaurant_banner_img',
    )));


    // =========================================================
    // 3. CHOOSE YOUR STORE IMAGES (BUSINESS BACKGROUNDS)
    // =========================================================
    $wp_customize->add_section('amm_business_section', array(
        'title'       => __('Choose Your Store Images', 'al-mehran'),
        'priority'    => 35,
        'capability'  => 'edit_theme_options',
        'description' => __('Upload background images for Mart, Bakers, and Restaurant cards on the Homepage.', 'al-mehran'),
    ));

    // Mart Card Background
    $wp_customize->add_setting('amm_mart_bg_img', array(
        'default'           => '',
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_mart_bg_img', array(
        'label'    => __('Al-Mehran Mega Mart Background Image', 'al-mehran'),
        'section'  => 'amm_business_section',
        'settings' => 'amm_mart_bg_img',
    )));

    // Bakers Card Background
    $wp_customize->add_setting('amm_bakers_bg_img', array(
        'default'           => '',
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_bakers_bg_img', array(
        'label'    => __('Al-Mehran Bakers Background Image', 'al-mehran'),
        'section'  => 'amm_business_section',
        'settings' => 'amm_bakers_bg_img',
    )));

    // Restaurant Card Background
    $wp_customize->add_setting('amm_restaurant_bg_img', array(
        'default'           => '',
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'amm_restaurant_bg_img', array(
        'label'    => __('Al-Mehran Restaurant Background Image', 'al-mehran'),
        'section'  => 'amm_business_section',
        'settings' => 'amm_restaurant_bg_img',
    )));
}
add_action('customize_register', 'amm_customize_register');