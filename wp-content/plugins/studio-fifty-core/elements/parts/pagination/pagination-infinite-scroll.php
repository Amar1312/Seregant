<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( isset( $query_result ) && intval( $query_result->max_num_pages ) > 1 ) { ?>
	<div class="clear"></div>
    <div class="mk-m-pagination mk--infinite-scroll">
		<?php echo mk_get_spinner_svg_icon(); ?>
	</div>
<?php } ?>
