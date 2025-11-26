<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( !function_exists( 'mk_slider_controls' ) ) {
    function mk_slider_controls( $obj ) {

        $obj->add_control('arrows',[
            'label'   => esc_html__( 'Arrow Navigation', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'yes',
            'options' => array('yes' => 'Yes', 'no' => 'No', )
        ]);

        $obj->add_control('dots',[
            'label'   => esc_html__( 'Dots Navigation', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'yes',
            'options' => array('yes' => 'Yes', 'no' => 'No', )
        ]);

        $obj->add_control('slider_loop',[
            'label'   => esc_html__( 'Continuous Loop', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'yes',
            'options' => array('yes' => 'Yes', 'no' => 'No', )
        ]);

        $obj->add_control('mousewheel',[
            'label'   => esc_html__( 'Mousewheel Control', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'yes',
            'options' => array('yes' => 'Yes', 'no' => 'No', )
        ]);

        $obj->add_control('slider_autoplay',[
            'label'   => esc_html__( 'Auto Play', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'yes',
            'options' => array('yes' => 'Yes', 'no' => 'No', )
        ]);

        $obj->add_control('hover_pause',[
            'label'   => esc_html__( 'Pause on Hover', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'no',
            'options' => array('yes' => 'Yes', 'no' => 'No', ),
            'condition' => ['slider_autoplay' => 'yes']
        ]);

        $obj->add_control('slider_speed', [
            'label' => esc_html__( 'Delay', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 5000,
            'step' => 100,
            'min' => 100,
            'max' => 15000,
        ]);

        $obj->add_control('slider_speed_animation', [
            'label' => esc_html__( 'Animation Speed', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 1000,
            'step' => 100,
            'min' => 100,
            'max' => 5000,
        ]);

    }
}

if ( !function_exists( 'mk_slider_controls_columns' ) ) {
    function mk_slider_controls_columns( $obj ) {

        $obj->add_control('columns_responsive', [
            'label'   => esc_html__( 'Responsive Columns', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'default',
            'options' => array('default' => 'Default', 'custom' => 'Custom', )
        ]);

        $slides_per_view = range( 1, 5 );
        $slides_per_view = array_combine( $slides_per_view, $slides_per_view );

        $obj->add_responsive_control('columns',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Slides Per View', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => 3,
            'tablet_default'        => 2,
            'mobile_default'        => 1,
            'step'                  => 1,
            'min'                   => 1,
            'max'                   => 10,
            'condition'             => ['columns_responsive' => 'default']
        ]);

        $obj->add_control('columns_1512',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Columns - 1369px and above', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => 5,
            'step'                  => 1,
            'min'                   => 1,
            'max'                   => 10,
            'condition'             => ['columns_responsive' => 'custom']
        ]);

        $obj->add_control('columns_1368',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Columns - 1201px to 1368px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => 4,
            'step'                  => 1,
            'min'                   => 1,
            'max'                   => 10,
            'condition'             => ['columns_responsive' => 'custom']
        ]);

        $obj->add_control('columns_1200',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Columns - 1025px to 1200px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => 3,
            'step'                  => 1,
            'min'                   => 1,
            'max'                   => 10,
            'condition'             => ['columns_responsive' => 'custom']
        ]);

        $obj->add_control('columns_1024',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Columns - 881px to 1024px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => 2,
            'step'                  => 1,
            'min'                   => 1,
            'max'                   => 10,
            'condition'             => ['columns_responsive' => 'custom']
        ]);

        $obj->add_control('columns_880',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Columns - 768px to 880px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => 1,
            'step'                  => 1,
            'min'                   => 1,
            'max'                   => 10,
            'condition'             => ['columns_responsive' => 'custom']
        ]);

        $obj->add_control('columns_767',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Columns - 0 to 767px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => 1,
            'step'                  => 1,
            'min'                   => 1,
            'max'                   => 10,
            'condition'             => ['columns_responsive' => 'custom']
        ]);

        $obj->add_control('space_responsive', [
            'label'   => esc_html__( 'Responsive Space', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'default',
            'options' => array('default' => 'Default', 'custom' => 'Custom', )
        ]);

        $obj->add_control('space', [
            'label' => esc_html__( 'Slide Space', 'studio-fifty-core' ),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 30,
            'step' => 1,
            'min' => 0,
            'max' => 1000,
            'condition' => ['space_responsive' => 'default']
        ]);

        $obj->add_control('space_1512',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Space - 1369px and above', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => '30',
            'frontend_available'    => true,
            'condition'             => ['space_responsive' => 'custom']
        ]);

        $obj->add_control('space_1368',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Space - 1201px to 1368px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => '30',
            'frontend_available'    => true,
            'condition'             => ['space_responsive' => 'custom']
        ]);

        $obj->add_control('space_1200',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Space - 1025px to 1200px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => '20',
            'frontend_available'    => true,
            'condition'             => ['space_responsive' => 'custom']
        ]);

        $obj->add_control('space_1024',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Space - 881px to 1024px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => '20',
            'frontend_available'    => true,
            'condition'             => ['space_responsive' => 'custom']
        ]);

        $obj->add_control('space_880',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Space - 768px to 880px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => '15',
            'frontend_available'    => true,
            'condition'             => ['space_responsive' => 'custom']
        ]);

        $obj->add_control('space_767',[
            'type'                  => \Elementor\Controls_Manager::NUMBER,
            'label'                 => esc_html__( 'Space - 0 to 767px', 'estra-core' ),
            'options'               => $slides_per_view,
            'default'               => '15',
            'frontend_available'    => true,
            'condition'             => ['space_responsive' => 'custom']
        ]);

    }
}

