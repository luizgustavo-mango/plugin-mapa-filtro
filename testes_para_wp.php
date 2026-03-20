<?php
/**
 * Plugin Name: Mango
 * Version: 1.3
 * Author: Mango
*/

if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'loader.php';

add_filter('manage_product_posts_columns', 'add_editado_em_column');
function add_editado_em_column($columns) {
    $columns['modified'] = 'Modificado em';
    return $columns;
}

add_action('manage_product_posts_custom_column', 'fill_editado_em_column', 10, 2);
function fill_editado_em_column($column, $post_id) {
    if ($column === 'modified') {
        $created  = get_post_time('U', true, $post_id); // Timestamp da criação
        $modified = get_post_modified_time('U', true, $post_id); // Timestamp da edição

        if ($modified > $created) {
            echo esc_html(get_post_modified_time('d/m/Y \à\s H:i', false, $post_id, true));
        } else {
            echo '—';
        }
    }
}

add_filter('manage_edit-product_sortable_columns', 'make_editado_em_column_sortable');
function make_editado_em_column_sortable($columns) {
    $columns['modified'] = 'modified';
    return $columns;
}
