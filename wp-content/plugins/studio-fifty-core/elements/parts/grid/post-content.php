<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<article <?php post_class( $item_classes ); if ( isset($appear_delay) && '' != $appear_delay ) { echo $appear_delay; } ?>><?php
    $date_status = '';
    if ( isset($show_date) && $show_date ) {
        $date_status = ' mk-post-date-on';
    }
?>
    <div class="mk-post-wrap<?php echo $date_status; ?>" >
    	<?php

            $postid = get_the_ID();
            $get_permalink = get_the_permalink();
            $postImageHtml = $mkPostDate = $mkPostCategory = '';

            // Post Image
            if ( has_post_thumbnail() && isset($show_image) && $show_image ) {

                $mk_attached_image = wp_get_attachment_url(get_post_thumbnail_id($postid));
                $post_thumbnail_id   = get_post_thumbnail_id($postid);

                if ( isset($masonry_on) && 'yes' === $masonry_on ) {
                    $post_img_size = 'full';
                }

                if (  'custom' === $post_img_size  ) {
                    $imgUrl = \Elementor\Group_Control_Image_Size::get_attachment_image_src( $post_thumbnail_id, 'post_img', $params );
                    if ( ! $imgUrl ) {
                        $imgUrl = $mk_attached_image;
                    }
                    $post_image = '<img src="'.esc_url($imgUrl).'" alt="" />';
                } else {
                    $post_image = wp_get_attachment_image( $post_thumbnail_id, $post_img_size);
                }

                if ( isset($show_date) && $show_date ) {
                    $mkPostDate .=  '<div class="mk-post-image-date"><span class="mk-post-image-date-day">' . get_the_time( 'd' ) . '</span><span class="mk-post-image-date-month">' . get_the_time( 'M' ) . '</span></div>';
                }

                if ( isset($show_category) && $show_category === 'over' ) {
                    $mkPostCategory .= '<div class="mk-post-image-category">' . get_the_term_list( get_the_ID(), 'category', '', '' ) . '</div>';
                }

                $postImageHtml .= '<div class="mk-post-image">' . $mkPostDate . $mkPostCategory . '
                                    <a href="' . esc_url( $get_permalink ) . '" class="mk-post-grid-image swm-anim">' . $post_image . '</a>
                                </div>';
            }

            if (isset($display_style) && $display_style === 'st1' ) { echo $postImageHtml; }

            ?>

    		<div class="mk-post-content">

                <?php

                    $metaHtml = '';

                    if ( isset($show_metas) && $show_metas ) {

                        $metaHtml .= '<div class="mk-post-meta highlight-text">';

                            if ( isset($show_date) && $show_date ) {
                                $date_link = empty( get_the_title() ) && ! is_single() ? get_the_permalink() : get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) );
                                $classes   = '';
                                if ( is_single() || is_page() || is_archive() ) { // This check is to prevent classes for Gutenberg block
                                    $classes = 'published updated';
                                }

                                $metaHtml .= '<a href="' . esc_url( $date_link ) . '" class="entry-date mk-post-date-list ' . esc_attr( $classes ) . '">' . get_the_time( get_option( 'date_format' ) ) . '</a><div class="mk-post-date-list-separator mk-post-meta-separator"></div>';

                            }

                            if ( isset($show_category) && $show_category === 'meta' ) {
                                $metaHtml .= get_the_term_list( get_the_ID(), 'category', '', '<span class="mk-post-meta-cat-separator"></span>' ) . '<div class="mk-post-meta-separator"></div>';
                            }

                            if ( isset($show_author) && $show_author ) {
                                $metaHtml .= '<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) )) . '" class="swm-info-author">' . get_the_author() . '</a><div class="mk-post-meta-separator"></div>';
                            }

                            if ( isset($show_comment_count) && $show_comment_count ) {
                                if ( comments_open() ) {
                                    $metaHtml .= '<a href="' . get_comments_link() . '" class="swm-info-comments-link">' . mk_get_comments_number(false) . '</a><div class="mk-post-meta-separator"></div>';
                                }
                            }

                        $metaHtml .= '</div>';

                }

                if (isset($meta_position) && $meta_position === 'above_title' ) { echo $metaHtml; }

                echo '<' . $title_tag . ' class="mk_post_title"><a href="' . $get_permalink . '">' . mk_short_text(get_the_title(),intval($title_length)) . '</a></'.$title_tag.'>';

                if (isset($meta_position) && $meta_position === 'below_title' ) { echo $metaHtml; }

                if (isset($display_style) && $display_style === 'st2' ) { echo $postImageHtml; }

                if ( isset($show_excerpt) && $show_excerpt ) {
                    echo '<div class="mk_post_excerpt">' . mk_short_text(get_the_excerpt(),intval($excerpt_length)) . '</div>';
                }

                if ( isset($button_text) && $button_text != '' ) { ?>
                    <div class="mk-post-button"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo wp_kses( $button_text,swm_kses_allowed_text() ) . mk_get_svg_icon( 'arrow', 'mk-post-button-arrow' ); ?></a></div>
                <?php } ?>

            </div>
    </div>
</article>