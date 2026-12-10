<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

$lenspin_posts = get_posts( array(
    'post_type'      => 'lenspin_item',
    'post_status'    => 'any',
    'posts_per_page' => -1,
    'fields'         => 'ids',
) );

if ( ! empty( $lenspin_posts ) ) {
    foreach ( $lenspin_posts as $lenspin_post_id ) {
        wp_delete_post( $lenspin_post_id, true );
    }
}
