<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( $query_result->have_posts() ) {
	while ( $query_result->have_posts() ) :
		$query_result->the_post();

        $get_appear_animation =  ( isset($params['appear_animation']) && '' != $params['appear_animation'] ) ? ' mk-grid--load mk-load-anim--'.$params['appear_animation'] : '';

        $mk_portfolio_item_image_orientation = get_post_meta( get_the_ID(), 'mk_portfolio_item_image_orientation', true );
		$params['item_classes'] = 'mk-grid-item mk-grid-item-wrap  mk-item--'. $mk_portfolio_item_image_orientation . $get_appear_animation;
        $params['image_dimension'] = $mk_portfolio_item_image_orientation;

		mk_list_sc_template_part( 'grid/portfolio/' . $params['portfolio_type'] . '.php', $params );
	endwhile;
}
wp_reset_postdata();