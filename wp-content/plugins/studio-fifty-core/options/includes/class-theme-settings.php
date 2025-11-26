<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( !class_exists( 'Mk_Theme_Settings' ) ) {
    class Mk_Theme_Settings {

    	public function init() {
    		add_action( 'admin_init', array( $this, 'set_theme_option' ) );  // Needs to run every time in case theme has been changed
    	}

    	function set_theme_option() {
            $mk_ts_settings = get_option( 'mk_theme_settings',[] );
    		$mk_ts_settings['id'] = MK_THEME_SMALL . '_theme_settings';
    		update_option('mk_theme_settings', $mk_ts_settings);
    		do_action( 'jet-menu/options-page/save' );
    	}

    	static function &_mk_ts_options() {

    		$mkGoogleMapLink_start = '<a href="https://developers.google.com/maps/documentation/javascript/get-api-key" target="_blank">';
            $mkGoogleMapLink_end = '</a>';

            $options[] = array('id' => 'mk_sections_settings',           'name' => esc_html__('General', 'studio-fifty-core'),                'type' => 'heading','sub-title' => 'General Settings', 'desc' => 'Set custom sidebars, portfolio posts, widget blocks.' );

            $options[] = array('id' => 'mk_map_apikey',                  'name' => esc_html__('Google Map API Key', 'studio-fifty-core'),     'type' => 'text', 'desc' => sprintf( esc_html__( '%sClick here%s to create your own Google Maps API key', 'studio-fifty-core' ),$mkGoogleMapLink_start, $mkGoogleMapLink_end),  'std' => '');

            $options[] = array('id' => 'swm_enable_add_new_sidebar',       'name' => esc_html__('Custom Sidebar', 'studio-fifty-core'), 'type' => 'checkbox', 'desc' => esc_html__( 'Enable/Disable the "Add New Sidebar" section where you can create a custom widget area. ( Dashboard > Appearance > Widgets > "Add New Sidebar" on Right Side ) ','studio-fifty-core' ), 'std' => '1', );

            $options[] = array('id' => 'swm_disable_widget_blocks',        'name' => esc_html__( 'Widget Blocks', 'studio-fifty-core' ),'type' => 'checkbox','desc' => esc_html__( 'Enable/Disable blocks based widgets editor.','studio-fifty-core' ),  'std'     => '0', );
            $options[] = array('id' => 'swm_enable_one_click_demo_import', 'name' => esc_html__( 'One Click Demo Import', 'studio-fifty-core' ),                       'type' => 'checkbox','desc' => esc_html__( 'Enable/Disable one click demo import feature after demo site content installation.','studio-fifty-core' ),  'std' => '1', );

            $options[] = array('id' => 'swm_enable_theme_widgets', 'name' => esc_html__( 'Custom Widgets', 'studio-fifty-core' ),                       'type' => 'checkbox','desc' => esc_html__( 'Enable/Disable custom widgets e.g. "Recent Posts" , "Social Icons" ( Dashboard > Appearance > Widgets )','studio-fifty-core' ),  'std' => '1', );

            $options[] = array('id' => 'custom_extenders',  'name' =>__('Custom Extenders','studio-fifty-core'),                  'type' => 'checkbox', 'desc' => '
                You can manage custom extenders by enabling or disabling them as needed. <br/>Elementor Editor > Edit Container > "Advanced" Tab > Custom - (Extender Name)',       'std'  => '1', );

            $options[] = array('id' => 'swm_enable_move_css_to_head',  'name' => esc_html__('Move Styles to Head', 'studio-fifty-core'),                        'type' => 'checkbox', 'desc' => esc_html__( 'Optimize page loading by moving CSS code and link from body/footer to the head section for improved performance.','studio-fifty-core' ), 'std' => '1', );

            $options[] = array('id' => 'swm_enable_remove_emoji_scripts',  'name' => esc_html__('Remove Emoji Scripts', 'studio-fifty-core'),                        'type' => 'checkbox', 'desc' => esc_html__( 'WordPress by default supports the use of emojis. However, unless your blog has a personal nature, you might not require feature at all and need to disable it.','studio-fifty-core' ), 'std' => '1', );

            $options[] = array('id' => 'mk_permalinks_settings', 'name' => esc_html__('Permalinks', 'studio-fifty-core'),                     'type' => 'heading', 'desc' => 'Set permalinks for "Page Title Bar" element\'s breadcrumbs section.', 'sub-title' => 'Permalinks Settings'  );

            $options[] = array('id' => 'blog_list_page',           'name' =>__('Posts List Page','studio-fifty-core'),                  'type' => 'radio', 'desc' => esc_html__( 'Set posts "Default" page from Admin > Settings > Reading > Your homepage displays > Posts Page','studio-fifty-core' ),  'std'  => 'default', 'options' => array('default' => 'Default', 'custom' => 'Custom', 'none' => 'None', ) );
            $options[] = array('id' => 'select_blog_page',         'name' =>__('Select Posts List Page','studio-fifty-core'),           'type' => 'select', 'options' => mk_get_pages(), 'condition' => array( 'blog_list_page' => 'custom' ), );
            $options[] = array('id' => 'portfolio_list_page',      'name' =>__('Portfolio Posts List Page','studio-fifty-core'),        'type' => 'radio', 'std'  => 'none', 'options' => array('none' => 'None', 'custom' => 'Custom', ) );
            $options[] = array('id' => 'select_portfolio_page',    'name' =>__('Select Portfolio Posts List Page','studio-fifty-core'), 'type' => 'select', 'options' => mk_get_pages(), 'condition' => array( 'portfolio_list_page' => 'custom' ), );

            $options[] = array('id' => 'mk_social_icons_settings', 'name' => esc_html__('Social Icons', 'studio-fifty-core'),                     'type' => 'heading', 'desc' => esc_html__('Enable or disable social icons for sharing posts on the post detail page','studio-fifty-core'), 'sub-title' => 'Social Icons Settings'  );

            $options[] = array('id' => 'swm_post_share_post_share',  'name' => esc_html__( 'Post Share Section', 'studio-fifty-core' ), 'type' => 'checkbox', 'std' => '1', );

            $options[] = array(
                'id' => 'swm_post_share_style',
                'name' =>__('Display Style','studio-fifty-core'),
                'type' => 'radio',
                'std'  => 'text',
                'options' => array(
                    'icon' => esc_html__( 'Icon', 'studio-fifty-core' ),
                    'text' => esc_html__( 'Text', 'studio-fifty-core' )
                )
            );

            $options[] = array('id' => 'swm_post_share_facebook',    'name' => esc_html__( 'Facebook', 'studio-fifty-core' ),           'type' => 'checkbox', 'std' => '1', 'condition' => array( 'swm_post_share_post_share' => '1' ));
            $options[] = array('id' => 'swm_post_share_twitter',     'name' => esc_html__( 'Twitter', 'studio-fifty-core' ),            'type' => 'checkbox', 'std' => '1', 'condition' => array( 'swm_post_share_post_share' => '1' ));
            $options[] = array('id' => 'swm_post_share_pinterest',   'name' => esc_html__( 'Pinterest', 'studio-fifty-core' ),          'type' => 'checkbox', 'std' => '1', 'condition' => array( 'swm_post_share_post_share' => '1' ));
            $options[] = array('id' => 'swm_post_share_linkedin',    'name' => esc_html__( 'Linkedin', 'studio-fifty-core' ),           'type' => 'checkbox', 'std' => '1', 'condition' => array( 'swm_post_share_post_share' => '1' ));
            $options[] = array('id' => 'swm_post_share_tumblr',      'name' => esc_html__( 'Tumblr', 'studio-fifty-core' ),             'type' => 'checkbox', 'std' => '1', 'condition' => array( 'swm_post_share_post_share' => '1' ));

    		return $options;

    	}

    }
}