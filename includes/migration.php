<?php

add_action('admin_menu', function () {
    add_submenu_page(
        'tools.php',
        'Taxonomy Tools',
        'Taxonomy Tools',
        'manage_options',
        'taxonomy-tools',
        'taxonomy_tools_page'
    );
});

function taxonomy_tools_page()
{
?>
    <div class="wrap">
        <h1>Taxonomy Tools</h1>

        <form method="post" style="margin-bottom:20px;">
            <input type="hidden" name="clear_taxonomy_action" value="1" />
            <input type="submit" class="button button-secondary" value="Clear Existing Taxonomy" />
        </form>

        <form method="post">
            <input type="hidden" name="transfer_taxonomy_action" value="1" />
            <input type="submit" class="button button-primary" value="Transfer Product Categories" />
        </form>
    </div>
<?php

    if (isset($_POST['clear_taxonomy_action']) && $_POST['clear_taxonomy_action'] == 1) {
        taxonomy_clear_existing();
    }

    if (isset($_POST['transfer_taxonomy_action']) && $_POST['transfer_taxonomy_action'] == 1) {
        taxonomy_transfer_product_cat();
    }
}

// ------------------ Clear Existing Taxonomy ------------------
function taxonomy_clear_existing()
{
    $new_taxonomy = 'vehicle_type';

    if (!taxonomy_exists($new_taxonomy)) {
        echo '<div class="notice notice-error"><p>Taxonomy does not exist. Cannot clear.</p></div>';
        return;
    }

    $existing_terms = get_terms([
        'taxonomy' => $new_taxonomy,
        'hide_empty' => false,
    ]);

    if (!empty($existing_terms) && !is_wp_error($existing_terms)) {
        foreach ($existing_terms as $term) {
            wp_delete_term($term->term_id, $new_taxonomy);
        }
    }

    echo '<div class="notice notice-success"><p>Existing taxonomy cleared successfully!</p></div>';
}

// ------------------ Transfer Product Categories ------------------
function taxonomy_transfer_product_cat()
{
    $old_taxonomy = 'product_cat';
    $new_taxonomy = 'vehicle_type';

    if (!taxonomy_exists($new_taxonomy)) {
        echo '<div class="notice notice-error"><p>New taxonomy does not exist. Transfer aborted.</p></div>';
        return;
    }

    $terms = get_terms([
        'taxonomy' => $old_taxonomy,
        'hide_empty' => false,
    ]);

    if (empty($terms) || is_wp_error($terms)) {
        echo '<div class="notice notice-error"><p>No terms found in product_cat.</p></div>';
        return;
    }

    $terms_by_parent = [];
    foreach ($terms as $term) {
        $terms_by_parent[$term->parent][] = $term;
    }

    taxonomy_transfer_hierarchy($terms_by_parent, 0, $new_taxonomy, []);

    echo '<div class="notice notice-success"><p>All categories transferred with hierarchy!</p></div>';
}

function taxonomy_transfer_hierarchy($terms_by_parent, $parent_id, $new_taxonomy, $parent_mapping)
{
    if (empty($terms_by_parent[$parent_id])) return;

    foreach ($terms_by_parent[$parent_id] as $term) {
        $new_parent = isset($parent_mapping[$term->parent]) ? $parent_mapping[$term->parent] : 0;

        $existing_term = get_term_by('slug', $term->slug, $new_taxonomy);
        if ($existing_term) {
            $new_term_id = $existing_term->term_id;
        } else {
            $new_term = wp_insert_term(
                $term->name,
                $new_taxonomy,
                [
                    'description' => $term->description,
                    'slug' => $term->slug,
                    'parent' => $new_parent
                ]
            );
            if (is_wp_error($new_term)) continue;
            $new_term_id = $new_term['term_id'];
        }

        $parent_mapping[$term->term_id] = $new_term_id;

        $products = get_posts([
            'post_type' => 'product',
            'numberposts' => -1,
            'tax_query' => [
                [
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $term->term_id,
                ]
            ]
        ]);

        foreach ($products as $product) {
            wp_set_object_terms($product->ID, $new_term_id, $new_taxonomy, true);
        }

        taxonomy_transfer_hierarchy($terms_by_parent, $term->term_id, $new_taxonomy, $parent_mapping);
    }
}