if ( !function_exists( 'mk_swiper_slider_options' ) ) {
    function mk_swiper_slider_options( $atts, $include = array() ) {
        $data = array();

        $columns = isset( $atts['columns'] ) ? $atts['columns'] : 1;

        $data['direction']           = isset( $atts['direction'] ) ? $atts['direction'] : 'horizontal';
        $data['mouseWheel']          = isset( $atts['mousewheel'] ) ? 'no' !== $atts['mousewheel'] : true;
        $data['hoverPause']          = isset( $atts['hover_pause'] ) ? 'no' !== $atts['hover_pause'] : true;
        $data['slidesPerView']       = $columns;
        $data['slidesPerViewTablet'] = isset( $atts['columns_tablet'] ) ? intval($atts['columns_tablet']) : 1;
        $data['slidesPerViewMobile'] = isset( $atts['columns_mobile'] ) ? intval($atts['columns_mobile']) : 1;
        $data['spaceBetween']        = isset( $atts['space'] ) ? $atts['space'] : 0;
        $data['spaceBetweenTablet']  = isset( $atts['space_tablet'] ) ? $atts['space_tablet'] : $data['spaceBetween'];
        $data['spaceBetweenMobile']  = isset( $atts['space_mobile'] ) ? $atts['space_mobile'] : $data['spaceBetweenTablet'];
        $data['slideAnimation']      = isset( $atts['slideAnimation'] ) ? $atts['slideAnimation'] : '';
        $data['loop']                = isset( $atts['slider_loop'] ) ? 'no' !== $atts['slider_loop'] : true;
        $data['autoplay']            = isset( $atts['slider_autoplay'] ) ? 'no' !== $atts['slider_autoplay'] : true;
        $data['centeredSlides']      = isset( $atts['centered_slides'] ) ? 'no' !== $atts['centered_slides'] : false;
        $data['speed']               = isset( $atts['slider_speed'] ) ? $atts['slider_speed'] : '';
        $data['speedAnimation']      = isset( $atts['slider_speed_animation'] ) ? $atts['slider_speed_animation'] : '';

        if ( isset( $atts['columns_responsive'] ) && ! empty( $atts['columns_responsive'] ) && 'custom' === $atts['columns_responsive'] ) {
            $data['customStages']       = true;
            $data['slidesPerView1512']  = ! empty( $atts['columns_1512'] ) ? $atts['columns_1512'] : 1;
            $data['slidesPerView1368']  = ! empty( $atts['columns_1368'] ) ? $atts['columns_1368'] : 1;
            $data['slidesPerView1200']  = ! empty( $atts['columns_1200'] ) ? $atts['columns_1200'] : 1;
            $data['slidesPerView1024']  = ! empty( $atts['columns_1024'] ) ? $atts['columns_1024'] : 1;
            $data['slidesPerView880']   = ! empty( $atts['columns_880'] ) ? $atts['columns_880'] : 1;
            $data['slidesPerView767']   = ! empty( $atts['columns_767'] ) ? $atts['columns_767'] : 1;
        }

        if ( isset( $atts['space_responsive'] ) && ! empty( $atts['space_responsive'] ) && 'custom' === $atts['space_responsive'] ) {
            $data['customSpaces']      = true;
            $data['spaceBetween1512']  = ! empty( $atts['space_1512'] ) ? $atts['space_1512'] : 1;
            $data['spaceBetween1368']  = ! empty( $atts['space_1368'] ) ? $atts['space_1368'] : 1;
            $data['spaceBetween1200']  = ! empty( $atts['space_1200'] ) ? $atts['space_1200'] : 1;
            $data['spaceBetween1024']  = ! empty( $atts['space_1024'] ) ? $atts['space_1024'] : 1;
            $data['spaceBetween880']   = ! empty( $atts['space_880'] ) ? $atts['space_880'] : 1;
            $data['spaceBetween767']   = ! empty( $atts['space_767'] ) ? $atts['space_767'] : 1;
        }

        if ( ! empty( $include ) ) {
            foreach ( $include as $key => $value ) {
                if ( ! array_key_exists( $key, $data ) ) {
                    $data[ $key ] = $value;
                }
            }
        }

        return json_encode( $data );
    }
}

