<?php
/**
 * Title: Footer card with cutout portrait
 * Slug: kulaydagat/footer
 * Categories: kulaydagat
 * Inserter: no
 * Description: Cobalt "start a project" card with the designer standing behind it.
 *
 * @package Kulaydagat
 */
?>
<!-- wp:group {"tagName":"footer","align":"full","className":"kulaydagat-footer","layout":{"type":"constrained","contentSize":"1320px"}} -->
<footer class="wp-block-group alignfull kulaydagat-footer">
<!-- wp:group {"className":"kulaydagat-footer-stage","layout":{"type":"default"}} -->
<div class="wp-block-group kulaydagat-footer-stage">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kulaydagat-footer-cutout"} -->
<figure class="wp-block-image size-full kulaydagat-footer-cutout"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/img/mika-wave.webp" alt="" width="386" height="586" loading="lazy"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kulaydagat-footer-card","layout":{"type":"default"}} -->
<div class="wp-block-group kulaydagat-footer-card">
<!-- wp:heading {"level":2,"className":"kulaydagat-footer-title"} -->
<h2 class="wp-block-heading kulaydagat-footer-title">Let's make your shop <span class="kulaydagat-hand">hard to miss.</span></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kulaydagat-footer-lede"} -->
<p class="kulaydagat-footer-lede">Tell me about the shop, the people who line up there and the date you open. I reply within two working days.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"kulaydagat-footer-actions","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group kulaydagat-footer-actions">
<!-- wp:paragraph {"className":"kulaydagat-email"} -->
<p class="kulaydagat-email"><a href="mailto:hello@kulaydagat.example">hello@kulaydagat.example</a></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Start a project</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:list {"className":"kulaydagat-footer-links"} -->
<ul class="wp-block-list kulaydagat-footer-links">
<!-- wp:list-item --><li><a href="/work/">Work</a></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/about/">About</a></li><!-- /wp:list-item -->
<!-- wp:list-item --><li><a href="/contact/">Contact</a></li><!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"kulaydagat-disclaimer","fontSize":"small"} -->
<p class="kulaydagat-disclaimer has-small-font-size"><strong>Kulaydagat is a fictional studio</strong> and every client here is invented. This is a sample WordPress site designed and built by <a href="https://paolo-espero.vercel.app">Paolo Espero</a>. Photos are public domain (<a href="/about/#credits">credits</a>); stickers and project art were drawn for this site.</p>
<!-- /wp:paragraph -->
</footer>
<!-- /wp:group -->
