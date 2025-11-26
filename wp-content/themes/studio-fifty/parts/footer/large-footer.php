<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="swm-container">
	<?php
	if ( is_active_sidebar('swm-footer-1') || is_active_sidebar('swm-footer-2') || is_active_sidebar('swm-footer-3') || is_active_sidebar('swm-footer-4') ) {
        ?>
		<div class="swm-large-footer col-<?php echo esc_attr(get_theme_mod( 'swm_widget_footer_column','4' )); ?>">

			<?php get_template_part('parts/footer/' . get_theme_mod( 'swm_widget_footer_column','4' )); ?>

			<div class="clear"></div>
		</div>
       <?php
	}
	?>
	<div class="clear"></div>
</div>
<div class="clear"></div>