if ( !function_exists( 'mk_true_false' ) ) {
    function mk_true_false($option) {

         if ( $option == 'true' ) {
            return true;
         } else {
            return false;
         }
    }
}

if ( !function_exists( 'mk_short_text' ) ) {
	function mk_short_text($text, $limit) {

	  	$truncate = get_the_excerpt();
		$truncate = preg_replace('@<script[^>]*?>.*?</script>@si', '', $text);
		$truncate = preg_replace('@<style[^>]*?>.*?</style>@si', '', $truncate);
		$truncate = strip_tags($truncate);
		$truncate = $truncate . ' ';
		$truncate = substr($truncate, 0, strrpos(substr($truncate, 0, $limit), ' '));

		return $truncate;
	}
}

/* Get Comments Number */

if( ! function_exists( 'mk_get_comments_number' ) ) {
	function mk_get_comments_number() {

		$mk_num_comments = get_comments_number();

		if ( $mk_num_comments == 0 ) {
			$output =  esc_html__('No Comments','studio-fifty-core');
		} elseif ( $mk_num_comments > 1 ) {
			$output =  $mk_num_comments . esc_html__(' Comments','studio-fifty-core');
		} else {
			$output =  esc_html__('1 Comment','studio-fifty-core');
		}

		return $output;
	}
}


/* Filterable Gallery Category */
if (!function_exists('mk_get_filterable_gallery_cat')) {
    function mk_get_filterable_gallery_cat( $filterable_gallery ) {
    	$category_in = [];

    	foreach ( $filterable_gallery as $item ) {
    		if ( $item['category'] ) {
    			$cat_explode = explode( ',', $item['category'] );

    			foreach ( $cat_explode as $name ) {
    				$category = strtolower( str_replace( ' ', '_', $name ) );

    				if ( !in_array($category, $category_in) ) {
    					$category_in[] = $category;
    				}
    			}
    		}
    	}

    	sort($category_in);

    	return $category_in;
    }
}

/* Get Category */
if (!function_exists('mk_get_categories')) {
    function mk_get_categories($category){
    	$terms = get_terms( [
    		'taxonomy' => $category,
    		'hide_empty' => true,
    	] );

    	$options = [];
    	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ){
    		foreach ( $terms as $term ) {
    			$options[ $term->term_id ] = $term->name;
    		}
    	}
    	return $options;
    }
}

/* Portfolio Category List */
if (!function_exists('get_portfolio_cat_list')) {
    function get_portfolio_cat_list() {

        $args = array(
            'type'     => 'portfolio',
            'taxonomy' => 'portfolio_category' );

        $pf_all_categories = get_categories($args);

        $pf_category_list = array();

        foreach ($pf_all_categories as $category) {
            $taxonomy_term_name = $category->term_id;
            $taxonomy_term_slug = $category->slug;
            $pf_category_list[ $taxonomy_term_name ] = $taxonomy_term_slug;
        }

        return $pf_category_list;

    }
}


