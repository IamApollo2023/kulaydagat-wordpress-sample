<?php
/**
 * Builds the Kulaydagat site content from the files in this folder.
 * Run by blueprint.json after WordPress, plugins and the theme are installed.
 *
 * Page bodies live in pages/*.html as block markup. A line like
 *   <!-- kulaydagat:pattern hero-print -->
 * is replaced with that theme pattern's blocks, so the page is stored as
 * ordinary, fully editable blocks (not a locked pattern reference).
 *
 * @package KulaydagatSite
 */

defined( 'ABSPATH' ) || exit;

kses_remove_filters(); // Trusted content written by the theme author.

$dir   = __DIR__;
$theme = get_stylesheet_directory_uri();

/** Expand pattern placeholders and the {{theme}} URL token. */
function kulaydagat_build_content( $file, $theme ) {
	$html     = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$registry = WP_Block_Patterns_Registry::get_instance();
	$html     = preg_replace_callback(
		'/<!-- kulaydagat:pattern ([a-z0-9-]+) -->/',
		static function ( $m ) use ( $registry ) {
			$pattern = $registry->get_registered( 'kulaydagat/' . $m[1] );
			if ( ! $pattern ) {
				echo "Missing pattern: {$m[1]}\n";
				return '';
			}
			return trim( $pattern['content'] );
		},
		$html
	);
	return str_replace( '{{theme}}', $theme, $html );
}

function kulaydagat_set_seo( $post_id, $title, $desc ) {
	update_post_meta( $post_id, '_yoast_wpseo_title', $title );
	update_post_meta( $post_id, '_yoast_wpseo_metadesc', $desc );
}

/* 1. Remove WordPress's sample content. */
foreach ( array( 'hello-world', 'sample-page' ) as $slug ) {
	$p = get_page_by_path( $slug, OBJECT, array( 'post', 'page' ) );
	if ( $p ) {
		wp_delete_post( $p->ID, true );
	}
}

/* 2. Start-a-project form (Contact Form 7 + honeypot field). */
$form_body = <<<'FORM'
<div class="kulaydagat-row2">
<p class="kulaydagat-field"><label for="kulaydagat-name">Your name</label>[text* your-name id:kulaydagat-name autocomplete:name]</p>
<p class="kulaydagat-field"><label for="kulaydagat-email">Email</label>[email* your-email id:kulaydagat-email autocomplete:email]</p>
</div>
<p class="kulaydagat-field"><label for="kulaydagat-shop">Shop or business name</label>[text* shop id:kulaydagat-shop autocomplete:organization]</p>
<fieldset class="kulaydagat-field kulaydagat-chips"><legend>What do you need?</legend>[checkbox needs use_label_element "Logo and brand" "Packaging or labels" "Menu or signage" "Poster or event" "Stickers or merch" "Not sure yet"]</fieldset>
<div class="kulaydagat-row2">
<p class="kulaydagat-field"><label for="kulaydagat-budget">Budget</label>[select* budget id:kulaydagat-budget include_blank "Under ₱25,000" "₱25,000 to ₱60,000" "₱60,000 to ₱120,000" "Over ₱120,000" "Not sure yet"]</p>
<p class="kulaydagat-field"><label for="kulaydagat-date">Opening or launch date <span class="kulaydagat-hint">Optional</span></label>[date launch id:kulaydagat-date min:today]</p>
</div>
<p class="kulaydagat-field"><label for="kulaydagat-notes">Tell me about the shop <span class="kulaydagat-hint">Who comes in, what you sell, what you love or hate about your current look.</span></label>[textarea* notes id:kulaydagat-notes x5]</p>
[honeypot kulaydagat-website]
<p class="kulaydagat-field kulaydagat-privacy has-small-font-size">I only use these details to answer this enquiry.</p>
[submit "Send it over"]
FORM;

