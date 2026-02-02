<?php

function carcover_vehicle_type_taxonomy()
{

    $labels = array(
        'name'              => 'Vehicle Types',
        'singular_name'     => 'Vehicle Type',
        'search_items'      => 'Search Vehicle Types',
        'all_items'         => 'All Vehicle Types',
        'parent_item'       => 'Parent Vehicle Type',
        'parent_item_colon' => 'Parent Vehicle Type:',
        'edit_item'         => 'Edit Vehicle Type',
        'update_item'       => 'Update Vehicle Type',
        'add_new_item'      => 'Add New Vehicle Type',
        'new_item_name'     => 'New Vehicle Type Name',
        'menu_name'         => 'Vehicle Types',
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'vehicle-type'),
        'show_in_rest'      => true,
    );

    register_taxonomy('vehicle_type', array('product'), $args);
}

add_action('init', 'carcover_vehicle_type_taxonomy');
