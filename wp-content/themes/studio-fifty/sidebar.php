<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$swm_page_post_layout_type = swm_page_post_layout_type();
if ( $swm_page_post_layout_type == 'layout-full-width' || $swm_page_post_layout_type == 'layout-full-screen' ) { return; }

$swm_blog_sidebar              = 'blog-sidebar';
$swm_shop_sidebar              = 'swm-shop-page-sidebar';
$swm_search_sidebar            = 'search-sidebar';
$swm_archive_pages_sidebar     = get_theme_mod('swm_archives_sidebar',$swm_blog_sidebar);
$swm_meta_get_all_sidebar_list = 'blog-sidebar';
$swm_meta_get_all_sidebar_list = get_post_meta( swm_get_queried_object_id(), 'swm_meta_all_sidebar_list', true );

?>
<aside class="swm-column sidebar swm-anim" id="sidebar">
	<?php
		if ( SWM_WOOCOMMERCE_IS_ACTIVE && ( is_shop() || is_product_category() || is_product_tag() )  && is_active_sidebar($swm_shop_sidebar) ) {
            dynamic_sidebar($swm_shop_sidebar);
        } elseif ( is_archive() && is_active_sidebar($swm_archive_pages_sidebar) ){
            dynamic_sidebar($swm_archive_pages_sidebar);
		} elseif ( is_search() && is_active_sidebar($swm_search_sidebar) ){
			dynamic_sidebar($swm_search_sidebar);
		} else {
			dynamic_sidebar($swm_meta_get_all_sidebar_list);
		}
	?>
	<div class="clear"></div>
</aside>