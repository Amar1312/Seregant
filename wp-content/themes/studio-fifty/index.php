<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$swm_blog_page_layout = get_theme_mod( 'swm_blog_page_layout', 'layout-sidebar-right' );

$swm_blog_sidebar = 'blog-sidebar';
$swm_archive_pages_sidebar = get_theme_mod('swm_archives_sidebar',$swm_blog_sidebar);

if ( !is_active_sidebar($swm_archive_pages_sidebar) ) {
	$swm_blog_page_layout = 'layout-full-width';
}
?>
	<div class="swm-container swm-<?php echo esc_attr($swm_blog_page_layout); ?> swm-post-sidebar-page" >
		<div class="swm-column swm-custom-two-third">
			<?php get_template_part('loop', 'post'); ?>
			<div class="clear"></div>
		</div>
	<?php
	if ( $swm_blog_page_layout != 'layout-full-width' && $swm_blog_page_layout != 'layout-full-screen' ) { ?>

		<aside class="swm-column sidebar swm-anim" id="sidebar">
			<?php
			if ( is_active_sidebar('blog-sidebar') ) {
				dynamic_sidebar('blog-sidebar');
			}
			?>
			<div class="clear"></div>
		</aside>
		<?php
	}
	?>
	</div>	<?php

get_footer();