/* Portfolio Posts List */
if (!function_exists('mk_portfolio_posts_list')) {
    function mk_portfolio_posts_list() {

        $args = array(
            'post_type' => 'portfolio',
            'numberposts' => '9999',
             );
        $pf_all_pages = get_posts($args);
        $pf_pages_list = array();

        foreach ($pf_all_pages as $page) {
            $taxonomy_term_id = $page->ID;
            $taxonomy_term_title = $page->post_title;
            $pf_pages_list[ $taxonomy_term_id ] = $taxonomy_term_title;
        }
        return $pf_pages_list;

    }
}

/* Get Page Templates */
if (!function_exists('mk_get_page_templates')) {
    function mk_get_page_templates(){
    	$page_templates = get_posts( [
    		'post_type'         => 'elementor_library',
    		'posts_per_page'    => -1
    	] );

    	$options = [];

    	if ( ! empty( $page_templates ) && ! is_wp_error( $page_templates ) ){
    		foreach ( $page_templates as $template ) {
    			$options[ $template->ID ] = $template->post_title;
    		}
    	}
    	return $options;
    }
}

/* Image Caption */
if (!function_exists('get_image_caption')) {
    function get_image_caption( $id, $caption_type = 'caption' ) {

    	if ( empty( $caption_type ) ) {
    		return '';
    	}

        $attachment = get_post( $id );
        $attachment_caption = '';

        if ( $caption_type == 'title' ) {
            $attachment_caption = $attachment->post_title;
        } elseif ( $caption_type == 'caption' ) {
            $attachment_caption = $attachment->post_excerpt;
        }

        return $attachment_caption;
    }
}

/* WordPress Menus List */
if (!function_exists('mk_wp_menu_names_list')) {
    function mk_wp_menu_names_list() {

     	$get_wp_menus_name = get_terms( 'nav_menu', array( 'hide_empty' => false ) );

     	$pf_menu_list = array();

    	foreach ( $get_wp_menus_name as $menu_name ) {
    		$taxonomy_menu_id = $menu_name->term_id;
        	$taxonomy_menu_name = $menu_name->name;
        	$pf_menu_list[ $taxonomy_menu_id ] = $taxonomy_menu_name;
    	}

    	return $pf_menu_list;

    }
}
/* -------------------------------------------
   Arrays
------------------------------------------- */
if (!function_exists('mk_position')) {
    function mk_position() {
    	return array(
    		'top-left'      => esc_html__('Top Left', 'studio-fifty-core') ,
    		'top-center'    => esc_html__('Top Center', 'studio-fifty-core') ,
    		'top-right'     => esc_html__('Top Right', 'studio-fifty-core') ,
    		'center'        => esc_html__('Center', 'studio-fifty-core') ,
    		'center-left'   => esc_html__('Center Left', 'studio-fifty-core') ,
    		'center-right'  => esc_html__('Center Right', 'studio-fifty-core') ,
    		'bottom-left'   => esc_html__('Bottom Left', 'studio-fifty-core') ,
    		'bottom-center' => esc_html__('Bottom Center', 'studio-fifty-core') ,
    		'bottom-right'  => esc_html__('Bottom Right', 'studio-fifty-core') ,
    	);
    }
}
 /* Title Tags  */
if (!function_exists('mk_title_tags')) {
    function mk_title_tags() {
     return array(
         'h1'   => esc_html__( 'H1', 'studio-fifty-core' ),
         'h2'   => esc_html__( 'H2', 'studio-fifty-core' ),
         'h3'   => esc_html__( 'H3', 'studio-fifty-core' ),
         'h4'   => esc_html__( 'H4', 'studio-fifty-core' ),
         'h5'   => esc_html__( 'H5', 'studio-fifty-core' ),
         'h6'   => esc_html__( 'H6', 'studio-fifty-core' ),
         'div'  => esc_html__( 'div', 'studio-fifty-core' ),
         'span' => esc_html__( 'span', 'studio-fifty-core' ),
         'p'    => esc_html__( 'p', 'studio-fifty-core' ),
     );
    }
}

