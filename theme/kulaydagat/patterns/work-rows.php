<?php
/**
 * Title: Work rows (moving)
 * Slug: kulaydagat/work-rows
 * Categories: kulaydagat
 * Description: Two rows of the latest projects that slide sideways in opposite directions as you scroll. Add a project as a post with a featured image and it appears here.
 *
 * @package Kulaydagat
 */
?>
<!-- wp:group {"align":"full","className":"kulaydagat-work","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-group alignfull kulaydagat-work">
<!-- wp:group {"className":"kulaydagat-work-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group kulaydagat-work-head"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size">Fresh off the <span class="kulaydagat-hand">drawing table</span></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kulaydagat-arrow-link"} -->
<p class="kulaydagat-arrow-link"><a href="/work/">See all the work</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:query {"queryId":1,"query":{"perPage":8,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"full","className":"kulaydagat-row"} -->
<div class="wp-block-query alignfull kulaydagat-row"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:pattern {"slug":"kulaydagat/work-card"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:query {"queryId":2,"query":{"perPage":8,"pages":0,"offset":8,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"full","className":"kulaydagat-row kulaydagat-row--reverse"} -->
<div class="wp-block-query alignfull kulaydagat-row kulaydagat-row--reverse"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:pattern {"slug":"kulaydagat/work-card"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
