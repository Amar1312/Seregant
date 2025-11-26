<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( isset( $query_result ) && intval( $query_result->max_num_pages ) > 1 ) { ?>
	<div class="clear"></div>
    <div class="mk-m-pagination mk--load-more">
		<div class="mk-m-pagination-inner">
			<a class="mk-load-more-button button submit mk-layout--filled  mk-html--link" href="#" target="_self"  ><?php echo $loadmore_button_text; ?></a>
		</div>
	</div>
	<?php
	// Include loading spinner
	echo mk_get_spinner_svg_icon();
	?>
<?php } ?>