// Ajax update cart numbers and items
if (!function_exists('mk_woocommerce_cart_link')) {
    function mk_woocommerce_cart_link($fragments) {

        ob_start();
        global $woocommerce;
        $cart_contents_count = ( !empty( WC()->cart ) ) ? WC()->cart->cart_contents_count : 0;
        ?>

            <span class="mk-cart-number <?php if ( $cart_contents_count == 0 ) { echo 'hide-number'; }?>"><?php echo $cart_contents_count; ?></span>
        <?php
        $fragments['.mk-cart-number'] = ob_get_clean();

        return $fragments;
    }
    add_filter('woocommerce_add_to_cart_fragments', 'mk_woocommerce_cart_link');
}

// Portfolio image html
if ( !function_exists( 'mk_portfolio_image' ) ) {
    function mk_portfolio_image($post_img_size,  $post_thumbnail_id, $params, $mk_attached_image) {

        $get_portfolio_image = '';

        if (  'custom' === $post_img_size  ) {
            $imgUrl = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $post_thumbnail_id, 'post_img', $params );
            if ( ! $imgUrl ) {
                $imgUrl = $mk_attached_image;
            }

            $get_portfolio_image = '<img src="'.esc_url($imgUrl).'" alt="'.get_post_meta($post_thumbnail_id, '_wp_attachment_image_alt', true).'" loading="lazy" />';
        } else {
            $get_portfolio_image = wp_get_attachment_image( $post_thumbnail_id, $post_img_size);
        }

        return $get_portfolio_image;

    }
}

// custom size image html
if (!function_exists('mk_custom_image_size_html')) {

    function mk_custom_image_size_html($obj, $settings, $image, $image_id, $image_size, $render_attr, $class='') {
        $image_render_attr = '';

        $obj->add_render_attribute( $render_attr, 'src', \Elementor\Group_Control_Image_Size::get_attachment_image_src( $image_id, $image_size, $settings ) );
        $obj->add_render_attribute( $render_attr, 'alt', \Elementor\Control_Media::get_image_alt( $image ) );

        if ('' != $class) {
            $obj->add_render_attribute( $render_attr, 'class', $class );
        }

        $obj->add_render_attribute( $render_attr, 'loading', 'lazy' );

        $image_render_attr .= $obj->get_render_attribute_string( $render_attr );

        return $image_render_attr;
    }
}


