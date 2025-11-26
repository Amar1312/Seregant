<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$swm_get_page_post_layout_type = is_single() ? swm_page_post_layout_type() : get_theme_mod('swm_wc_shop_layout');

get_header(); ?>
	<div class="swm-container swm-<?php echo esc_attr($swm_get_page_post_layout_type); ?> swm-post-sidebar-page">
        <div class="swm-column swm-custom-two-third">
			<?php woocommerce_content(); ?>
			<div class="clear"></div>
		</div>

		<?php
        if ( $swm_get_page_post_layout_type != 'layout-full-width' ) {
			get_sidebar();
		}
        ?>

	</div>
	<?php
get_footer();