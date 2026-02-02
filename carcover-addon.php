<?php

/**
 * Plugin Name: Car Cover Addon
 * Description: 
 * Version:     1.0.0
 * Author:      Awal Bashar
 * Author URI:  
 * Text Domain: carcover-addon
 */

function register_carcover_widget($widgets_manager)
{

    require_once(__DIR__ . '/widgets/search-filter.php');

    $widgets_manager->register(new \Carcover_Search_Filter_Widget());
}
add_action('elementor/widgets/register', 'register_carcover_widget');


require_once(__DIR__ . '/includes/taxonomy-register.php');
require_once(__DIR__ . '/includes/template.php');
require_once(__DIR__ . '/includes/ajax.php');
require_once(__DIR__ . '/includes/migration.php');
require_once(__DIR__ . '/includes/shop-widget.php');


function carcover_select2_assets()
{
    // css
    wp_enqueue_style(
        'carcover-custom-style',
        plugin_dir_url(__FILE__) . 'assets/css/style.css'
    );

    // JS
    wp_enqueue_script(
        'carcover-custom-script',
        plugin_dir_url(__FILE__) . 'assets/js/script.js',
        ['jquery'],
        '1.0.0',
        true
    );

    wp_localize_script('carcover-custom-script', 'local', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
}
add_action('wp_enqueue_scripts', 'carcover_select2_assets');

// woocommerce shop page query 
add_action('woocommerce_product_query', function ($q) {

    $term = null;

    if (!empty($_GET['model'])) {
        $term = sanitize_text_field($_GET['model']);
    } elseif (!empty($_GET['brand'])) {
        $term = sanitize_text_field($_GET['brand']);
    } elseif (!empty($_GET['type'])) {
        $term = sanitize_text_field($_GET['type']);
    }

    if ($term) {
        $tax_query = (array) $q->get('tax_query');

        $taxonomy = get_option('cca_product_taxonomy');
        $tax_query[] = [
            'taxonomy' => $taxonomy,
            'field'    => 'slug',
            'terms'    => $term,
        ];

        $q->set('tax_query', $tax_query);
    }
});


// setting option 
add_action('admin_init', function () {
    register_setting('general', 'cca_product_taxonomy');

    add_settings_section(
        'cca_settings_section',
        'Product Settings',
        '__return_false',
        'general'
    );

    add_settings_field(
        'cca_product_taxonomy',
        'Select Product Taxonomy',
        'cca_product_taxonomy_field_callback',
        'general',
        'cca_settings_section'
    );
});

function cca_product_taxonomy_field_callback()
{
    $selected = get_option('cca_product_taxonomy');
    $product_taxonomies = get_object_taxonomies('product', 'objects');

    echo '<select name="cca_product_taxonomy">';

    foreach ($product_taxonomies as $tax) {
        echo '<option value="' . esc_attr($tax->name) . '" ' . selected($selected, $tax->name, false) . '>' . esc_html($tax->label) . '</option>';
    }

    echo '</select>';
}
