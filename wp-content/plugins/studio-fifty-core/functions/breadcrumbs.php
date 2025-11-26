<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! function_exists( 'mk_breadcrumb_trail' ) ) {
    function mk_breadcrumb_trail( $hide, $args = array() ) {

    	if (is_front_page()) { return; }

    	/* Create an empty variable for the breadcrumb. */
    	$mk_breadcrumb = '';

    	/* Set up the default arguments for the breadcrumb. */
    	$defaults = array(
    		'separator' => '',
    		'before' => '',
    		'after' => false,
    		'front_page' => false,
    		'show_home' => apply_filters( 'mk_breadcrumb_home_text', esc_html__('Home','studio-fifty-core') ),
    		'echo' => true
    	);

    	/* Allow singular post views to have a taxonomy's terms prefixing the trail. */
    	if ( is_singular() ) {
    		$post = get_queried_object();
    		$defaults["singular_{$post->post_type}_taxonomy"] = false;
    	}

    	/* Apply filters to the arguments. */
    	$args = apply_filters( 'breadcrumb_trail_args', $args );

    	/* Parse the arguments and extract them for easy variable naming. */
    	$args = wp_parse_args( $args, $defaults );

    	/* Get the trail items. */
    	$mk_bc_trail = mk_breadcrumb_trail_get_items( $args );

    	/* Connect the breadcrumb trail if there are items in the trail. */
    	if ( !empty( $mk_bc_trail ) && is_array( $mk_bc_trail ) ) {

    		/* Open the breadcrumb trail containers. */
    		$mk_breadcrumb = '<div class="mk-breadcrumbs swm-hide-'. $hide . '">';

    		/* If $before was set, wrap it in a container. */
    		$mk_breadcrumb .= ( !empty( $args['before'] ) ? '<span class="mk-bc-trail-before">' . esc_html($args['before']) . '</span> ' : '' );

    		/* Wrap the $mk_bc_trail['trail_end'] value in a container. */
    		$mk_get_post_format = get_post_format();
    		$mk_bc_title_char_length = 250;

    		if ( $mk_get_post_format == 'quote') {
    			$mk_bc_title_char_length = 50;
    		}

    		if ( !empty( $mk_bc_trail['trail_end'] ) ){
    			$mk_bc_trail['trail_end'] = '<span class="mk-bc-trail-end">' . substr($mk_bc_trail['trail_end'],0,$mk_bc_title_char_length) . '</span>';
    		}

    		/* Format the separator. */
    		$mk_bc_separator = ( !empty( $args['separator'] ) ? '<span class="mk-bc-sep">' . esc_html($args['separator']) . '</span>' : '<span class="mk-bc-sep"></span>' );

    		/* Join the individual trail items into a single string. */
    		$mk_breadcrumb .= join( " {$mk_bc_separator} ", $mk_bc_trail );

    		/* If $after was set, wrap it in a container. */
    		$mk_breadcrumb .= ( !empty( $args['after'] ) ? ' <span class="mk-bc-trail-after">' . esc_html($args['after']) . '</span>' : '' );

    		/* Close the breadcrumb trail containers. */
    		$mk_breadcrumb .= '<div class="clear"></div></div>';
    	}

    	/* Allow developers to filter the breadcrumb trail HTML. */
    	$mk_breadcrumb = apply_filters( 'mk_breadcrumb_trail', $mk_breadcrumb, $args );

    	/* Output the breadcrumb. */
    	if ( $args['echo'] )
    		echo wp_kses( $mk_breadcrumb,mk_kses_allowed_text() );
    	else
    		return wp_kses( $mk_breadcrumb,mk_kses_allowed_text() );
    }
}
if ( ! function_exists( 'mk_breadcrumb_trail_get_items' ) ) {
    function mk_breadcrumb_trail_get_items( $args = array() ) {
    	global $wp_rewrite;

    	/* Set up an empty trail array and empty path. */
    	$mk_bc_trail = array();
    	$mk_bc_path = '';

    	/* If $show_home is set and we're not on the front page of the site, link to the home page. */
    	if ( !is_front_page() && $args['show_home'] ){
    		$mk_bc_trail[] = '<a href="' . esc_url(home_url('/')) . '" title="' . esc_attr( get_bloginfo( 'name' ) ) . '" rel="home" class="mk-bc-trail-begin">' . esc_html($args['show_home']) . '</a>';
    	}

    	/* If viewing the front page of the site. */
    	if ( is_front_page() ) {
    		if ( $args['show_home'] && $args['front_page'] )
    			$mk_bc_trail['trail_end'] = "{$args['show_home']}";
    	}

    	/* If viewing the "home"/posts page. */
    	elseif ( is_home() ) {
    		$mk_bc_home_page = get_page( get_queried_object_id() );
    		$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( $mk_bc_home_page->post_parent, '' ) );
    		$mk_bc_trail['trail_end'] = get_the_title( $mk_bc_home_page->ID );
    	}

    	/* If viewing a singular post (page, attachment, etc.). */
    	elseif ( is_singular() ) {

    		/* Get singular post variables needed. */
    		$post = get_queried_object();
    		$post_id = absint( get_queried_object_id() );
    		$post_type = $post->post_type;
    		$mk_bc_parent = absint( $post->post_parent );

    		/* Get the post type object. */
    		$mk_post_type_object = get_post_type_object( $post_type );

    		/* If viewing a singular 'post'. */
    		if ( 'post' == $post_type ) {

    			$blog_list_page = mk_get_ts_option('blog_list_page','default');
    			$blog_page_id = '';
    			$get_page_for_posts = ( get_option( 'page_for_posts' ) ) ? get_option( 'page_for_posts' ) : '';
    			$blog_page_id = ( 'custom' == $blog_list_page ) ? mk_get_ts_option('select_blog_page') : $get_page_for_posts ;

    			if ( '' != $blog_page_id && 'none' != $blog_list_page  ) {

    				$blog_page_id = mk_parse_obj_id($blog_page_id);

    				$mk_bc_trail[] = '<a href="'. get_permalink($blog_page_id) .'" title="'. get_the_title($blog_page_id) .'">'.get_the_title($blog_page_id).'</a>';
    			}

    			/* If $front has been set, add it to the $mk_bc_path. */
    			$mk_bc_path .= trailingslashit( $wp_rewrite->front );

    			/* If there's a path, check for parents. */
    			if ( !empty( $mk_bc_path ) )
    				$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( '', $mk_bc_path ) );

    			/* Map the permalink structure tags to actual links. */
    			$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_map_rewrite_tags( $post_id, get_option( 'permalink_structure' ), $args ) );

    		}

    		// post type portfolio

    		if( $post_type == 'portfolio' ) {

    			$portfolio_list_page = mk_get_ts_option('portfolio_list_page','none');
    			$portfolio_page_id = '';
    			$portfolio_page_id = ( 'custom' == $portfolio_list_page ) ? mk_get_ts_option('select_portfolio_page') : '';

    			if ( '' != $portfolio_page_id && 'none' != $portfolio_list_page  ) {

    				$portfolio_page_id = mk_parse_obj_id($portfolio_page_id);

    				$mk_bc_trail[] = '<a href="'. get_permalink($portfolio_page_id) .'" title="'. get_the_title($portfolio_page_id) .'">'.get_the_title($portfolio_page_id).'</a>';
    			}

    		}

    		/* WooCommerce */
    		if ( MK_WOOCOMMERCE_IS_ACTIVE ) {
    			$mk_bc_shop_page_url = get_permalink( wc_get_page_id( 'shop' ) );
    			$mk_bc_shop_title = get_the_title( wc_get_page_id( 'shop' ) );

    			if ( is_singular('page') ) {
    				if ( is_cart() || is_checkout() ) {
    					$mk_bc_trail[] = '<a href="' . $mk_bc_shop_page_url . '" title="' . $mk_bc_shop_title . '">' . $mk_bc_shop_title . '</a>';
    				}
    			}

    			if( $post_type == 'product' ) {
    				$mk_bc_trail[] = '<a href="' . $mk_bc_shop_page_url . '" title="' . $mk_bc_shop_title . '">' . $mk_bc_shop_title . '</a>';
    			}

    		}


    		/* If viewing a singular 'attachment'. */
    		elseif ( 'attachment' == $post_type ) {

    			/* If $front has been set, add it to the $mk_bc_path. */
    			$mk_bc_path .= trailingslashit( $wp_rewrite->front );

    			/* If there's a path, check for parents. */
    			if ( !empty( $mk_bc_path ) ){
    				$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( '', $mk_bc_path ) );
    			}

    			/* Map the post (parent) permalink structure tags to actual links. */
    			$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_map_rewrite_tags( $post->post_parent, get_option( 'permalink_structure' ), $args ) );
    		}

    		/* If a custom post type, check if there are any pages in its hierarchy based on the slug. */
    		elseif ( 'page' !== $post_type ) {

    			/* If $front has been set, add it to the $mk_bc_path. */
    			if (  !empty( $mk_post_type_object->rewrite['with_front'] ) && $wp_rewrite->front ) {
    				$mk_bc_path .= trailingslashit( $wp_rewrite->front );
    			}

    			/* If there's a slug, add it to the $mk_bc_path. */
    			if ( !empty( $mk_post_type_object->rewrite['slug'] ) ) {
    				$mk_bc_path .= $mk_post_type_object->rewrite['slug'];
    			}

    			/* If there's a path, check for parents. */
    			if ( !empty( $mk_bc_path ) ) {
    				$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( '', $mk_bc_path ) );
    			}

    			/* If there's an archive page, add it to the trail. */
    			if ( !empty( $mk_post_type_object->has_archive ) ) {
    				$mk_bc_trail[] = '<a href="' . get_post_type_archive_link( $post_type ) . '" title="' . esc_attr( $mk_post_type_object->labels->name ) . '">' . esc_html($mk_post_type_object->labels->name) . '</a>';
    			}
    		}

    		/* If the post type path returns nothing and there is a parent, get its parents. */
    		if ( ( empty( $mk_bc_path ) && 0 !== $mk_bc_parent ) || ( 'attachment' == $post_type ) ) {
    			$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( $mk_bc_parent, '' ) );
    		}

    		/* Or, if the post type is hierarchical and there's a parent, get its parents. */
    		elseif ( 0 !== $mk_bc_parent && is_post_type_hierarchical( $post_type ) ) {
    			$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( $mk_bc_parent, '' ) );
    		}

    		/* Display terms for specific post type taxonomy if requested. */
    		if ( !empty( $args["singular_{$post_type}_taxonomy"] ) && $terms = get_the_term_list( $post_id, $args["singular_{$post_type}_taxonomy"], '', ', ', '' ) ) {
    			$mk_bc_trail[] = $terms;
    		}

    		/* End with the post title. */
    		$post_title = get_the_title();
    		if ( !empty( $post_title ) ) {
    			$mk_bc_trail['trail_end'] = $post_title;
    		}
    	}

    	/* If we're viewing any type of archive. */
    	elseif ( is_archive() ) {

    		/* If viewing a taxonomy term archive. */
    		if ( is_tax() || is_category() || is_tag() ) {

    			/* Get some taxonomy and term variables. */
    			$term = get_queried_object();
    			$taxonomy = get_taxonomy( $term->taxonomy );

    			/* Get the path to the term archive. Use this to determine if a page is present with it. */
    			if ( is_category() ) {
    				$mk_bc_path = get_option( 'category_base' );
    			} elseif ( is_tag() ) {
    				$mk_bc_path = get_option( 'tag_base' );
    			} else {
    				if ( $taxonomy->rewrite['with_front'] && $wp_rewrite->front )
    					$mk_bc_path = trailingslashit( $wp_rewrite->front );
    				$mk_bc_path .= $taxonomy->rewrite['slug'];
    			}

    			/* Get parent pages by path if they exist. */
    			if ( $mk_bc_path ) {
    				$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( '', $mk_bc_path ) );
    			}

    			/* If the taxonomy is hierarchical, list its parent terms. */
    			if ( is_taxonomy_hierarchical( $term->taxonomy ) && $term->parent ) {
    				$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_term_parents( $term->parent, $term->taxonomy ) );
    			}

    			/* Add the term name to the trail end. */
    			$mk_bc_trail['trail_end'] = single_term_title( '', false );
    		}

    		/* If viewing a post type archive. */
    		elseif ( is_post_type_archive() ) {

    			if ( MK_WOOCOMMERCE_IS_ACTIVE ) {

    				if ( is_shop() ) {
    					$mk_bc_trail['trail_end'] = woocommerce_page_title($echo = false);
    				}

    			} else {

    				/* Get the post type object. */
    				$mk_post_type_object = get_post_type_object( get_query_var( 'post_type' ) );

    				/* If $front has been set, add it to the $mk_bc_path. */
    				if ( $mk_post_type_object->rewrite['with_front'] && $wp_rewrite->front )
    					$mk_bc_path .= trailingslashit( $wp_rewrite->front );

    				/* If there's a slug, add it to the $mk_bc_path. */
    				if ( !empty( $mk_post_type_object->rewrite['slug'] ) )
    					$mk_bc_path .= $mk_post_type_object->rewrite['slug'];

    				/* If there's a path, check for parents. */
    				if ( !empty( $mk_bc_path ) )
    					$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( '', $mk_bc_path ) );

    				/* Add the post type [plural] name to the trail end. */
    				$mk_bc_trail['trail_end'] = $mk_post_type_object->labels->name;

    			}

    		}

    		/* If viewing an author archive. */
    		elseif ( is_author() ) {

    			/* If $front has been set, add it to $mk_bc_path. */
    			if ( !empty( $wp_rewrite->front ) ) {
    				$mk_bc_path .= trailingslashit( $wp_rewrite->front );
    			}

    			/* If an $author_base exists, add it to $mk_bc_path. */
    			if ( !empty( $wp_rewrite->author_base ) ) {
    				$mk_bc_path .= $wp_rewrite->author_base;
    			}

    			/* If $mk_bc_path exists, check for parent pages. */
    			if ( !empty( $mk_bc_path ) ) {
    				$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( '', $mk_bc_path ) );
    			}

    			/* Add the author's display name to the trail end. */
    			$mk_bc_trail['trail_end'] = get_the_author_meta( 'display_name', get_query_var( 'author' ) );
    		}

    		/* If viewing a time-based archive. */
    		elseif ( is_time() ) {

    			if ( get_query_var( 'minute' ) && get_query_var( 'hour' ) ) {
    				$mk_bc_trail['trail_end'] = get_the_time( esc_html__( 'g:i a', 'studio-fifty-core' ) );
    			} elseif ( get_query_var( 'minute' ) ) {
    				$mk_bc_trail['trail_end'] = sprintf( esc_html__( 'Minute %1$s', 'studio-fifty-core' ), get_the_time( esc_html__( 'i', 'studio-fifty-core' ) ) );
    			} elseif ( get_query_var( 'hour' ) ) {
    				$mk_bc_trail['trail_end'] = get_the_time( esc_html__( 'g a', 'studio-fifty-core' ) );
    			}
    		}

    		/* If viewing a date-based archive. */
    		elseif ( is_date() ) {

    			/* If $front has been set, check for parent pages. */
    			if ( $wp_rewrite->front ) {
    				$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_parents( '', $wp_rewrite->front ) );
    			}

    			if ( is_day() ) {
    				$mk_bc_trail[] = '<a href="' . get_year_link( get_the_time( 'Y' ) ) . '" title="' . get_the_time( esc_attr__( 'Y', 'studio-fifty-core' ) ) . '">' . get_the_time( esc_html__( 'Y', 'studio-fifty-core' ) ) . '</a>';
    				$mk_bc_trail[] = '<a href="' . get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ) . '" title="' . get_the_time( esc_attr__( 'F', 'studio-fifty-core' ) ) . '">' . get_the_time( esc_html__( 'F', 'studio-fifty-core' ) ) . '</a>';
    				$mk_bc_trail['trail_end'] = get_the_time( esc_html__( 'd', 'studio-fifty-core' ) );
    			}

    			elseif ( get_query_var( 'w' ) ) {
    				$mk_bc_trail[] = '<a href="' . get_year_link( get_the_time( 'Y' ) ) . '" title="' . get_the_time( esc_attr__( 'Y', 'studio-fifty-core' ) ) . '">' . get_the_time( esc_html__( 'Y', 'studio-fifty-core' ) ) . '</a>';
    				$mk_bc_trail['trail_end'] = sprintf( esc_html__( 'Week %1$s', 'studio-fifty-core' ), get_the_time( esc_attr__( 'W', 'studio-fifty-core' ) ) );
    			}

    			elseif ( is_month() ) {
    				$mk_bc_trail[] = '<a href="' . get_year_link( get_the_time( 'Y' ) ) . '" title="' . get_the_time( esc_attr__( 'Y', 'studio-fifty-core' ) ) . '">' . get_the_time( esc_html__( 'Y', 'studio-fifty-core' ) ) . '</a>';
    				$mk_bc_trail['trail_end'] = get_the_time( esc_html__( 'F', 'studio-fifty-core' ) );
    			}

    			elseif ( is_year() ) {
    				$mk_bc_trail['trail_end'] = get_the_time( esc_html__( 'Y', 'studio-fifty-core' ) );
    			}
    		}
    	}

    	/* If viewing search results. */
    	elseif ( is_search() ) {
    		$mk_bc_trail['trail_end'] = sprintf( esc_html__( 'Search results for &quot;%1$s&quot;', 'studio-fifty-core' ), esc_attr( get_search_query() ) );
    	}

    	/* If viewing a 404 error page. */
    	elseif ( is_404() ) {
    		$mk_bc_trail['trail_end'] = esc_html__( '404 Error', 'studio-fifty-core');
    	}


    	/* Allow devs to step in and filter the $mk_bc_trail array. */
    	return apply_filters( 'breadcrumb_trail_items', $mk_bc_trail, $args );
    }
}
if ( ! function_exists( 'mk_breadcrumb_trail_map_rewrite_tags' ) ) {
    function mk_breadcrumb_trail_map_rewrite_tags( $post_id = '', $mk_bc_path = '', $args = array() ) {

    	/* Set up an empty $mk_bc_trail array. */
    	$mk_bc_trail = array();

    	/* Make sure there's a $mk_bc_path and $post_id before continuing. */
    	if ( empty( $mk_bc_path ) || empty( $post_id ) ) {
    		return $mk_bc_trail;
    	}

    	/* Get the post based on the post ID. */
    	$post = get_post( $post_id );

    	/* If no post is returned, an error is returned, or the post does not have a 'post' post type, return. */
    	if ( empty( $post ) || is_wp_error( $post ) || 'post' !== $post->post_type ) {
    		return $mk_bc_trail;
    	}

    	/* Trim '/' from both sides of the $mk_bc_path. */
    	$mk_bc_path = trim( $mk_bc_path, '/' );

    	/* Split the $mk_bc_path into an array of strings. */
    	$mk_bc_matches = explode( '/', $mk_bc_path );

    	/* If matches are found for the path. */
    	if ( is_array( $mk_bc_matches ) ) {

    		/* Loop through each of the matches, adding each to the $mk_bc_trail array. */
    		foreach ( $mk_bc_matches as $mk_bc_match ) {

    			/* Trim any '/' from the $mk_bc_match. */
    			$tag = trim( $mk_bc_match, '/' );

    			/* If using the %year% tag, add a link to the yearly archive. */
    			if ( '%year%' == $tag ) {
    				$mk_bc_trail[] = '<a href="' . get_year_link( get_the_time( 'Y', $post_id ) ) . '" title="' . get_the_time( esc_attr__( 'Y', 'studio-fifty-core' ), $post_id ) . '">' . get_the_time( esc_html__( 'Y', 'studio-fifty-core' ), $post_id ) . '</a>';
    			}
    			/* If using the %monthnum% tag, add a link to the monthly archive. */
    			elseif ( '%monthnum%' == $tag ) {
    				$mk_bc_trail[] = '<a href="' . get_month_link( get_the_time( 'Y', $post_id ), get_the_time( 'm', $post_id ) ) . '" title="' . get_the_time( esc_attr__( 'F Y', 'studio-fifty-core' ), $post_id ) . '">' . get_the_time( esc_html__( 'F', 'studio-fifty-core' ), $post_id ) . '</a>';
    			}
    			/* If using the %day% tag, add a link to the daily archive. */
    			elseif ( '%day%' == $tag ){
    				$mk_bc_trail[] = '<a href="' . get_day_link( get_the_time( 'Y', $post_id ), get_the_time( 'm', $post_id ), get_the_time( 'd', $post_id ) ) . '" title="' . get_the_time( esc_attr__( 'F j, Y', 'studio-fifty-core' ), $post_id ) . '">' . get_the_time( esc_html__( 'd', 'studio-fifty-core' ), $post_id ) . '</a>';
    			}
    			/* If using the %author% tag, add a link to the post author archive. */
    			elseif ( '%author%' == $tag ) {
    				$mk_bc_trail[] = '<a href="' . get_author_posts_url( $post->post_author ) . '" title="' . esc_attr( get_the_author_meta( 'display_name', $post->post_author ) ) . '">' . get_the_author_meta( 'display_name', $post->post_author ) . '</a>';
    			}

    			/* If using the %category% tag, add a link to the first category archive to match permalinks. */
    			elseif ( '%category%' == $tag && 'category' !== $args["singular_{$post->post_type}_taxonomy"] ) {

    				/* Get the post categories. */
    				$terms = get_the_category( $post_id );

    				/* Check that categories were returned. */
    				if ( $terms ) {

    					/* Sort the terms by ID and get the first category. */
    					usort( $terms, '_usort_terms_by_ID' );
    					$term = get_term( $terms[0], 'category' );

    					/* If the category has a parent, add the hierarchy to the trail. */
    					if ( 0 !== $term->parent ) {
    						$mk_bc_trail = array_merge( $mk_bc_trail, mk_breadcrumb_trail_get_term_parents( $term->parent, 'category' ) );
    					}

    					/* Add the category archive link to the trail. */
    					$mk_bc_trail[] = '<a href="' . get_term_link( $term, 'category' ) . '" title="' . esc_attr( $term->name ) . '">' . esc_html($term->name) . '</a>';
    				}
    			}
    		}
    	}

    	/* Return the $mk_bc_trail array. */
    	return $mk_bc_trail;
    }
}
if ( ! function_exists( 'mk_breadcrumb_trail_get_parents' ) ) {
    function mk_breadcrumb_trail_get_parents( $post_id = '', $mk_bc_path = '' ) {

    	/* Set up an empty trail array. */
    	$mk_bc_trail = array();

    	/* Trim '/' off $mk_bc_path in case we just got a simple '/' instead of a real path. */
    	$mk_bc_path = trim( $mk_bc_path, '/' );

    	/* If neither a post ID nor path set, return an empty array. */
    	if ( empty( $post_id ) && empty( $mk_bc_path ) ) {
    		return $mk_bc_trail;
    	}

    	/* If the post ID is empty, use the path to get the ID. */
    	if ( empty( $post_id ) ) {

    		/* Get parent post by the path. */
    		$mk_bc_parent_page = get_page_by_path( $mk_bc_path );

    		/* If a parent post is found, set the $post_id variable to it. */
    		if ( !empty( $mk_bc_parent_page ) )
    			$post_id = $mk_bc_parent_page->ID;
    	}

    	/* If a post ID and path is set, search for a post by the given path. */
    	if ( $post_id == 0 && !empty( $mk_bc_path ) ) {

    		/* Separate post names into separate paths by '/'. */
    		$mk_bc_path = trim( $mk_bc_path, '/' );
    		preg_match_all( "/\/.*?\z/", $mk_bc_path, $mk_bc_matches );

    		/* If matches are found for the path. */
    		if ( isset( $mk_bc_matches ) ) {

    			/* Reverse the array of matches to search for posts in the proper order. */
    			$mk_bc_matches = array_reverse( $mk_bc_matches );

    			/* Loop through each of the path matches. */
    			foreach ( $mk_bc_matches as $mk_bc_match ) {

    				/* If a match is found. */
    				if ( isset( $mk_bc_match[0] ) ) {

    					/* Get the parent post by the given path. */
    					$mk_bc_path = str_replace( $mk_bc_match[0], '', $mk_bc_path );
    					$mk_bc_parent_page = get_page_by_path( trim( $mk_bc_path, '/' ) );

    					/* If a parent post is found, set the $post_id and break out of the loop. */
    					if ( !empty( $mk_bc_parent_page ) && $mk_bc_parent_page->ID > 0 ) {
    						$post_id = $mk_bc_parent_page->ID;
    						break;
    					}
    				}
    			}
    		}
    	}

    	/* While there's a post ID, add the post link to the $mk_bc_parents array. */
    	while ( $post_id ) {

    		/* Get the post by ID. */
    		$page = get_page( $post_id );

    		/* Add the formatted post link to the array of parents. */
    		$mk_bc_parents[]  = '<a href="' . get_permalink( $post_id ) . '" title="' . esc_attr( get_the_title( $post_id ) ) . '">' . get_the_title( $post_id ) . '</a>';

    		/* Set the parent post's parent to the post ID. */
    		$post_id = $page->post_parent;
    	}

    	/* If we have parent posts, reverse the array to put them in the proper order for the trail. */
    	if ( isset( $mk_bc_parents ) ) {
    		$mk_bc_trail = array_reverse( $mk_bc_parents );
    	}

    	/* Return the trail of parent posts. */
    	return $mk_bc_trail;
    }
}
if ( ! function_exists( 'mk_breadcrumb_trail_get_term_parents' ) ) {
    function mk_breadcrumb_trail_get_term_parents( $mk_bc_parent_id = '', $taxonomy = '' ) {

    	/* Set up some default arrays. */
    	$mk_bc_trail = array();
    	$mk_bc_parents = array();

    	/* If no term parent ID or taxonomy is given, return an empty array. */
    	if ( empty( $mk_bc_parent_id ) || empty( $taxonomy ) ) {
    		return $mk_bc_trail;
    	}

    	/* While there is a parent ID, add the parent term link to the $mk_bc_parents array. */
    	while ( $mk_bc_parent_id ) {

    		/* Get the parent term. */
    		$mk_bc_parent = get_term( $mk_bc_parent_id, $taxonomy );

    		/* Add the formatted term link to the array of parent terms. */
    		$mk_bc_parents[] = '<a href="' . get_term_link( $mk_bc_parent, $taxonomy ) . '" title="' . esc_attr( $mk_bc_parent->name ) . '">' . esc_html($mk_bc_parent->name) . '</a>';

    		/* Set the parent term's parent as the parent ID. */
    		$mk_bc_parent_id = $mk_bc_parent->parent;
    	}

    	/* If we have parent terms, reverse the array to put them in the proper order for the trail. */
    	if ( !empty( $mk_bc_parents ) ) {
    		$mk_bc_trail = array_reverse( $mk_bc_parents );
    	}

    	/* Return the trail of parent terms. */
    	return $mk_bc_trail;
    }
}