<?php
$swm_pf_meta_video = get_post_meta( get_the_ID(), 'swm_meta_video', true );

if( !empty( $swm_pf_meta_video ) ) {
    ?>
	<div class="swm-post-image" data-anim-type="fade-in" data-anim-delay="200">
		<div class="swm-post-format">
			<div class="fitVids">
				<?php echo stripslashes(wp_specialchars_decode($swm_pf_meta_video)); ?>
				<div class="clear"></div>
			</div>
		</div>
	</div>
<?php
}