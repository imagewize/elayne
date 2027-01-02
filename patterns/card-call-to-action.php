<?php
/**
 * Title: Card Call to Action
 * Slug: elayne/card-call-to-action
 * Description: Modular CTA component for landing pages, blog sidebars, and conversion-focused sections
 * Categories: elayne/call-to-action
 * Keywords: cta, call to action, card, conversion, button, action
 * Viewport Width: 600
 */
?>
<!-- wp:group {"metadata":{"categories":["elayne/call-to-action"],"patternName":"elayne/card-call-to-action","name":"Card Call to Action"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|large","bottom":"var:preset|spacing|large","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|medium"},"border":{"radius":"8px"}},"backgroundColor":"base","layout":{"type":"constrained","contentSize":"400px"}} -->
<div class="wp-block-group has-base-background-color has-background" style="border-radius:8px;padding-top:var(--wp--preset--spacing--large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"metadata":{"name":"Card Header"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-text-align-center has-large-font-size"><?php esc_html_e( 'Ready to Get Started?', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'Let\'s discuss your next project and how we can help you achieve your goals with a customized solution.', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"border":{"radius":"100px"},"dimensions":{"width":"100%"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" style="border-radius:100px"><?php esc_html_e( 'Request Quote', 'elayne' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
