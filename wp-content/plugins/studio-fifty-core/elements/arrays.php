<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! function_exists( 'mk_arrays' ) ) {
    function mk_arrays( $type ) {
        $options = '';
        switch ( $type ) {

             case 'additional_params':
                $options = array(
                    ''         => esc_html__( 'No', 'studio-fifty-core' ),
                    'posts'    => esc_html__( 'Posts', 'studio-fifty-core' ),
                    'category' => esc_html__( 'Category', 'studio-fifty-core' ),
                );
                break;

            case 'align_flex_tmb':
                $options = array(
                    'flex-start' => ['title' => esc_html__( 'Top', 'studio-fifty-core' ), 'icon' => 'eicon-flex eicon-justify-start-h', ],
                    'center'     => ['title' => esc_html__( 'Middle', 'studio-fifty-core' ),     'icon' => 'eicon-flex eicon-justify-center-h', ],
                    'flex-end'   => ['title' => esc_html__( 'Bottom', 'studio-fifty-core' ),   'icon' => 'eicon-flex eicon-justify-end-h', ],
                );
                break;

            case 'align_flex':
                $options = array(
                    'flex-start' => ['title' => esc_html__( 'Flex Start', 'studio-fifty-core' ), 'icon' => 'eicon-flex eicon-justify-start-h', ],
                    'center'     => ['title' => esc_html__( 'Center', 'studio-fifty-core' ),     'icon' => 'eicon-flex eicon-justify-center-h', ],
                    'flex-end'   => ['title' => esc_html__( 'Flex End', 'studio-fifty-core' ),   'icon' => 'eicon-flex eicon-justify-end-h', ],
                );
                break;

            case 'align_flex_alt':
                $options = array(
                    'flex-start' => ['title' => esc_html__( 'Left', 'studio-fifty-core' ), 'icon' => 'eicon-flex eicon-justify-start-h', ],
                    'center'     => ['title' => esc_html__( 'Center', 'studio-fifty-core' ),'icon' => 'eicon-flex eicon-justify-center-h', ],
                    'flex-end'   => ['title' => esc_html__( 'Right', 'studio-fifty-core' ), 'icon' => 'eicon-flex eicon-justify-end-h', ],
                );
                break;

            case 'align_left_right':
                $options = array(
                     'left'  => ['title' => esc_html__( 'Left', 'studio-fifty-core' ),  'icon' => 'eicon-h-align-left' ],
                     'right' => ['title' => esc_html__( 'Right', 'studio-fifty-core' ), 'icon' => 'eicon-h-align-right' ],
                );
                break;

            case 'vertical_alignment':
                $options = array(
                    'top'    => ['title' => esc_html__( 'Top', 'studio-fifty-core' ),    'icon' => 'eicon-v-align-top', ],
                    'middle' => ['title' => esc_html__( 'Center', 'studio-fifty-core' ), 'icon' => 'eicon-v-align-middle', ],
                    'bottom' => ['title' => esc_html__( 'Bottom', 'studio-fifty-core' ), 'icon' => 'eicon-v-align-bottom', ],
                );
                break;

            case 'horizontal_alignment':
                $options = array(
                    'left'   => ['title' => esc_html__( 'Left', 'studio-fifty-core' ),   'icon' => 'eicon-h-align-left', ],
                    'center' => ['title' => esc_html__( 'Center', 'studio-fifty-core' ), 'icon' => 'eicon-h-align-center', ],
                    'right'  => ['title' => esc_html__( 'Right', 'studio-fifty-core' ),  'icon' => 'eicon-h-align-right', ],
                );
                break;

            case 'text_align_all':
                $options = array(
                    'left'    => ['title' => esc_html__( 'Left', 'studio-fifty-core' ),    'icon' => 'eicon-text-align-left', ],
                    'center'  => ['title' => esc_html__( 'Center', 'studio-fifty-core' ),  'icon' => 'eicon-text-align-center', ],
                    'right'   => ['title' => esc_html__( 'Right', 'studio-fifty-core' ),   'icon' => 'eicon-text-align-right', ],
                    'justify' => ['title' => esc_html__( 'justify', 'studio-fifty-core' ), 'icon' => 'eicon-text-align-justify', ],
                );
                break;

            case 'text_align':
                $options = array(
                    'left'    => ['title' => esc_html__( 'Left', 'studio-fifty-core' ),    'icon' => 'eicon-text-align-left', ],
                    'center'  => ['title' => esc_html__( 'Center', 'studio-fifty-core' ),  'icon' => 'eicon-text-align-center', ],
                    'right'   => ['title' => esc_html__( 'Right', 'studio-fifty-core' ),   'icon' => 'eicon-text-align-right', ],
                );
                break;

            case 'text_align_left_right':
                $options = array(
                     'left'  => ['title' => esc_html__( 'Left', 'studio-fifty-core' ),  'icon' => 'eicon-text-align-left' ],
                     'right' => ['title' => esc_html__( 'Right', 'studio-fifty-core' ), 'icon' => 'eicon-text-align-right' ],
                );
                break;

            case 'title_tag':
                $options = array(
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                    'div'  => 'DIV',
                    'p'  => 'P',
                );
                break;

            case 'orderby':
                $options = array(
                    'date'       => esc_html__( 'Date', 'studio-fifty-core' ),
                    'ID'         => esc_html__( 'ID', 'studio-fifty-core' ),
                    'title'      => esc_html__( 'Title', 'studio-fifty-core' ),
                    'rand'       => esc_html__( 'Random', 'studio-fifty-core' ),
                    'menu_order' => esc_html__( 'Menu Order', 'studio-fifty-core' ),
                );
                break;

            case 'order':
                $options = array(
                    'DESC' => esc_html__( 'Descending', 'studio-fifty-core' ),
                    'ASC'  => esc_html__( 'Ascending', 'studio-fifty-core' ),
                );
                break;

            case 'pagination_type':
                $options = array(
                    'no-pagination'    => esc_html__( 'No Pagination', 'studio-fifty-core' ),
                    'standard'         => esc_html__( 'Standard', 'studio-fifty-core' ),
                    'load-more'        => esc_html__( 'Load More', 'studio-fifty-core' ),
                    'infinite-scroll'  => esc_html__( 'Infinite Scroll', 'studio-fifty-core' ),
                );
                break;

            case 'border_style':
                $options = array(
                    'none'   => esc_html__( 'None', 'studio-fifty-core' ),
                    'solid'  => esc_html__( 'Solid', 'studio-fifty-core' ),
                    'double' => esc_html__( 'Double', 'studio-fifty-core' ),
                    'dotted' => esc_html__( 'Dotted', 'studio-fifty-core' ),
                    'dashed' => esc_html__( 'Dashed', 'studio-fifty-core' ),
                );
                break;

            case 'responsive_support':
                $options = array(
                    'none'   => esc_html__( 'Nothing', 'studio-fifty-core' ),
                    'tablet' => esc_html__( 'Tablet', 'studio-fifty-core' ),
                    'mobile' => esc_html__( 'Mobile', 'studio-fifty-core' ),
                );
                break;

            case 'icon_type':
                $options = array(
                    'none'   => ['title' => esc_html__( 'None', 'studio-fifty-core' ),   'icon'  => 'fa fa-ban', ],
                    'icon'   => ['title' => esc_html__( 'Icon', 'studio-fifty-core' ),   'icon'  => 'fa fa-star', ],
                    'image'  => ['title' => esc_html__( 'Image', 'studio-fifty-core' ),  'icon'  => 'fa fa-picture-o', ],
                    'number' => ['title' => esc_html__( 'Number', 'studio-fifty-core' ), 'icon'  => 'fa fa-hashtag', ],
                );
                break;

            case 'position':
                $options = array(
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
                break;

            case 'tablet_mobile':
                $options = array(
                    'tablet'    => esc_html__( 'Tablet', 'studio-fifty-core' ),
                    'mobile'    => esc_html__( 'Mobile', 'studio-fifty-core' ),
                );
                break;

            case 'device_stack':
                $options = array(
                    'none'    => esc_html__( 'None', 'studio-fifty-core' ),
                    'desktop' => esc_html__( 'Desktop', 'studio-fifty-core' ),
                    'tablet'  => esc_html__( 'Tablet', 'studio-fifty-core' ),
                    'mobile'  => esc_html__( 'Mobile', 'studio-fifty-core' ),
                );
                break;

            case 'grid_masonry':
                $options = array(
                    'grid' => esc_html__( 'Grid', 'studio-fifty-core' ),
                    'masonry' => esc_html__( 'Masonry', 'studio-fifty-core' )
                );
                break;

            case 'image_or_icon':
                $options = array(
                    'img'     => ['title' => esc_html__( 'Image', 'studio-fifty-core' ), 'icon'  => 'fa fa-picture-o', ],
                    'icon'    => ['title' => esc_html__( 'Icon', 'studio-fifty-core' ),  'icon'  => 'fa fa-info-circle', ],
                );
                break;

            case 'hover_animation':
                $options = array(
                    ''                => esc_html__( 'None', 'studio-fifty-core' ),
                    'grow'            => esc_html__( 'Grow', 'studio-fifty-core' ),
                    'float'           => esc_html__( 'Float', 'studio-fifty-core' ),
                    'sink'            => esc_html__( 'Sink', 'studio-fifty-core' ),
                    'wobble-vertical' => esc_html__( 'Wobble Vertical', 'studio-fifty-core' ),
                );
                break;

            case 'breadkpoints_items':
                $options = array('1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', );
                break;

            case 'column4':
                $options = array('1' => '1', '2' => '2', '3' => '3', '4' => '4' );
                break;

            case 'column5':
                $options = array('1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5' );
                break;

            case 'column6':
                $options = array('1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' );
                break;

            case 'columns8':
                $options = array('1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8' );
                break;

            case 'content_type':
                $options = array(
                            'content'  => esc_html__( 'Content', 'studio-fifty-core' ),
                            'image'    => esc_html__( 'Image', 'studio-fifty-core' ),
                            'section'  => esc_html__( 'Saved Section', 'studio-fifty-core' ),
                            'widget'   => esc_html__( 'Saved Widget', 'studio-fifty-core' ),
                            'template' => esc_html__( 'Saved Page Template', 'studio-fifty-core' ),
                        );
                break;

        }

        return $options;
    }
}