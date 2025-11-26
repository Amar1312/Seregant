<?php

define('SWM_TEMPLATE_DIR', get_template_directory());
define('SWM_THEME_DIR', get_template_directory_uri());

define('SWM_FUNCTIONS', SWM_TEMPLATE_DIR . '/functions/');
define('SWM_INCLUDES', SWM_TEMPLATE_DIR . '/inc/');
define('SWM_ADMIN', SWM_TEMPLATE_DIR . '/admin/');
define('SWM_PLUGINS', SWM_TEMPLATE_DIR . '/plugins/');
define('SWM_CUSTOMIZER', SWM_TEMPLATE_DIR . '/customizer/');
define('SWM_WOOCOMMERCE', SWM_TEMPLATE_DIR . '/woocommerce/');
define('SWM_THEME_CSS', SWM_THEME_DIR . '/css/');
define( 'SWM_PARTS_ROOT_DIR', SWM_TEMPLATE_DIR . '/parts/' );
define('SWM_THEME_NAME', 'Studio Fifty');
define('SWM_THEME_FOLDER_NAME', 'studio-fifty');
define('SWM_THEME_VERSION', '1.0.2');

define('MK_IS_ACTIVE', class_exists( 'Studio_Fifty_Core' ));
define('SWM_WOOCOMMERCE_IS_ACTIVE', class_exists( 'WooCommerce' ));
define('SWM_WPML_ACTIVE', class_exists( 'SitePress' ));
define('SWM_ONE_CLICK_DEMO_IMPORT', class_exists( 'OCDI_Plugin' ));