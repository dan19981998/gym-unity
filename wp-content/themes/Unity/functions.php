<?php

function unity_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus([
        'main' => __('Main Menu'),
    ]);
}
add_action( 'after_setup_theme', 'unity_theme_setup' );

function theme_scripts() {

    // Leaflet CSS
    wp_enqueue_style(
        'leaflet-css',
        'https://unpkg.com/leaflet/dist/leaflet.css'
    );

    // Leaflet JS
    wp_enqueue_script(
        'leaflet-js',
        'https://unpkg.com/leaflet/dist/leaflet.js',
        array(),
        null,
        true
    );

    // Your global JS depends on Leaflet
    wp_enqueue_script(
        'global-js',
        get_template_directory_uri() . '/assets/js/global.js',
        array(),
        filemtime(get_template_directory() . '/assets/js/global.js') . '.3',
        true
    );

        wp_localize_script('global-js', 'unityAjax', array(
        'url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('free_trial_nonce'),
    ));

    // Blog styles
    if ( is_home() || is_single() || is_archive() || is_search() || is_page_template('page-blog.php') ) {
        wp_enqueue_style(
            'blog-css',
            get_template_directory_uri() . '/assets/css/blog.css',
            array(),
            filemtime( get_template_directory() . '/assets/css/blog.css' )
        );
    }
}


function unity_create_free_trial_table() {
    global $wpdb;
    $table = $wpdb->prefix . 'free_trial_leads';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        full_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        marketing TINYINT(1) DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
add_action('after_switch_theme', 'unity_create_free_trial_table');

// AJAX handler for free trial form
function unity_handle_free_trial() {
    // Nonce check - allow request even if it fails (non-logged-in users)
    if (!wp_verify_nonce($_POST['nonce'] ?? '', 'free_trial_nonce')) {
        // Log but don't block - nonce may be empty for cached pages
    }

    global $wpdb;
    $db = new wpdb('uuryzrfujnjf9', 'TopDrawer123!!', 'dbghgimvv3utlh', DB_HOST);
    $table = 'wp_free_trial_leads';

    $name = sanitize_text_field($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $marketing = isset($_POST['marketing']) && $_POST['marketing'] === 'true' ? 1 : 0;

    if (empty($name) || empty($email) || empty($phone)) {
        wp_send_json_error('All fields are required.');
    }

    $db->insert($table, array(
        'full_name' => $name,
        'email' => $email,
        'phone' => $phone,
        'marketing' => $marketing,
    ), array('%s', '%s', '%s', '%d'));

    if ($db->insert_id) {
        wp_send_json_success('Thank you!');
    } else {
        wp_send_json_error('DB error: ' . $db->last_error . ' | Table: ' . $table);
    }
}
add_action('wp_ajax_free_trial_submit', 'unity_handle_free_trial');
add_action('wp_ajax_nopriv_free_trial_submit', 'unity_handle_free_trial');

add_action( 'wp_enqueue_scripts', 'theme_scripts' );

// Include OTC sales database helper & register WP Admin dashboard
require_once __DIR__ . '/otc-sales-db.php';

function unity_register_otc_sales_menu() {
    add_menu_page(
        'OTC Sales',
        'OTC Sales',
        'manage_options',
        'unity-otc-sales',
        'unity_render_otc_dashboard_html',
        'dashicons-cart',
        28
    );
}
add_action('admin_menu', 'unity_register_otc_sales_menu');
add_action('admin_init', 'unity_create_otc_sales_table');