$existing = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => 'Start a project', 'numberposts' => 1 ) );
if ( ! $existing && class_exists( 'WPCF7_ContactForm' ) ) {
	$form = WPCF7_ContactForm::get_template( array( 'title' => 'Start a project' ) );
	$props                  = $form->get_properties();
	$props['form']          = $form_body;
	$props['mail']['subject'] = 'New project: [shop] ([budget])';
	$props['mail']['body']    = "From: [your-name] <[your-email]>\nShop: [shop]\nNeeds: [needs]\nBudget: [budget]\nLaunch: [launch]\n\n[notes]";
	$props['mail']['additional_headers'] = 'Reply-To: [your-email]';
	$props['messages']['mail_sent_ok']   = 'Got it, thank you! I will email you within two working days to set up a chat.';
	$props['messages']['validation_error'] = 'A few details are missing. Check the highlighted fields and send again.';
	$props['messages']['spam']           = 'This message looked automated, so it was not sent. Please email hello@kulaydagat.example instead.';
	$form->set_properties( $props );
	$form->save();
	echo "Form created\n";
}

/* 3. Pages. Title, lede, SEO title, meta description. */
$pages = array(
	'home'    => array( 'Home', '', 'Kulaydagat: illustration and brand design in La Union', 'Kulaydagat is a small illustration and brand studio in San Fernando, La Union. Logos, packaging, menus, posters and stickers for cafés, bakeshops and surf shops.' ),
	'work'    => array( 'Work', 'Logos, labels, posters and stickers for shops around La Union. Click any project for the story.', 'Work: brand identity, packaging and posters | Kulaydagat', 'Selected brand identity, packaging, illustration, poster and merch projects by Kulaydagat for small businesses in La Union, Philippines.' ),
	'about'   => array( 'About', 'A two-desk studio above a bakeshop in San Fernando.', 'About Kulaydagat, San Fernando, La Union', 'Meet Mika and Kulaydagat, a small illustration and brand studio working with cafés, bakeshops, markets and surf shops in La Union.' ),
	'contact' => array( 'Start a project', 'Tell me about your shop. I reply within two working days.', 'Start a project | Kulaydagat', 'Ask Kulaydagat about a logo, packaging, menu, poster or sticker project. Free first chat, fixed quotes, replies within two working days.' ),
);
$ids   = array();
$order = 0;
foreach ( $pages as $slug => $p ) {
	$file    = "$dir/pages/$slug.html";
	$content = file_exists( $file ) ? kulaydagat_build_content( $file, $theme ) : '';
	$found   = get_page_by_path( $slug );
	$data    = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $p[0],
		'post_name'    => $slug,
		'post_excerpt' => $p[1],
		'post_content' => $content,
		'menu_order'   => $order++,
	);
	if ( $found ) {
		$data['ID'] = $found->ID;
	}
	$ids[ $slug ] = wp_insert_post( wp_slash( $data ) );
	kulaydagat_set_seo( $ids[ $slug ], $p[2], $p[3] );
}

/* 4. Projects: one post each, artwork as the featured image. Newest first on the site. */
require_once ABSPATH . 'wp-admin/includes/image.php';

/** Copy a theme image into the media library once; returns the attachment ID. */
function kulaydagat_import_image( $file, $alt ) {
	$name  = basename( $file );
	$found = get_posts( array( 'post_type' => 'attachment', 'name' => sanitize_title( pathinfo( $name, PATHINFO_FILENAME ) ), 'numberposts' => 1 ) );
	if ( $found ) {
		return $found[0]->ID;
	}
	$up = wp_upload_bits( $name, null, file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $up['error'] ) ) {
		echo "Upload failed: $name {$up['error']}\n";
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/webp',
			'post_title'     => pathinfo( $name, PATHINFO_FILENAME ),
			'post_status'    => 'inherit',
		),
		$up['file']
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}

