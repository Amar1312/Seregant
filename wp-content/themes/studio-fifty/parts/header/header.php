<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<header class="swm-header" id="swm-header" >

		<div class="swm-container header-main" >

			<div class="swm-header-logo-section">
				<?php get_template_part('parts/header/logo'); ?>
			</div>

			<div class="swm-header-menu-section-wrap">
				<div class="swm-header-menu-section" id="swm-primary-navigation">

					<div class="swm-main-nav">

						<div id="swm-mobi-nav-icon" class="swm-mobi-nav-icon">
							<div id="swm-mobi-nav-btn"><i aria-hidden="true" class="fas fa-bars"></i></div>
							<div class="clear"></div>
						</div>

						<div class="swm-primary-nav-wrap">
							<?php swm_primary_nav(); ?>
						</div>
						<div class="clear"></div>

					</div>
					<div class="clear"></div>

				</div>  <!-- swm-header-menu-section -->
			</div>

			<div class="clear"></div>

		</div>   <!-- swm-container -->

	<div class="clear"></div>
</header>