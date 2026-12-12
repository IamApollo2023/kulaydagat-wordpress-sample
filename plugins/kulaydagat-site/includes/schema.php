<?php
/**
 * JSON-LD structured data: the studio on every page, CreativeWork on each
 * project and FAQPage on the contact page.
 *
 * The FAQ schema is read from the contact page's own Details blocks, so when the
 * owner edits a question in the block editor the structured data follows.
 *
 * @package KulaydagatSite
 */

defined( 'ABSPATH' ) || exit;

/** Business facts. Fictional studio in a real town; no real business at this address. */
function kulaydagat_business() {
	return array(
		'name'        => 'Kulaydagat',
		'description' => 'Illustration and brand design studio in San Fernando, La Union: logos, packaging, menus, posters and stickers for small businesses. Fictional sample business.',
		'email'       => 'hello@kulaydagat.example',
		'locality'    => 'San Fernando',
		'region'      => 'La Union',
		'postal'      => '2500',
		'country'     => 'PH',
		'price_range' => '₱₱',
	);
}

function kulaydagat_local_business_node() {
	$b = kulaydagat_business();
	return array(
		'@type'       => 'ProfessionalService',
		'@id'         => home_url( '/#studio' ),
		'name'        => $b['name'],
		'description' => $b['description'],
		'url'         => home_url( '/' ),
		'email'       => $b['email'],
		'priceRange'  => $b['price_range'],
		'areaServed'  => 'La Union, Philippines',
		'knowsAbout'  => array( 'Brand identity', 'Packaging design', 'Illustration', 'Poster design' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => $b['locality'],
			'addressRegion'   => $b['region'],
			'postalCode'      => $b['postal'],
			'addressCountry'  => $b['country'],
		),
	);
}

/** A project page is a CreativeWork made by the studio. */
function kulaydagat_project_node( WP_Post $post ) {
	$node = array(
		'@type'       => 'CreativeWork',
		'name'        => get_the_title( $post ),
		'description' => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'url'         => get_permalink( $post ),
		'genre'       => wp_list_pluck( get_the_category( $post->ID ), 'name' ),
		'creator'     => array( '@id' => home_url( '/#studio' ) ),
	);
	$img = get_the_post_thumbnail_url( $post, 'large' );
	if ( $img ) {
		$node['image'] = $img;
	}
	return $node;
}

/**
 * Build FAQPage from the page's core/details blocks: the summary is the
 * question, the inner blocks are the answer.
 */
function kulaydagat_faq_node( WP_Post $post ) {
	$questions = array();
	$walk      = static function ( $blocks ) use ( &$walk, &$questions ) {
		foreach ( $blocks as $block ) {
			if ( 'core/details' === $block['blockName'] ) {
				$q = isset( $block['attrs']['summary'] ) ? wp_strip_all_tags( $block['attrs']['summary'] ) : '';
				$a = trim( wp_strip_all_tags( implode( ' ', array_map( 'render_block', $block['innerBlocks'] ) ) ) );
				if ( $q && $a ) {
					$questions[] = array(
						'@type'          => 'Question',
						'name'           => $q,
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => preg_replace( '/\s+/', ' ', $a ),
						),
					);
				}
			}
			if ( ! empty( $block['innerBlocks'] ) ) {
				$walk( $block['innerBlocks'] );
			}
		}
	};
	$walk( parse_blocks( $post->post_content ) );
	return $questions ? array(
		'@type'      => 'FAQPage',
		'mainEntity' => $questions,
	) : null;
}

add_action(
	'wp_head',
	static function () {
		$graph = array( kulaydagat_local_business_node() );

		if ( is_singular( 'post' ) ) {
			$graph[] = kulaydagat_project_node( get_queried_object() );
		}
		if ( is_page( 'contact' ) ) {
			$faq = kulaydagat_faq_node( get_queried_object() );
			if ( $faq ) {
				$graph[] = $faq;
			}
		}

		printf(
			"<script type=\"application/ld+json\">%s</script>\n",
			wp_json_encode(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => $graph,
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			)
		);
	},
	20
);
