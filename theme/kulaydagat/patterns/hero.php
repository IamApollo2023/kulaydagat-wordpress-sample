<?php
/**
 * Title: Hero with portrait and stickers
 * Slug: kulaydagat/hero
 * Categories: kulaydagat
 * Description: Designer portrait on a coloured card, a big hello, and stickers visitors can drag around the page.
 *
 * @package Kulaydagat
 */

$kulaydagat_img = esc_url( get_stylesheet_directory_uri() . '/assets/img' );
?>
<!-- wp:group {"align":"full","className":"kulaydagat-hero","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-group alignfull kulaydagat-hero">
<!-- wp:columns {"verticalAlignment":"center","className":"kulaydagat-hero-cols"} -->
<div class="wp-block-columns are-vertically-aligned-center kulaydagat-hero-cols">
<!-- wp:column {"verticalAlignment":"center","width":"40%","className":"kulaydagat-hero-portrait-col"} -->
<div class="wp-block-column is-vertically-aligned-center kulaydagat-hero-portrait-col" style="flex-basis:40%">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kulaydagat-portrait"} -->
<figure class="wp-block-image size-full kulaydagat-portrait"><img src="<?php echo $kulaydagat_img; ?>/mika-palette.webp" alt="Mika, the illustrator behind Kulaydagat, smiling in a straw hat and holding a paint palette" width="537" height="1100" fetchpriority="high"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","className":"kulaydagat-hero-text"} -->
<div class="wp-block-column is-vertically-aligned-center kulaydagat-hero-text">
<!-- wp:heading {"level":1,"className":"kulaydagat-hero-title"} -->
<h1 class="wp-block-heading kulaydagat-hero-title">Hi, I'm Mika. I draw brands for <span class="kulaydagat-hand">cafés, bakeshops and surf shacks</span> in La Union.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kulaydagat-lede"} -->
<p class="kulaydagat-lede">Kulaydagat is a two-desk illustration and brand studio in San Fernando. Logos, labels, menus, posters, and the stickers your customers end up putting on their laptops.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"kulaydagat-hero-buttons"} -->
<div class="wp-block-buttons kulaydagat-hero-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/work/">See the work</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/contact/">Start a project</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"kulaydagat-psst"} -->
<p class="kulaydagat-psst"><strong>Psst!</strong> Grab a sticker and drag it around the page.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:group {"className":"kulaydagat-stickers","layout":{"type":"default"}} -->
<div class="wp-block-group kulaydagat-stickers">
<?php
foreach ( array(
	array( 'mango', 'Smiling mango' ),
	array( 'sun', 'Smiling sun' ),
	array( 'halo-halo', 'Halo-halo glass with a cherry on top' ),
	array( 'surfboard', 'Coral surfboard' ),
	array( 'sampaguita', 'Sampaguita flower' ),
	array( 'calamansi', 'Smiling calamansi' ),
) as $kulaydagat_s ) :
	?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-sticker kulaydagat-sticker--<?php echo esc_attr( $kulaydagat_s[0] ); ?>"} -->
<figure class="wp-block-image size-full is-style-sticker kulaydagat-sticker--<?php echo esc_attr( $kulaydagat_s[0] ); ?>"><img src="<?php echo $kulaydagat_img; ?>/stickers/<?php echo esc_attr( $kulaydagat_s[0] ); ?>.svg" alt="<?php echo esc_attr( $kulaydagat_s[1] ); ?>" width="220" height="220"/></figure>
<!-- /wp:image -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
