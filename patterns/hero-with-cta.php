<?php
/**
 * Title: Hero Section with Call to Action
 * Slug: elayne/hero-with-cta
 * Description: Business-focused hero section with headline, description, and prominent call-to-action button
 * Categories: elayne/hero, elayne/call-to-action
 * Keywords: hero, call-to-action, landing, business, header
 * Viewport Width: 1200
 */
?>
<!-- wp:group {"metadata":{"categories":["elayne/hero","elayne/call-to-action"],"patternName":"elayne/hero-with-cta","name":"Hero Section with Call to Action"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxx-large","bottom":"var:preset|spacing|xxx-large","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--xxx-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--xxx-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"metadata":{"name":"Hero"},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"Hero Content"},"style":{"spacing":{"blockGap":"var:preset|spacing|medium"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":1,"textColor":"main","fontSize":"x-large","fontFamily":"open-sans"} -->
			<h1 class="wp-block-heading has-text-align-center has-main-color has-text-color has-open-sans-font-family has-x-large-font-size"><?php esc_html_e( 'Launch your idea with confidence', 'elayne' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"align":"center","textColor":"main-accent","fontSize":"base","fontFamily":"open-sans"} -->
			<p class="has-text-align-center has-main-accent-color has-text-color has-open-sans-font-family has-base-font-size"><?php esc_html_e( 'Build your product, attract users, and grow faster with our powerful tools designed for startups.', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
			<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","textColor":"base","style":{"typography":{"fontSize":"var:preset|font-size|base"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-base-color has-primary-background-color has-text-color has-background has-custom-font-size wp-element-button" style="font-size:var(--wp--preset--font-size--base)"><?php esc_html_e( 'Get Started', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"base","textColor":"primary","className":"is-style-outline","style":{"border":{"width":"2px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"var:preset|font-size|base"}},"borderColor":"primary"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-primary-color has-base-background-color has-text-color has-background has-link-color has-border-color has-primary-border-color has-custom-font-size wp-element-button" style="border-width:2px;font-size:var(--wp--preset--font-size--base)"><?php esc_html_e( 'Learn More', 'elayne' ); ?></a></div>
<!-- /wp:button --></div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