$cats = array();
foreach ( array(
	'brand-identity' => array( 'Brand identity', 'Logos, mascots, colours and the small guides that keep them consistent.' ),
	'packaging'      => array( 'Packaging', 'Pouches, jars, bottles and labels, set up for real printers.' ),
	'illustration'   => array( 'Illustration', 'Menus, patterns and characters drawn for shops and books.' ),
	'posters'        => array( 'Posters', 'Fairs, markets, gigs and record sleeves.' ),
	'merch'          => array( 'Merch', 'Tees, sticker sheets and things people take home.' ),
) as $slug => $c ) {
	$term          = term_exists( $slug, 'category' );
	$term          = $term ? $term : wp_insert_term( $c[0], 'category', array( 'slug' => $slug, 'description' => $c[1] ) );
	$cats[ $slug ] = (int) $term['term_id'];
}

/* slug, title, category, excerpt, image alt, story, deliverables. */
$projects = array(
	array( 'mango-moon', 'Mango Moon Bakeshop', 'brand-identity', 'A sleepy crescent mango and a pink that matches their ube ensaymada boxes.', 'Round magenta badge reading Mango Moon Bakeshop around a smiling crescent mango', 'Mango Moon bakes through the night so the first batch is warm at six. The owners wanted a mark that felt like that quiet, sweet hour. The crescent is a mango slice that is also a moon, and the badge is sized to work as a box seal and as a stamp on paper bags.', array( 'Badge logo and wordmark', 'Box seal and bag stamp', 'Colour and type guide' ) ),
	array( 'tambayan-cup', 'Tambayan To-Go', 'brand-identity', 'A sunset seal for paper cups, sized so one rubber stamp covers every cup size.', 'Coffee cup on a saucer with a round navy Tambayan seal sticker beside it', 'Tambayan is a coffee bar where people stay for hours, so the brand is built around the long afternoon. For the take-away line we needed a mark that survives a cheap rubber stamp and still reads as a sunset over the sea.', array( 'Cup seal and stamp', 'Sticker for lids', 'Loyalty card' ) ),
	array( 'halo-halo-haus', 'Halo-Halo Haus', 'illustration', 'A mascot glass with a cherry hat, and a menu that fits on one wall.', 'Lilac poster with a smiling halo-halo glass mascot and a cream menu card', 'Halo-Halo Haus sells one thing in six ways. The menu had grown into three laminated pages, so we cut it to a single wall board and gave the shop a mascot that the owner\'s kids named Haluhalo.', array( 'Mascot character', 'Wall menu and table card', 'Cup sticker' ) ),
	array( 'pugo-pot', 'Pugo Plant Shop', 'brand-identity', 'A cheerful pill-shaped label for a plant shop that lives up in the hills.', 'Glass terrarium on a table with a Pugo Plant Shop label and a calamansi sticker', 'Pugo Plant Shop sells terrariums and potted herbs to weekend visitors driving up from the coast. The label had to stick to glass, ceramic and paper bags, so it is one rounded shape in one green.', array( 'Logo and label', 'Pot tags', 'Delivery bag print' ) ),
	array( 'ubasan-fair', 'Ubasan Grape Fair', 'posters', 'A poster for Bauang\'s pick-your-own grape weekend, printed big on tarpaulin.', 'Purple poster with a bunch of grapes and the words Ubasan Grape Fair', 'The fair is mostly seen from a moving jeepney, so the poster had to work at fifty metres. One bunch of grapes, one word, and the date as big as the budget allowed.', array( 'Tarpaulin and A2 poster', 'Social media set', 'Entrance arch banner' ) ),
	array( 'tambayan-bag', 'Tambayan Coffee', 'packaging', 'Bean pouches for long afternoons: a sunset over the West Philippine Sea.', 'Navy coffee pouch with a yellow sun setting over teal waves and the word Tambayan', 'The same sunset as the cup seal, opened up for a 250 gram pouch. Each roast gets a different sea colour so the barista can grab the right bag without reading.', array( 'Pouch design for three roasts', 'Roast labels', 'Shelf talker' ) ),
	array( 'gabi-market', 'Gabi Market', 'posters', 'Signage for a Friday night market that runs until the food runs out.', 'Night-blue poster with hanging lanterns and the words Gabi Market in yellow and coral', 'Gabi Market started as six stalls in a parking lot in San Juan. The signs are designed to glow under one string of bulbs, with lantern shapes that each vendor can repaint in their own colour.', array( 'Poster and entrance sign', 'Stall name boards', 'Lantern template for vendors' ) ),
	array( 'sticker-drop', 'Kulaydagat Sticker Drop', 'merch', 'Our own sticker sheet of La Union favourites. The same stickers you can drag around this site.', 'Coral background covered in smiling stickers: sun, surfboard, mango, halo-halo, flower and calamansi', 'Every December we draw a sticker set for clients and friends. This year: the things you find within ten minutes of the studio, all of them smiling.', array( 'Six die-cut stickers', 'Sticker sheet', 'Packaging sleeve' ) ),
	array( 'lola-ising', 'Lola Ising\'s Longganisa', 'packaging', 'A label for a family longganisa recipe that has been sold from the same window since 1987.', 'Red oval label with a yellow banner reading Lola Ising\'s Longganisa', 'Lola Ising\'s grandchildren moved the business to supermarket freezers and needed a label that still felt like the window on the street. We kept her handwriting style for the name and gave the product a proper banner.', array( 'Label for two pack sizes', 'Freezer shelf strip', 'Price tags' ) ),
	array( 'tide-pool', 'Tide Pool Records', 'posters', 'Sleeve art for a low-tide jazz session recorded on the beach in San Juan.', 'Teal album cover with a yellow sun and stripes of waves, titled Tide Pool', 'Six songs recorded live at low tide. The sleeve uses the same three waves as the label\'s logo, one for each musician, with the sun sitting where the stage was.', array( 'Record sleeve', 'Gig poster', 'Streaming cover' ) ),
	array( 'pugo-stickers', 'Pugo Sticker Sheet', 'merch', 'A thank-you sticker sheet that goes into every Pugo Plant Shop order.', 'White sticker sheet with calamansi, sampaguita, sun and mango stickers on mint green', 'A small extra for every order: a sticker sheet of things that grow in Pugo, drawn to match the shop\'s label.', array( 'Sticker sheet', 'Thank-you card' ) ),
	array( 'sampaguita-skin', 'Sampaguita Skin', 'packaging', 'A quiet line drawing of the national flower for a calming body oil.', 'Cream bottle with a navy cap and a line drawing of sampaguita flowers', 'Sampaguita Skin makes small batches of body oil in Agoo. They wanted calm, not cute, so this is the one project here without a face: a single-line flower and plenty of space.', array( 'Bottle label', 'Gift box', 'Ingredient card' ) ),
	array( 'silong-cafe', 'Silong Café', 'brand-identity', 'A window decal that invites people in out of the heat.', 'Café interior with green chairs and an arched window with a mango-yellow Open sign', 'Silong means shade. The café sits on a hot corner, so the first thing we designed was the sign on the door: open, and breezy inside.', array( 'Window decal', 'Opening hours sign', 'Menu board' ) ),
	array( 'bahay-kubo-pattern', 'Bahay Kubo Books', 'illustration', 'A repeat pattern of little nipa huts for tote bags and gift wrap.', 'Yellow repeat pattern of small nipa huts and leaves with a navy Bahay Kubo Books pill label', 'A children\'s bookshop named after the song every Filipino kid learns. The pattern tiles in every direction, so it prints on wrapping paper, tote bags and the shop\'s ceiling banner.', array( 'Repeat pattern', 'Tote bag and gift wrap', 'Bookmark set' ) ),
	array( 'sunset-sprinters', 'Sunset Sprinters', 'merch', 'Club shirts for a Thursday run along the San Fernando baywalk.', 'Cream t-shirt on navy with a striped sunset and the words Sunset Sprinters', 'The run club meets at 5:30 and finishes as the sun goes down. The shirt is the sunset, cut into stripes like the lanes of a track.', array( 'Club tee', 'Race bib', 'Social media set' ) ),
);

