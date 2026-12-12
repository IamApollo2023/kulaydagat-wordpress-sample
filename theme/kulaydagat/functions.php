<?php
/**
 * Kulaydagat theme setup: styles, script, favicon and a few performance trims.
 *
 * Layout and content live in templates/, parts/ and patterns/ so the owner can
 * edit everything in the Site Editor; this file only wires the pieces together.
 *
 * @package Kulaydagat
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$ver = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'kulaydagat', get_stylesheet_directory_uri() . '/assets/css/kulaydagat.css', array(), $ver );
		wp_enqueue_script(
			'kulaydagat',
			get_stylesheet_directory_uri() . '/assets/js/kulaydagat.js',
			array(),
			$ver,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( 'assets/css/kulaydagat.css' );
	}
);

/* Preload the headline face so the hero doesn't reflow on first paint. */
add_action(
	'wp_head',
	static function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_stylesheet_directory_uri() . '/assets/fonts/gabarito-latin-wght-normal.woff2' )
		);
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_stylesheet_directory_uri() . '/assets/img/icon.svg' ) );
	},
	1
);

add_action(
	'init',
	static function () {
		register_block_pattern_category( 'kulaydagat', array( 'label' => __( 'Kulaydagat', 'kulaydagat' ) ) );
		register_block_style(
			'core/image',
			array(
				'name'  => 'sticker',
				'label' => __( 'Draggable sticker', 'kulaydagat' ),
			)
		);
	}
);

/* Hide core's generic remote patterns so the inserter leads with Kulaydagat's own. */
add_action(
	'init',
	static function () {
		remove_theme_support( 'core-block-patterns' );
	},
	9
);

/* Ship only what a page needs: no emoji script, and form files only on the contact page. */
add_action(
	'init',
	static function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	}
);
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_page( 'contact' ) ) {
			add_filter( 'wpcf7_load_js', '__return_false' );
			add_filter( 'wpcf7_load_css', '__return_false' );
		}
	},
	1
);

/* "More from the drawing table" on a project page skips the project you are reading. */
add_filter(
	'query_loop_block_query_vars',
	static function ( $query, $block ) {
		if ( is_singular( 'post' ) && 7 === (int) ( $block->context['queryId'] ?? 0 ) ) {
			$query['post__not_in'] = array( get_queried_object_id() );
		}
		return $query;
	},
	10,
	2
);