// filter styling
if (!function_exists('mk_posts_filter_styles')) {

    function mk_posts_filter_styles($obj,$style = true) {

        mk_elem_start_ctrl($obj, 'filter_styling', 'Filter', $style );

        $obj->add_control('enable_filter',[
            'label'   => esc_html__( 'Enable Filter', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $obj->add_control('filter_all_text', [
            'label'   => esc_html__( 'Filter "Show All" Text', 'studio-fifty-core' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => esc_html__( 'View All', 'studio-fifty-core' ),
            'condition' => ['enable_filter' => 'yes'],
        ]);

        $obj->add_responsive_control('filter_items_alignment', [
            'label'     => esc_html__( 'Alignment', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::CHOOSE,
            'options'   => mk_arrays('horizontal_alignment'),
            'condition' => ['enable_filter' => 'yes'],
            'default'   => '',
            'selectors' => [
                '{{WRAPPER}} .mk-m-filter-items' => 'justify-content: {{VALUE}};',
            ],
            'selectors_dictionary' => [
                'left' => 'flex-start',
                'right' => 'flex-end',
            ],
        ]);

        $obj->add_control('filter_color', [
            'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'condition' => ['enable_filter' => 'yes'],
            'selectors' => [
                '{{WRAPPER}} a.mk-m-filter-item' => 'color: {{VALUE}};',
            ],
        ]);

        $obj->add_control('filter_hover_color',[
            'label'     => esc_html__( 'Active Color', 'studio-fifty-core' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'condition' => ['enable_filter' => 'yes'],
            'selectors' => [
                '{{WRAPPER}} a.mk-m-filter-item.mk--active' => 'color: {{VALUE}}; border-color: {{VALUE}};',
            ],
        ]);

        $obj->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name'           => 'filter_typography',
            'condition' => ['enable_filter' => 'yes'],
            'selector' => '{{WRAPPER}} a.mk-m-filter-item',
        ]);

        $obj->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'label'     => esc_html__( 'Active Typography', 'studio-fifty-core' ),
            'name'           => 'filter_hover_typography',
            'condition' => ['enable_filter' => 'yes'],
            'selector' => '{{WRAPPER}} a.mk-m-filter-item.mk--active',
        ]);

        $obj->add_responsive_control('item_padding', [
            'label'      => esc_html__( 'Items Margin', 'studio-fifty-core' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'condition' => ['enable_filter' => 'yes'],
            'selectors'  => [
                '{{WRAPPER}} .mk-m-filter  .mk-m-filter-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $obj->add_responsive_control('filter_padding', [
            'label'      => esc_html__( 'Items Padding', 'studio-fifty-core' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'condition' => ['enable_filter' => 'yes'],
            'selectors'  => [
                '{{WRAPPER}} .mk-m-filter  .mk-m-filter-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $obj->add_responsive_control('filter_margin', [
            'label'      => esc_html__( 'Margin', 'studio-fifty-core' ),
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'condition' => ['enable_filter' => 'yes'],
            'selectors'  => [
                '{{WRAPPER}} .mk-m-filter' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $obj->end_controls_section();

    }
}

// pagination styling
if (!function_exists('mk_posts_pagination_styles')) {

    function mk_posts_pagination_styles($obj,$style = true) {

        mk_elem_start_ctrl($obj, 'pagination_styling', 'Pagination', $style );

            $obj->add_control( 'pagination_type', [
                'type'       => \Elementor\Controls_Manager::SELECT,
                'label'      => esc_html__( 'Pagination', 'studio-fifty-core' ),
                'default'    => 'no-pagination',
                'options'    => mk_arrays('pagination_type'),
            ]);

            $obj->add_control('loadmore_button_text', [
                'label'   => esc_html__( 'Button Text', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Load more', 'studio-fifty-core' ),
                'condition' => ['pagination_type' => 'load-more'],
            ]);

            $obj->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name'     => 'loadmore_button_typography',
                'condition' => ['pagination_type' => 'load-more'],
                'selector' => '{{WRAPPER}} a.mk-load-more-button',
            ]);

            $obj->add_responsive_control('loadmore_button_padding', [
                'label'      => esc_html__( 'Padding', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'condition' => ['pagination_type' => 'load-more'],
                'selectors'  => [
                    '{{WRAPPER}} a.mk-load-more-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $obj->add_group_control(\Elementor\Group_Control_Border::get_type(), [
                'name'     => 'loadmore_button_border',
                'label'    => esc_html__( 'Border', 'studio-fifty-core' ),
                'condition' => ['pagination_type' => 'load-more'],
                'selector' => '{{WRAPPER}} a.mk-load-more-button',
            ]);

            $obj->add_responsive_control('loadmore_button_radius', [
                'label' => esc_html__( 'Border Radius', 'studio-fifty-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'condition' => ['pagination_type' => 'load-more'],
                'selectors' => [
                    '{{WRAPPER}} a.mk-load-more-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $obj->add_control('pagination_color', [
                'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['pagination_type!' => 'infinite-scroll'],
                'selectors' => [
                    '{{WRAPPER}} .mk-m-pagination-item,
                    {{WRAPPER}} a.mk-load-more-button' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .mk-m-pagination a.page-numbers:after' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .mk-m-pagination a.page-numbers.mk--next,
                    {{WRAPPER}} .mk-m-pagination a.page-numbers.mk--prev' => 'fill: {{VALUE}};',
                ],
            ]);

            $obj->add_control('pagination_bg_color',[
                'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['pagination_type' => 'load-more'],
                'selectors' => [
                    '{{WRAPPER}} .mk-m-pagination-item:not(.mk--dots),
                    {{WRAPPER}} a.mk-load-more-button' => 'background: {{VALUE}};',
                ],
            ]);

            $obj->add_control('pagination_border_color',[
                'label'     => esc_html__( 'Border Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['pagination_type' => 'load-more'],
                'selectors' => [
                    '{{WRAPPER}} a.mk-load-more-button' => 'border-color: {{VALUE}};',
                ],
            ]);

            $obj->add_control('pagination_hover_color', [
                'label'     => esc_html__( 'Hover Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['pagination_type!' => 'infinite-scroll'],
                'selectors' => [
                    '{{WRAPPER}} .mk-m-pagination-item.mk--active,
                    {{WRAPPER}} .mk-m-pagination-item:not(.mk--dots):hover,
                    {{WRAPPER}} a.mk-load-more-button:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .mk-m-pagination a.page-numbers:hover' => 'border-color:{{VALUE}};',
                    '{{WRAPPER}} .mk-m-pagination a.page-numbers.mk--next:hover,
                    {{WRAPPER}} .mk-m-pagination a.page-numbers.mk--prev:hover' => 'fill:{{VALUE}};',
                    '{{WRAPPER}} .mk-m-pagination a.page-numbers:hover:after,
                    {{WRAPPER}} .mk-m-pagination .page-numbers.current:after' => 'background: {{VALUE}};',
                ],
            ]);

            $obj->add_control('pagination_active_color', [
                'label'     => esc_html__( 'Active Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['pagination_type' => 'standard'],
                'selectors' => [
                    '{{WRAPPER}} .swm-pagination .page-numbers.current' => 'color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]);

            $obj->add_control('pagination_bg_hover_color',[
                'label'     => esc_html__( 'Hover Background Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['pagination_type' => 'load-more'],
                'selectors' => [
                    '{{WRAPPER}} .mk-m-pagination-item.mk--active,
                    {{WRAPPER}} .mk-m-pagination-item:not(.mk--dots):hover,
                    {{WRAPPER}} a.mk-load-more-button:hover' => 'background: {{VALUE}};',
                ],
            ]);

            $obj->add_control('pagination_hover_border_color',[
                'label'     => esc_html__( 'Hover Border Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['pagination_type' => 'load-more'],
                'selectors' => [
                    '{{WRAPPER}} a.mk-load-more-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]);

            $obj->add_control('spinner_color', [
                'label'     => esc_html__( 'Spinner Color', 'studio-fifty-core' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'condition' => ['pagination_type' => 'infinite-scroll'],
                'selectors' => [
                    '{{WRAPPER}} .mk-pagination--on .mk-m-pagination-spinner i' => 'color: {{VALUE}};',
                ],
            ]);

            $obj->add_responsive_control('pagination_margin', [
                'label'      => esc_html__( 'Margin', 'studio-fifty-core' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .mk-m-pagination' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]);

            $obj->add_responsive_control('pagination_alignment', [
                'label'                 => esc_html__( 'Align', 'studio-fifty-core' ),
                'type'                  => \Elementor\Controls_Manager::CHOOSE,
                'options'               => mk_arrays('text_align'),
                'condition' => ['pagination_type' => 'standard'],
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .mk-m-pagination.mk--standard' => 'text-align: {{VALUE}};',
                ],
            ]);

        $obj->end_controls_section();

    }
}

// theme navigation - arrow,dots
if ( !function_exists( 'mk_theme_slider_navigation' ) ) {
    function mk_theme_slider_navigation($arrow,  $dots, $id, $arrow_responsive, $dots_responsive) {

        $navigation = '';

        if ( 'yes' === $arrow || 'yes' === $dots ) {

            $dotNavigation = $arrowLeft = $arrowRight = '';

            // arrow navigation
            if ( 'yes' === $arrow ) {
                $arrowLeft .= '<div class="mk-slider-pn swiper-button-prev swiper-button-prev-' . $id . ' swm-hide-'. $arrow_responsive .'">' . mk_get_svg_icon( 'arrow', 'swm-svg-pf-slider-arrow' ) . '</div>';
                $arrowRight .= '<div class="mk-slider-pn swiper-button-next swiper-button-next-' . $id . ' swm-hide-'. $arrow_responsive .'">' . mk_get_svg_icon( 'arrow', 'swm-svg-pf-slider-arrow' ) . '</div>';
            }

            // dot navigation
            if ( 'yes' === $dots ) {
                $dotNavigation .=  '<div class="swiper-pagination swiper-pagination-' . $id . ' swm-hide-'. $dots_responsive  . '"></div>';
            }

            $navigation .= $arrowLeft . $arrowRight . $dotNavigation;

        }

        return $navigation;

    }
}