$img_dir = get_stylesheet_directory() . '/assets/img/work/';
$time    = strtotime( '2026-12-01 09:00:00' );
foreach ( $projects as $i => $p ) {
	$img_file = $img_dir . ( 'silong-cafe' === $p[0] ? 'cafe-window' : $p[0] ) . '.webp';
	$body     = "<!-- wp:paragraph -->\n<p>" . esc_html( $p[5] ) . "</p>\n<!-- /wp:paragraph -->\n";
	$body    .= "<!-- wp:heading {\"level\":2,\"fontSize\":\"large\"} -->\n<h2 class=\"wp-block-heading has-large-font-size\">What we made</h2>\n<!-- /wp:heading -->\n";
	$body    .= "<!-- wp:list {\"className\":\"kulaydagat-ticks\"} -->\n<ul class=\"wp-block-list kulaydagat-ticks\">";
	foreach ( $p[6] as $d ) {
		$body .= '<!-- wp:list-item --><li>' . esc_html( $d ) . '</li><!-- /wp:list-item -->';
	}
	$body .= "</ul>\n<!-- /wp:list -->";
	$found = get_page_by_path( $p[0], OBJECT, 'post' );
	$data  = array(
		'post_type'     => 'post',
		'post_status'   => 'publish',
		'post_name'     => $p[0],
		'post_title'    => $p[1],
		'post_excerpt'  => $p[3],
		'post_date'     => gmdate( 'Y-m-d H:i:s', $time - $i * 5 * DAY_IN_SECONDS ),
		'post_content'  => $body,
		'post_category' => array( $cats[ $p[2] ] ),
	);
	if ( $found ) {
		$data['ID'] = $found->ID;
	}
	$id = wp_insert_post( wp_slash( $data ) );
	set_post_thumbnail( $id, kulaydagat_import_image( $img_file, $p[4] ) );
	kulaydagat_set_seo( $id, $p[1] . ': ' . get_cat_name( $cats[ $p[2] ] ) . ' | Kulaydagat', $p[3] );
}
wp_delete_category( 1 ); // "Uncategorized".

