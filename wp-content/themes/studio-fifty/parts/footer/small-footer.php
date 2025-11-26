<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$swm_small_footer_copyright = get_theme_mod( 'swm_small_footer_copyright', 'Copyright 2024 Studio Fifty, All rights reserved.' );
$swm_small_footer_copyright = swm_translate_theme_mod( 'swm_small_footer_copyright', $swm_small_footer_copyright ); ?>
<div class="swm-container">
	<div class="swm-small-footer">
		<div><?php echo wp_kses($swm_small_footer_copyright,swm_kses_allowed_textarea()); ?></div><?php swm_footer_menu(); ?>
	</div>
</div>