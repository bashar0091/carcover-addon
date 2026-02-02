<?php

function cca_form_input($parent_id, $id, $label, $disabled)
{
    $taxonomy = get_option('cca_product_taxonomy');
    $vehicle_type_terms = get_terms([
        'taxonomy'   => $taxonomy,
        'hide_empty' => false,
        'parent'     => $parent_id,
    ]);

    $parameter = isset($_GET[$id]) && !empty($_GET[$id]) ? $_GET[$id] : '';

    if (!empty($parameter)) {
        $disabled = false;
    }
?>
    <div class="form-column">
        <select
            class="cca-select"
            name="<?php echo esc_attr($id); ?>"
            id="car_cover_<?php echo esc_attr($id); ?>"
            data-placeholder="<?php echo esc_attr__('Select ' . $label, 'carcover-addon'); ?>"
            data-search="true"
            data-searchplaceholder="<?php echo esc_attr__('Search ' . $label . '...', 'carcover-addon'); ?>"
            <?php echo $disabled ? 'disabled' : '' ?>>
            <option value=""><?php echo sprintf(esc_html__('Select ' . $label, 'carcover-addon')); ?></option>
            <?php if (!$disabled && ! empty($vehicle_type_terms) && ! is_wp_error($vehicle_type_terms)): ?>
                <?php foreach ($vehicle_type_terms as $term) : ?>
                    <option id="<?php echo esc_attr($term->term_id); ?>" value="<?php echo esc_attr($term->slug); ?>" <?php echo $parameter == $term->slug ? 'selected' : '' ?>>
                        <?php echo esc_html($term->name); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>
<?php
}


add_shortcode('cca_load_form', function () {
    ob_start();
    $taxonomy = get_option('cca_product_taxonomy');
?>
    <form class="service-search-form cca_filter_form" id="klb-attribute-filter" action="<?php echo wc_get_page_permalink('shop'); ?>" method="get">

        <div class="cca_select_type">
            <?php
            cca_form_input(0, 'type', 'Type', false);
            ?>
        </div>

        <div class="cca_select_brand">
            <?php
            $type_slug = isset($_GET['type']) && !empty($_GET['type']) ? $_GET['type'] : '';
            $brand_term = get_term_by('slug', $type_slug, $taxonomy);
            $type_id = intval($brand_term->term_id);
            cca_form_input($type_id, 'brand', 'Brand', true);
            ?>
        </div>

        <div class="cca_select_model">
            <?php
            $brand_slug = isset($_GET['brand']) && !empty($_GET['brand']) ? $_GET['brand'] : '';
            $model_term = get_term_by('slug', $brand_slug, $taxonomy);
            $brand_id = intval($model_term->term_id);
            cca_form_input($brand_id, 'model', 'Model', true);
            ?>
        </div>

        <div class="form-column button-column">
            <button class="btn primary"><?php echo esc_html__('Find Auto Parts', 'partdo-core'); ?></button>
        </div>
    </form>
<?php
    return ob_get_clean();
});
