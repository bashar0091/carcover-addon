<?php
add_action('wp_ajax_cca_select_response', 'cca_select_response');
add_action('wp_ajax_nopriv_cca_select_response', 'cca_select_response');

function cca_select_response()
{
    if (! isset($_POST['selected']) || ! isset($_POST['field'])) {
        wp_send_json_error(['message' => 'No selection received']);
        wp_die();
    }

    $selected_slug = sanitize_text_field($_POST['selected']);
    $field = sanitize_text_field($_POST['field']);

    $taxonomy = get_option('cca_product_taxonomy');
    $term = get_term_by('slug', $selected_slug, $taxonomy);
    $parent_id = intval($term->term_id);

    ob_start();

    if ($field === 'brand') {
        cca_form_input($parent_id, 'brand', 'Brand', false);
    } elseif ($field === 'model') {
        cca_form_input($parent_id, 'model', 'Model', false);
    }

    $output = ob_get_clean();

    if ($output) {
        wp_send_json_success([
            'html' => $output
        ]);
    } else {
        wp_send_json_error(['message' => 'No data found']);
    }

    wp_die();
}
