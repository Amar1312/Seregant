<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
/* Top Header -------------------------------------------- */

<?php
if ( swm_customizer_metabox_onoff('swm_display_header','swm_meta_display_header','default','default') == 'default' ) :

	$swm_header_height = get_theme_mod( 'swm_header_height', '110' ); ?>

    .header-main { height:<?php echo intval($swm_header_height); ?>px; }

	.swm-logo { width:<?php echo intval(get_theme_mod( 'swm_logo_standard_width', '147' )); ?>px; }

	/* Main Menu -------------------------------------------- */

	ul.swm-primary-nav>li { line-height:<?php echo intval($swm_header_height); ?>px; }

    ul.swm-primary-nav>li>a {
        font-size:<?php echo intval(get_theme_mod( 'swm_pr_menu_font_size', 13 )); ?>px;
    }

    /* Dropdown ------------------------------------ */

    .swm-primary-nav>li ul { font-size: <?php echo intval(get_theme_mod( 'swm_dd_menu_font_size', 14 )); ?>px; }

<?php
endif; /* End Top Header */ ?>