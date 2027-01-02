<?php
/**
 * Title: Home Bold Call to Action
 * Slug: elayne/home-bold-cta
 * Description: A dark textured rounded panel with a centred display heading, one line of text and two buttons
 * Categories: elayne/call-to-action
 * Keywords: cta, download, dark, stage, home, bold
 * Viewport Width: 1400
 * Block Types: core/group
 */
?>
<!-- wp:group {"metadata":{"patternName":"elayne/home-bold-cta","name":"Home Bold Call to Action"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"},"margin":{"top":"0","bottom":"0"}}},"align":"full","backgroundColor":"tertiary","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull has-tertiary-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--xx-large);padding-bottom:var(--wp--preset--spacing--xx-large)"><!-- wp:group {"metadata":{"name":"Call to Action"},"style":{"spacing":{"blockGap":"var:preset|spacing|x-large"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"CTA Stage"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|medium"}},"align":"wide","className":"is-style-home-bold-stage home-bold-stage-cta","backgroundColor":"primary-alt","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-home-bold-stage home-bold-stage-cta has-base-color has-primary-alt-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xx-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--xx-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:heading {"textAlign":"center","textColor":"base","fontSize":"xxx-large"} -->
<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color has-xxx-large-font-size"><?php esc_html_e( 'Have a page up tonight', 'elayne' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"accent-light","fontSize":"medium"} -->
<p class="has-text-align-center has-accent-light-color has-text-color has-medium-font-size"><?php esc_html_e( 'Free on WordPress.org. No page builder needed.', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"base","textColor":"main"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-main-color has-base-background-color has-text-color has-background wp-element-button" href="#"><?php esc_html_e( 'Download Elayne', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"base","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color wp-element-button" href="#industries"><?php esc_html_e( 'See the demos', 'elayne' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