/* 5. Reading, discussion and SEO settings. */
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['home'] );
update_option( 'blog_public', 1 );

$titles = get_option( 'wpseo_titles', array() );
$titles['separator']                 = 'sc-pipe';
$titles['disable-author']            = true;  // No author archives: thin content and leaks usernames.
$titles['disable-date']              = true;
$titles['disable-attachment']        = true;
$titles['company_or_person']         = 'company';
$titles['company_name']              = 'Kulaydagat';
$titles['website_name']              = 'Kulaydagat';
update_option( 'wpseo_titles', $titles );
$wpseo = get_option( 'wpseo', array() );
$wpseo['should_redirect_after_install_free'] = false;
$wpseo['show_onboarding_notice']             = false;
update_option( 'wpseo', $wpseo );

/* 6. Simply Static: export to the mounted folder as a relative-URL static site. */
$ss = get_option( 'simply-static', array() );
$ss['delivery_method']       = 'local';
$ss['local_dir']             = '/static-export/';
$ss['clear_directory_before_export'] = true;
$ss['destination_url_type']  = 'absolute'; // Placeholder host; scripts/build-static.mjs swaps in the real one.
$ss['destination_scheme']    = 'https://';
$ss['destination_host']      = 'kulaydagat-static.invalid';
$ss['urls_to_exclude']       = home_url( '/author/' );
$ss['additional_urls']       = implode( "\n", array( home_url( '/sitemap_index.xml' ), home_url( '/page-sitemap.xml' ), home_url( '/post-sitemap.xml' ), home_url( '/category-sitemap.xml' ), home_url( '/robots.txt' ) ) );
$ss['additional_files']      = get_stylesheet_directory() . '/assets/';
update_option( 'simply-static', $ss );

// Open on the site, not on the honeypot plugin's welcome screen.
delete_transient( 'fs_plugin_contact-form-7-honeypot_activated' );

flush_rewrite_rules();
echo "Kulaydagat setup done\n";
