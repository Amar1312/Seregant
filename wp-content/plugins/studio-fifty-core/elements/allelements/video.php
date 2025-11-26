<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Mk_Video extends \Elementor\Widget_Base {

    public function get_name()           { return 'mk_video'; }
    public function get_title()          { return esc_html__( 'video', 'studio-fifty-core' ); }
    public function get_icon()           { return 'mk-el-icon eicon-youtube'; }
    public function get_categories()     { return ['mk-general-elements']; }
    public function get_keywords()       { return [ 'theme','video', 'youtube', 'vimeo']; }
    public function get_style_depends()  { return ['mk-core-main']; }
    public function get_script_depends() { return ['mk-video-subscribe', 'mk-widgets' ]; }

    protected function register_controls() {
        $this->register_video_content();
        $this->register_overlay_content();
        $this->register_video_icon_style();
        $this->register_video_subscribe_bar();
    }

    protected function register_video_content() {

        mk_elem_start_ctrl($this, 'section_video', 'Video');

            $this->add_control(
                'video_type',
                [
                    'label'   => esc_html__( 'Video Type', 'studio-fifty-core' ),
                    'type'    => \Elementor\Controls_Manager::SELECT,
                    'default' => 'youtube',
                    'options' => [
                        'youtube' => esc_html__( 'YouTube', 'studio-fifty-core' ),
                        'vimeo'   => esc_html__( 'Vimeo', 'studio-fifty-core' ),
                    ],
                ]
            );

            $default_youtube = apply_filters( 'mk_video_default_youtube_link', 'https://www.youtube.com/watch?v=1MMPlZuvEPs' );
            $default_vimeo = apply_filters( 'mk_video_default_vimeo_link', 'https://vimeo.com/13017242' );

            $this->add_control(
                'youtube_link',
                [
                    'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                    'type'        => \Elementor\Controls_Manager::TEXT,
                    'dynamic'     => [
                        'active'     => true,
                        'categories' => [
                            \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY,
                            \Elementor\Modules\DynamicTags\Module::URL_CATEGORY,
                        ],
                    ],
                    'default'     => $default_youtube,
                    'label_block' => true,
                    'condition'   => [
                        'video_type' => 'youtube',
                    ],
                ]
            );
            $this->add_control(
                'youtube_link_doc',
                [
                    'type'            => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'             => sprintf( __( '<b>Note:</b>Please add standard URL of YouTube video. Share URL will not work. Below are valid and invalid URL examples.</br></br><b>Valid:</b>&nbsp;https://www.youtube.com/watch?v=1MMPlZuvEPs</br><b>Invalid:</b>&nbsp;https://youtu.be/1MMPlZuvEPs', 'studio-fifty-core' ) ),
                    'content_classes' => 'mk-editor-doc',
                    'condition'       => [
                        'video_type' => 'youtube',
                    ],
                    'separator'       => 'none',
                ]
            );

            $this->add_control(
                'vimeo_link',
                [
                    'label'       => esc_html__( 'Link', 'studio-fifty-core' ),
                    'type'        => \Elementor\Controls_Manager::TEXT,
                    'dynamic'     => [
                        'active'     => true,
                        'categories' => [
                            \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY,
                            \Elementor\Modules\DynamicTags\Module::URL_CATEGORY,
                        ],
                    ],
                    'default'     => $default_vimeo,
                    'label_block' => true,
                    'condition'   => [
                        'video_type' => 'vimeo',
                    ],
                ]
            );
            $this->add_control(
                'vimeo_link_doc',
                [
                    'type'            => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'             => sprintf( __( '<b>Note:</b> Make sure you add the actual URL of the video and not the categorized URL.</br></br><b>Valid:</b>&nbsp;https://vimeo.com/13017242</br><b>Invalid:</b>&nbsp;https://vimeo.com/channels/staffpicks/13017242', 'studio-fifty-core' ) ),
                    'content_classes' => 'mk-editor-doc',
                    'condition'       => [
                        'video_type' => 'vimeo',
                    ],
                    'separator'       => 'none',
                ]
            );

            $this->add_control(
                'start',
                [
                    'label'       => esc_html__( 'Video Start Time', 'studio-fifty-core' ),
                    'type'        => \Elementor\Controls_Manager::NUMBER,
                    'description' => esc_html__( 'Specify a start time (in seconds)', 'studio-fifty-core' ),
                    'condition'   => [
                        'video_type' => [ 'youtube', 'vimeo' ],
                    ],
                ]
            );

            $this->add_control(
                'end',
                [
                    'label'       => esc_html__( 'Video End Time', 'studio-fifty-core' ),
                    'type'        => \Elementor\Controls_Manager::NUMBER,
                    'description' => esc_html__( 'Specify an end time (in seconds)', 'studio-fifty-core' ),
                    'condition'   => [
                        'video_type' => 'youtube',
                    ],
                ]
            );

            $this->add_control(
                'aspect_ratio',
                [
                    'label'        => esc_html__( 'Aspect Ratio', 'studio-fifty-core' ),
                    'type'         => \Elementor\Controls_Manager::SELECT,
                    'options'      => [
                        '16_9' => '16:9',
                        '4_3'  => '4:3',
                        '3_2'  => '3:2',
                    ],
                    'default'      => '16_9',
                    'prefix_class' => 'mk-aspect-ratio-',
                ]
            );

            $this->add_control(
                'heading_youtube',
                [
                    'label'     => esc_html__( 'Video Options', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::HEADING,
                    'separator' => 'before',
                ]
            );

            // YouTube.
            $this->add_control('yt_autoplay',[
                'label'   => esc_html__( 'Autoplay', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => ['video_type' => 'youtube']
            ]);

            $this->add_control(
                'yt_rel',
                [
                    'label'     => esc_html__( 'Related Videos From', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'default'   => 'no',
                    'options'   => [
                        'no'  => esc_html__( 'Current Video Channel', 'studio-fifty-core' ),
                        'yes' => esc_html__( 'Any Random Video', 'studio-fifty-core' ),
                    ],
                    'condition' => [
                        'video_type' => 'youtube',
                    ],
                ]
            );

            $this->add_control('yt_controls',[
                'label'   => esc_html__( 'Player Control', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['video_type' => 'youtube']
            ]);

            $this->add_control('yt_mute',[
                'label'   => esc_html__( 'Mute', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => ['video_type' => 'youtube']
            ]);

            $this->add_control('yt_modestbranding',[
                'label'   => esc_html__( 'Hide YouTube logo from the player', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => ['video_type'  => 'youtube', 'yt_controls' => 'yes',]
            ]);

            $this->add_control(
                'yt_privacy',
                [
                    'label'       => esc_html__( 'Privacy Mode', 'studio-fifty-core' ),
                    'type'        => \Elementor\Controls_Manager::SWITCHER,
                    'description' => esc_html__( 'When enabled, YouTube won\'t store information about visitors to on your site unless visitors interact with the video.', 'studio-fifty-core' ),
                    'condition'   => [
                        'video_type' => 'youtube',
                    ],
                ]
            );

            // Vimeo.
            $this->add_control('vimeo_autoplay',[
                'label'   => esc_html__( 'Autoplay', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => ['video_type' => 'vimeo']
            ]);

            $this->add_control('vimeo_loop',[
                'label'   => esc_html__( 'Loop', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => ['video_type' => 'vimeo']
            ]);

            $this->add_control('vimeo_muted',[
                'label'   => esc_html__( 'Mute', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => ['video_type' => 'vimeo']
            ]);

            $this->add_control('vimeo_title',[
                'label'   => esc_html__( 'Intro Title', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['video_type' => 'vimeo']
            ]);

            $this->add_control('vimeo_portrait',[
                'label'   => esc_html__( 'Intro Portrait', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['video_type' => 'vimeo']
            ]);

            $this->add_control('vimeo_byline',[
                'label'   => esc_html__( 'Intro Byline', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['video_type' => 'vimeo']
            ]);

            $this->add_control(
                'vimeo_color',
                [
                    'label'     => esc_html__( 'Controls Color', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::COLOR,
                    'default'   => '',
                    'selectors' => [
                        '{{WRAPPER}} .mk-video-vimeo-title a'  => 'color: {{VALUE}}',
                        '{{WRAPPER}} .mk-video-vimeo-byline,
                        {{WRAPPER}} .mk-video-vimeo-byline a' => 'color: {{VALUE}}',
                        '{{WRAPPER}} .mk-video-vimeo-title a:hover' => 'color: {{VALUE}}',
                        '{{WRAPPER}} .mk-video-vimeo-byline a:hover' => 'color: {{VALUE}}',
                        '{{WRAPPER}} .mk-video-vimeo-title a:focus' => 'color: {{VALUE}}',
                        '{{WRAPPER}} .mk-video-vimeo-byline a:focus' => 'color: {{VALUE}}',
                    ],
                    'condition' => [
                        'video_type' => 'vimeo',
                    ],
                ]
            );

            $this->add_control('video_double_click',[
                'label'   => esc_html__( 'Enable Double Click on Mobile', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
            ]);

            $this->add_control(
                'video_double_click_doc',
                [
                    'type'            => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'             => esc_html__( 'Turn on this option if you are not able to see custom thumbnail or overlay color on Mobile.', 'studio-fifty-core' ),
                    'content_classes' => 'mk-editor-doc',
                ]
            );

        $this->end_controls_section();
    }

    protected function register_overlay_content() {

        mk_elem_start_ctrl($this, 'section_image_overlay', 'Thumbnail & Overlay');

            $this->add_control(
                'yt_thumbnail_size',
                [
                    'label'     => esc_html__( 'Thumbnail Size', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
                        'maxresdefault' => esc_html__( 'Maximum Resolution', 'studio-fifty-core' ),
                        'hqdefault'     => esc_html__( 'High Quality', 'studio-fifty-core' ),
                        'mqdefault'     => esc_html__( 'Medium Quality', 'studio-fifty-core' ),
                        'sddefault'     => esc_html__( 'Standard Quality', 'studio-fifty-core' ),
                    ],
                    'default'   => 'maxresdefault',
                    'condition' => [
                        'video_type' => 'youtube',
                    ],
                ]
            );

            $this->add_control('show_image_overlay',[
                'label'   => esc_html__( 'Custom Thumbnail', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
            ]);

            $this->add_control(
                'image_overlay',
                [
                    'label'     => esc_html__( 'Select Image', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::MEDIA,
                    'default'   => [
                        'url' => MK_DIR_URL .'elements/images/choose-img.jpg',
                    ],
                    'dynamic'   => [
                        'active' => true,
                    ],
                    'condition' => [
                        'show_image_overlay' => 'yes',
                    ],
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Image_Size::get_type(),
                [
                    'name'      => 'image_overlay',
                    'default'   => 'full',
                    'separator' => 'none',
                    'condition' => [
                        'show_image_overlay' => 'yes',
                    ],
                ]
            );

            $this->add_control(
                'image_overlay_color',
                [
                    'label'     => esc_html__( 'Overlay Color', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .mk-video-container:before' => 'background: {{VALUE}}',
                    ],
                ]
            );

        $this->end_controls_section();
    }

    protected function register_video_icon_style() {

        mk_elem_start_ctrl($this, 'section_play_icon', 'Play Button');

            $this->add_control(
                'play_source',
                [
                    'label'   => esc_html__( 'Image/Icon', 'studio-fifty-core' ),
                    'type'    => \Elementor\Controls_Manager::CHOOSE,
                    'options' => [
                        'default' => [
                            'title' => esc_html__( 'Default', 'studio-fifty-core' ),
                            'icon'  => 'eicon-play',
                        ],
                        'img'     => [
                            'title' => esc_html__( 'Image', 'studio-fifty-core' ),
                            'icon'  => 'eicon-image',
                        ],
                        'icon'    => [
                            'title' => esc_html__( 'Icon', 'studio-fifty-core' ),
                            'icon'  => 'eicon-star',
                        ],
                    ],
                    'default' => 'icon',
                ]
            );

            $this->add_control(
                'play_img',
                [
                    'label'     => esc_html__( 'Select Image', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::MEDIA,
                    'default'   => [
                        'url' => MK_DIR_URL .'elements/images/choose-img.jpg',
                    ],
                    'condition' => [
                        'play_source' => 'img',
                    ],
                ]
            );

            $this->add_control(
                'play_icon',
                [
                    'label' => esc_html__( 'Icon', 'studio-fifty-core' ),
                    'type' => \Elementor\Controls_Manager::ICONS,
                    'default' => [
                        'value' => 'fas fa-play-circle',
                        'library' => 'fa-solid',
                    ],
                    'condition' => [
                        'play_source' => 'icon',
                    ],
                ]
            );

            $this->add_responsive_control(
                'play_icon_size',
                [
                    'label'     => esc_html__( 'Size', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::SLIDER,
                    'range'     => [
                        'px' => [
                            'min' => 10,
                            'max' => 700,
                        ],
                    ],
                    'default'   => [
                        'size' => 72,
                        'unit' => 'px',
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .mk-video-play-icon.mk-icon' => 'font-size: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}} .mk-video-play-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}} .mk-video-play-icon > img' => 'width: {{SIZE}}{{UNIT}};',
                        '{{WRAPPER}} .mk-video-play-icon.mk-video__vimeo-play' => 'width: auto; height: auto;',
                        '{{WRAPPER}} .mk-video-vimeo-icon-bg' => 'width: {{SIZE}}{{UNIT}};',
                    ],
                ]
            );

            $this->add_control(
                'hover_animation_img',
                [
                    'label'     => esc_html__( 'Hover Animation', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'default'   => '',
                    'options'   => [
                        ''                => esc_html__( 'None', 'studio-fifty-core' ),
                        'grow'            => esc_html__( 'Grow', 'studio-fifty-core' ),
                        'float'           => esc_html__( 'Float', 'studio-fifty-core' ),
                        'sink'            => esc_html__( 'Sink', 'studio-fifty-core' ),
                        'wobble-vertical' => esc_html__( 'Wobble Vertical', 'studio-fifty-core' ),
                    ],
                    'condition' => [
                        'play_source' => 'img',
                    ],
                ]
            );

            $this->start_controls_tabs( 'tabs_style' );

                $this->start_controls_tab(
                    'tab_normal',
                    [
                        'label'     => esc_html__( 'Normal', 'studio-fifty-core' ),
                        'condition' => [
                            'play_icon!'  => '',
                            'play_source' => 'icon',
                        ],
                    ]
                );

                    $this->add_control(
                        'play_icon_color',
                        [
                            'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                            'type'      => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .mk-video-play-icon' => 'color: {{VALUE}}',
                                '{{WRAPPER}} .mk-video-play-icon svg' => 'fill: {{VALUE}}',
                            ],
                            'condition' => [
                                'play_icon!'  => '',
                                'play_source' => 'icon',
                            ],
                        ]
                    );

                    $this->add_group_control(
                        \Elementor\Group_Control_Text_Shadow::get_type(),
                        [
                            'name'      => 'play_icon_text_shadow',
                            'selector'  => '{{WRAPPER}} .mk-video-play-icon',
                            'condition' => [
                                'play_icon!'  => '',
                                'play_source' => 'icon',
                            ],
                        ]
                    );

                $this->end_controls_tab();

                $this->start_controls_tab(
                    'tab_hover',
                    [
                        'label'     => esc_html__( 'Hover', 'studio-fifty-core' ),
                        'condition' => [
                            'play_icon!'  => '',
                            'play_source' => 'icon',
                        ],
                    ]
                );

                    $this->add_control(
                        'play_icon_hover_color',
                        [
                            'label'     => esc_html__( 'Color', 'studio-fifty-core' ),
                            'type'      => \Elementor\Controls_Manager::COLOR,
                            'selectors' => [
                                '{{WRAPPER}} .mk-video-container:hover .mk-video-play-icon' => 'color: {{VALUE}}',
                                '{{WRAPPER}} .mk-video-container:hover .mk-video-play-icon svg' => 'fill: {{VALUE}}',

                            ],
                            'condition' => [
                                'play_icon!'  => '',
                                'play_source' => 'icon',
                            ],
                        ]
                    );

                    $this->add_group_control(
                        \Elementor\Group_Control_Text_Shadow::get_type(),
                        [
                            'name'      => 'play_icon_hover_text_shadow',
                            'selector'  => '{{WRAPPER}} .mk-video-container:hover .mk-video-play-icon',
                            'condition' => [
                                'play_icon!'  => '',
                                'play_source' => 'icon',
                            ],
                        ]
                    );

                    $this->add_control(
                        'hover_animation',
                        [
                            'label'     => esc_html__( 'Hover Animation', 'studio-fifty-core' ),
                            'type'      => \Elementor\Controls_Manager::SELECT,
                            'default'   => '',
                            'options'   => [
                                ''                => esc_html__( 'None', 'studio-fifty-core' ),
                                'grow'            => esc_html__( 'Grow', 'studio-fifty-core' ),
                                'float'           => esc_html__( 'Float', 'studio-fifty-core' ),
                                'sink'            => esc_html__( 'Sink', 'studio-fifty-core' ),
                                'wobble-vertical' => esc_html__( 'Wobble Vertical', 'studio-fifty-core' ),
                            ],
                            'condition' => [
                                'play_icon!'  => '',
                                'play_source' => 'icon',
                            ],
                        ]
                    );

                $this->end_controls_tab();

            $this->end_controls_tabs();

            $this->add_control(
                'default_play_icon_color',
                [
                    'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .mk-video-youtube-icon-bg, {{WRAPPER}} .mk-video-vimeo-icon-bg' => 'fill: {{VALUE}}',
                    ],
                    'condition' => [
                        'play_source' => 'default',
                    ],
                ]
            );

            $this->add_control(
                'default_play_icon_hover_color',
                [
                    'label'     => esc_html__( 'Hover Background Color', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .mk-video-container:hover .mk-video-play-icon .mk-video-youtube-icon-bg, {{WRAPPER}} .mk-video-container:hover .mk-video-play-icon .mk-video-vimeo-icon-bg' => 'fill: {{VALUE}}',
                    ],
                    'condition' => [
                        'play_source' => 'default',
                    ],
                ]
            );

            $this->add_control(
                'default_hover_animation',
                [
                    'label'     => esc_html__( 'Hover Animation', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'default'   => '',
                    'options'   => [
                        ''                => esc_html__( 'None', 'studio-fifty-core' ),
                        'grow'            => esc_html__( 'Grow', 'studio-fifty-core' ),
                        'float'           => esc_html__( 'Float', 'studio-fifty-core' ),
                        'sink'            => esc_html__( 'Sink', 'studio-fifty-core' ),
                        'wobble-vertical' => esc_html__( 'Wobble Vertical', 'studio-fifty-core' ),
                    ],
                    'condition' => [
                        'play_source' => 'default',
                    ],
                ]
            );

        $this->end_controls_section();
    }

    protected function register_video_subscribe_bar() {

        mk_elem_start_ctrl($this, 'section_subscribe_bar', 'YouTube Subscribe Bar',false, ['video_type' => 'youtube']);

            $this->add_control('subscribe_bar',[
                'label'   => esc_html__( 'Enable Subscribe Bar', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'condition' => ['video_type' => 'youtube']
            ]);

            $this->add_control(
                'subscribe_bar_select',
                [
                    'label'     => esc_html__( 'Select', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
                        'channel_name' => esc_html__( 'Use Channel Name', 'studio-fifty-core' ),
                        'channel_id'   => esc_html__( 'Use Channel ID', 'studio-fifty-core' ),
                    ],
                    'default'   => 'channel_id',
                    'condition' => [
                        'video_type'    => 'youtube',
                        'subscribe_bar' => 'yes',
                    ],
                ]
            );

            $this->add_control(
                'subscribe_bar_channel_name',
                [
                    'label'       => esc_html__( 'YouTube Channel Name', 'studio-fifty-core' ),
                    'type'        => \Elementor\Controls_Manager::TEXT,
                    'default'     => 'Softwebmedia',
                    'label_block' => true,
                    'condition'   => [
                        'video_type'           => 'youtube',
                        'subscribe_bar'        => 'yes',
                        'subscribe_bar_select' => 'channel_name',
                    ],
                ]
            );

            $this->add_control(
                'subscribe_bar_channel_id',
                [
                    'label'       => esc_html__( 'YouTube Channel ID', 'studio-fifty-core' ),
                    'type'        => \Elementor\Controls_Manager::TEXT,
                    'default'     => 'UCaT0xMWf69ow3DGXqFfPqlg',
                    'label_block' => true,
                    'condition'   => [
                        'video_type'           => 'youtube',
                        'subscribe_bar'        => 'yes',
                        'subscribe_bar_select' => 'channel_id',
                    ],
                ]
            );



            $this->add_control(
                'subscribe_channel_id_doc',
                [
                    'type'            => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'             => esc_html__( 'If your YouTube channel has custom URL then you can use channel name otherwise we suggest to enter channel ID.', 'studio-fifty-core' ),
                    'content_classes' => 'mk-editor-doc',
                    'condition'       => [
                        'video_type'           => 'youtube',
                        'subscribe_bar'        => 'yes',
                        'subscribe_bar_select' => 'channel_name',
                    ],
                ]
            );

            $mkChannelID_link_start = '<a href="https://www.youtube.com/results?search_query=how+to+find+channel+youtube+channel+id+english&sp=EgIIBQ%253D%253D" target="_blank" rel="noopener">';
            $mkChannelID_link_end = '</a>';

            $this->add_control(
                'subscribe_channel_name_doc',
                [
                    'type'            => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'             => sprintf( __( '%1$s Click Here %2$s to find your YouTube Channel ID.', 'studio-fifty-core' ), $mkChannelID_link_start, $mkChannelID_link_end),
                    'content_classes' => 'mk-editor-doc',
                    'condition'       => [
                        'video_type'           => 'youtube',
                        'subscribe_bar'        => 'yes',
                        'subscribe_bar_select' => 'channel_id',
                    ],
                ]
            );


            $this->add_control(
                'subscribe_bar_channel_text',
                [
                    'label'       => esc_html__( 'Subscribe to Channel Text', 'studio-fifty-core' ),
                    'type'        => \Elementor\Controls_Manager::TEXT,
                    'default'     => 'Subscribe to our YouTube Channel',
                    'label_block' => true,
                    'condition'   => [
                        'video_type'    => 'youtube',
                        'subscribe_bar' => 'yes',
                    ],
                ]
            );

            $this->add_control('subscribe_count',[
                'label'   => esc_html__( 'Show Subscribers Count', 'studio-fifty-core' ),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['video_type' => 'youtube','subscribe_bar' => 'yes']
            ]);

            $this->add_control(
                'subscribe_bar_color',
                [
                    'label'     => esc_html__( 'Text Color', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .mk-video-subscribe-bar-prefix' => 'color: {{VALUE}}',
                    ],
                    'condition' => [
                        'video_type'    => 'youtube',
                        'subscribe_bar' => 'yes',
                    ],
                ]
            );

            $this->add_control(
                'subscribe_bar_bgcolor',
                [
                    'label'     => esc_html__( 'Background Color', 'studio-fifty-core' ),
                    'type'      => \Elementor\Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .mk-video-subscribe-bar' => 'background-color: {{VALUE}}',
                    ],
                    'condition' => [
                        'video_type'    => 'youtube',
                        'subscribe_bar' => 'yes',
                    ],
                ]
            );

            $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                    'name'      => 'subscribe_bar_typography',
                    'selector'  => '{{WRAPPER}} .mk-video-subscribe-bar-prefix',
                    'condition' => [
                        'video_type'    => 'youtube',
                        'subscribe_bar' => 'yes',
                    ],
                ]
            );

            $this->add_responsive_control(
                'subscribe_bar_padding',
                [
                    'label'      => esc_html__( 'Padding', 'studio-fifty-core' ),
                    'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors'  => [
                        '{{WRAPPER}} .mk-video-subscribe-bar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                    'condition'  => [
                        'video_type'    => 'youtube',
                        'subscribe_bar' => 'yes',
                    ],
                ]
            );

            $this->add_control(
                'subscribe_bar_responsive',
                [
                    'label'        => esc_html__( 'Stack on', 'studio-fifty-core' ),
                    'description'  => esc_html__( 'Choose a breakpoint where the subscribe bar content will stack.', 'studio-fifty-core' ),
                    'type'         => \Elementor\Controls_Manager::SELECT,
                    'default'      => 'none',
                    'options'      => [
                        'none'    => esc_html__( 'None', 'studio-fifty-core' ),
                        'desktop' => esc_html__( 'Desktop', 'studio-fifty-core' ),
                        'tablet'  => esc_html__( 'Tablet', 'studio-fifty-core' ),
                        'mobile'  => esc_html__( 'Mobile', 'studio-fifty-core' ),
                    ],
                    'condition'    => [
                        'video_type'    => 'youtube',
                        'subscribe_bar' => 'yes',
                    ],
                    'prefix_class' => 'mk-subscribe-responsive-',
                    'separator'    => 'before',
                ]
            );

            if ( is_rtl() ) {

                $this->add_responsive_control(
                    'subscribe_bar_spacing',
                    [
                        'label'      => esc_html__( 'Spacing', 'studio-fifty-core' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => [ 'px' ],
                        'range'      => [
                            'px' => [
                                'min' => 0,
                                'max' => 50,
                            ],
                        ],
                        'selectors'  => [
                            '{{WRAPPER}} .mk-video-subscribe-bar-prefix ' => 'margin-left: {{SIZE}}{{UNIT}};',
                            '{{WRAPPER}}.mk-subscribe-responsive-desktop .mk-video-subscribe-bar-prefix ' => 'margin-bottom: {{SIZE}}{{UNIT}}; margin-left: 0px;',
                            '(tablet){{WRAPPER}}.mk-subscribe-responsive-tablet .mk-video-subscribe-bar-prefix ' => 'margin-bottom: {{SIZE}}{{UNIT}}; margin-left: 0px;',
                            '(mobile){{WRAPPER}}.mk-subscribe-responsive-mobile .mk-video-subscribe-bar-prefix ' => 'margin-bottom: {{SIZE}}{{UNIT}}; margin-left: 0px;',
                        ],
                        'condition'  => [
                            'video_type'    => 'youtube',
                            'subscribe_bar' => 'yes',
                        ],
                    ]
                );

            } else {

                $this->add_responsive_control(
                    'subscribe_bar_spacing',
                    [
                        'label'      => esc_html__( 'Spacing', 'studio-fifty-core' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => [ 'px' ],
                        'range'      => [
                            'px' => [
                                'min' => 0,
                                'max' => 50,
                            ],
                        ],
                        'selectors'  => [
                            '{{WRAPPER}} .mk-video-subscribe-bar-prefix ' => 'margin-right: {{SIZE}}{{UNIT}};',
                            '{{WRAPPER}}.mk-subscribe-responsive-desktop .mk-video-subscribe-bar-prefix ' => 'margin-bottom: {{SIZE}}{{UNIT}}; margin-right: 0px;',
                            '(tablet){{WRAPPER}}.mk-subscribe-responsive-tablet .mk-video-subscribe-bar-prefix ' => 'margin-bottom: {{SIZE}}{{UNIT}}; margin-right: 0px;',
                            '(mobile){{WRAPPER}}.mk-subscribe-responsive-mobile .mk-video-subscribe-bar-prefix ' => 'margin-bottom: {{SIZE}}{{UNIT}}; margin-right: 0px;',
                        ],
                        'condition'  => [
                            'video_type'    => 'youtube',
                            'subscribe_bar' => 'yes',
                        ],
                    ]
                );

            }

        $this->end_controls_section();
    }

    protected function get_video_thumb( $id ) {

        if ( '' == $id ) {
            return '';
        }

        $settings = $this->get_settings_for_display();
        $thumb    = '';

        if ( 'yes' == $settings['show_image_overlay'] ) {

            $thumb = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $settings['image_overlay']['id'], 'image_overlay', $settings );

        } else {

            if ( 'youtube' == $settings['video_type'] ) {

                $thumb = 'https://i.ytimg.com/vi/' . $id . '/' . apply_filters( 'mk_video_youtube_image_quality', $settings['yt_thumbnail_size'] ) . '.jpg';
            } else {
                // @codingStandardsIgnoreStart
                $vimeo = unserialize( @file_get_contents( "https://vimeo.com/api/v2/video/$id.php" ) );
                // @codingStandardsIgnoreEnd
                $thumb = str_replace( '_640', '_840', $vimeo[0]['thumbnail_large'] );
            }
        }

        return $thumb;
    }

    protected function get_video_id() {

        $settings = $this->get_settings_for_display();
        $id       = '';
        $url      = $settings[ $settings['video_type'] . '_link' ];

        if ( 'youtube' == $settings['video_type'] ) {

            if ( preg_match( '/[\\?\\&]v=([^\\?\\&]+)/', $url, $matches ) ) {
                $id = $matches[1];
            }
        } elseif ( 'vimeo' == $settings['video_type'] ) {

            $id = preg_replace( '/[^\/]+[^0-9]|(\/)/', '', rtrim( $url, '/' ) );
        }

        return $id;
    }

    protected function get_url( $params, $id ) {

        $settings = $this->get_settings_for_display();
        $url      = '';

        if ( 'vimeo' == $settings['video_type'] ) {

            $url = 'https://player.vimeo.com/video/';
        } else {

            $cookie = '';

            if ( 'yes' == $settings['yt_privacy'] ) {
                $cookie = '-nocookie';
            }
            $url = 'https://www.youtube' . $cookie . '.com/embed/';
        }

        $url = add_query_arg( $params, $url . $id );

        $url .= ( empty( $params ) ) ? '?' : '&';

        $url .= 'autoplay=1';

        if ( 'vimeo' == $settings['video_type'] && '' != $settings['start'] ) {

            $time = date( 'H\hi\ms\s', $settings['start'] );
            $url .= '#t=' . $time;
        }

        $url = apply_filters( 'mk_video_url_filter', $url, $id );

        return $url;
    }

    function get_header_wrap( $id ) {

        $settings = $this->get_settings_for_display();

        if ( 'vimeo' != $settings['video_type'] ) {
            return;
        }

        // @codingStandardsIgnoreStart
        $vimeo = unserialize( @file_get_contents( "https://vimeo.com/api/v2/video/$id.php" ) );
        // @codingStandardsIgnoreEnd
        if (
            'yes' == $settings['vimeo_portrait'] ||
            'yes' == $settings['vimeo_title'] ||
            'yes' == $settings['vimeo_byline']
        ) { ?>
        <div class="mk-video-vimeo-wrap">
            <?php if ( 'yes' == $settings['vimeo_portrait'] ) { ?>
            <div class="mk-video-vimeo-portrait">
                <a href="<?php $vimeo[0]['user_url']; ?>"><img src="<?php echo $vimeo[0]['user_portrait_huge']; ?>" alt=""></a>
            </div>
            <?php } ?>
            <?php
            if (
                'yes' == $settings['vimeo_title'] ||
                'yes' == $settings['vimeo_byline']
            ) {
                ?>
            <div class="mk-video-vimeo-headers">
                <?php if ( 'yes' == $settings['vimeo_title'] ) { ?>
                <div class="mk-video-vimeo-title">
                    <a href="<?php $settings['vimeo_link']; ?>"><?php echo $vimeo[0]['title']; ?></a>
                </div>
                <?php } ?>
                <?php if ( 'yes' == $settings['vimeo_byline'] ) { ?>
                <div class="mk-video-vimeo-byline">
                    <?php echo esc_html__( 'from ', 'studio-fifty-core' ); ?> <a href="<?php $settings['vimeo_link']; ?>"><?php echo $vimeo[0]['user_name']; ?></a>
                </div>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
        <?php } ?>
        <?php
    }

    protected function get_video_embed() {

        $settings       = $this->get_settings_for_display();
        $is_editor      = \Elementor\Plugin::instance()->editor->is_edit_mode();
        $id             = $this->get_video_id();
        $embed_param    = $this->get_embed_params();
        $src            = $this->get_url( $embed_param, $id );

        if ( 'yes' == $settings['video_double_click'] ) {
            $device = 'false';
        } else {
            $device = ( false !== ( stripos( $_SERVER['HTTP_USER_AGENT'], 'iPhone' ) ) ? 'true' : 'false' );
        }

        if ( 'youtube' == $settings['video_type'] ) {
            $autoplay = ( 'yes' == $settings['yt_autoplay'] ) ? '1' : '0';
        } else {
            $autoplay = ( 'yes' == $settings['vimeo_autoplay'] ) ? '1' : '0';
        }

        $this->add_render_attribute( 'video-outer', 'class', 'mk-video-container' );

        $this->add_render_attribute( 'video-outer', 'data-autoplay', $autoplay );
        $this->add_render_attribute( 'video-outer', 'data-device', $device );

        $this->add_render_attribute( 'video-wrapper', 'class', 'mk-video__play' );
        $this->add_render_attribute( 'video-wrapper', 'data-src', $src );

        $this->add_render_attribute( 'video-thumb', 'class', 'mk-video__thumb' );
        $this->add_render_attribute( 'video-thumb', 'loading', 'lazy' );
        $this->add_render_attribute( 'video-thumb', 'src', $this->get_video_thumb( $id ) );

        $this->add_render_attribute( 'video-play', 'class', 'mk-video-play-icon mk-icon swm-anim' );

        if ( 'default' == $settings['play_source'] ) {
            if ( 'youtube' == $settings['video_type'] ) {

                $html = '<svg height="100%" version="1.1" viewBox="0 0 68 48" width="100%"><path class="mk-video-youtube-icon-bg" d="m .66,37.62 c 0,0 .66,4.70 2.70,6.77 2.58,2.71 5.98,2.63 7.49,2.91 5.43,.52 23.10,.68 23.12,.68 .00,-1.3e-5 14.29,-0.02 23.81,-0.71 1.32,-0.15 4.22,-0.17 6.81,-2.89 2.03,-2.07 2.70,-6.77 2.70,-6.77 0,0 .67,-5.52 .67,-11.04 l 0,-5.17 c 0,-5.52 -0.67,-11.04 -0.67,-11.04 0,0 -0.66,-4.70 -2.70,-6.77 C 62.03,.86 59.13,.84 57.80,.69 48.28,0 34.00,0 34.00,0 33.97,0 19.69,0 10.18,.69 8.85,.84 5.95,.86 3.36,3.58 1.32,5.65 .66,10.35 .66,10.35 c 0,0 -0.55,4.50 -0.66,9.45 l 0,8.36 c .10,4.94 .66,9.45 .66,9.45 z" fill="#1f1f1e"></path><path d="m 26.96,13.67 18.37,9.62 -18.37,9.55 -0.00,-19.17 z" fill="#fff"></path><path d="M 45.02,23.46 45.32,23.28 26.96,13.67 43.32,24.34 45.02,23.46 z" fill="#ccc"></path></svg>';

            } elseif ( 'vimeo' == $settings['video_type'] ) {

                $this->add_render_attribute( 'video-play', 'class', 'mk-video__vimeo-play' );

                $html = '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="mk-video-vimeo-icon-bg" x="0px" y="0px" width="100%" height="100%" viewBox="0 14.375 95 66.25" enable-background="new 0 14.375 95 66.25" xml:space="preserve" fill="rgba(23,34,35,.75)"><path d="M12.5,14.375c-6.903,0-12.5,5.597-12.5,12.5v41.25c0,6.902,5.597,12.5,12.5,12.5h70c6.903,0,12.5-5.598,12.5-12.5v-41.25 c0-6.903-5.597-12.5-12.5-12.5H12.5z"/><polygon fill="#FFFFFF" points="39.992,64.299 39.992,30.701 62.075,47.5 "/></svg>';
            }
        } elseif ( 'icon' == $settings['play_source'] ) {

            ob_start();
            \Elementor\Icons_Manager::render_icon( $settings['play_icon'], [ 'aria-hidden' => 'true' ] );
            $html = ob_get_contents();
            ob_end_clean();

        } else {
            $html = '<img src="' . $settings['play_img']['url'] . '" alt="' . \Elementor\Control_Media::get_image_alt( $settings['play_img'] ) . '" loading="lazy" />';
        }

        if ( 'img' == $settings['play_source'] ) {
            $this->add_render_attribute( 'video-play', 'class', 'mk-animation-' . $settings['hover_animation_img'] );
        } elseif ( 'default' == $settings['play_source'] ) {
            $this->add_render_attribute( 'video-play', 'class', 'mk-animation-' . $settings['default_hover_animation'] );
        } else {
            $this->add_render_attribute( 'video-play', 'class', 'mk-animation-' . $settings['hover_animation'] );
        }

        ?>
        <div <?php echo $this->get_render_attribute_string( 'video-outer' ); ?>>
            <?php $this->get_header_wrap( $id ); ?>
            <div class="mk-video-holder">
                <div <?php echo $this->get_render_attribute_string( 'video-wrapper' ); ?>>
                    <img <?php echo $this->get_render_attribute_string( 'video-thumb' ); ?> />
                    <div <?php echo $this->get_render_attribute_string( 'video-play' ); ?>>
                        <?php echo $html; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        if ( 'youtube' == $settings['video_type'] && 'yes' == $settings['subscribe_bar'] ) {
            $channel_name     = ( '' != $settings['subscribe_bar_channel_name'] ) ? $settings['subscribe_bar_channel_name'] : '';
            $channel_id       = ( '' != $settings['subscribe_bar_channel_id'] ) ? $settings['subscribe_bar_channel_id'] : '';
            $youtube_text     = ( '' != $settings['subscribe_bar_channel_text'] ) ? $settings['subscribe_bar_channel_text'] : '';
            $subscriber_count = ( 'yes' == $settings['subscribe_count'] ) ? 'default' : 'hidden';
            ?>
            <div class="mk-video-subscribe-bar">
                <div class="mk-video-subscribe-bar-prefix"><?php echo $youtube_text; ?></div>
                <div class="mk-video-subscribe-bar-content">
                    <?php if ( false !== $is_editor ) { ?>
                        <script src="https://apis.google.com/js/platform.js"></script>
                    <?php } ?>
                    <?php if ( 'channel_name' == $settings['subscribe_bar_select'] ) { ?>
                        <div class="g-ytsubscribe" data-channel="<?php echo $channel_name; ?>" data-count="<?php echo $subscriber_count; ?>"></div>
                    <?php } elseif ( 'channel_id' == $settings['subscribe_bar_select'] ) { ?>
                        <div class="g-ytsubscribe" data-channelid="<?php echo $channel_id; ?>" data-count="<?php echo $subscriber_count; ?>"></div>
                    <?php } ?>
                </div>
            </div>
            <?php
        }
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if ( '' == $settings['youtube_link'] && 'youtube' == $settings['video_type'] ) { return ''; }
        if ( '' == $settings['vimeo_link'] && 'vimeo' == $settings['video_type'] )   { return ''; }

        $this->get_video_embed();
    }

    public function render_plain_content() {
        $settings = $this->get_settings_for_display();
        $url      = 'youtube' === $settings['video_type'] ? $settings['youtube_link'] : $settings['vimeo_link'];

        echo esc_url( $url );
    }

    public function get_embed_params() {

        $settings = $this->get_settings_for_display();
        $params = [];

        if ( 'youtube' === $settings['video_type'] ) {
            $youtube_options = [ 'autoplay', 'rel', 'controls', 'mute', 'modestbranding' ];

            foreach ( $youtube_options as $option ) {

                if ( 'autoplay' == $option ) {
                    if ( 'yes' === $settings['yt_autoplay'] ) {
                        $params[ $option ] = '1';
                    }
                    continue;
                }

                $value             = ( 'yes' === $settings[ 'yt_' . $option ] ) ? '1' : '0';
                $params[ $option ] = $value;
                $params['start']   = $settings['start'];
                $params['end']     = $settings['end'];
            }
        }

        if ( 'vimeo' === $settings['video_type'] ) {
            $vimeo_options = [ 'autoplay', 'loop', 'title', 'portrait', 'byline', 'muted' ];

            foreach ( $vimeo_options as $option ) {

                if ( 'autoplay' == $option ) {
                    if ( 'yes' === $settings['vimeo_autoplay'] ) {
                        $params[ $option ] = '1';
                    }
                    continue;
                }

                $value             = ( 'yes' === $settings[ 'vimeo_' . $option ] ) ? '1' : '0';
                $params[ $option ] = $value;
            }

            $params['color']     = str_replace( '#', '', $settings['vimeo_color'] );
            $params['autopause'] = '0';
        }

        return $params;
    }
}