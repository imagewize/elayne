<?php
/**
 * Title: Store Hero
 * Slug: elayne/woocommerce/woo-hero
 * Description: Two-column hero — left text with CTA buttons, right decorative cover with watermark
 * Categories: elayne/woocommerce
 * Keywords: hero, store, banner, cta, collection
 * Viewport Width: 1280
 * Block Types:
 * Post Types:
 * Inserter: true
 *
 * @package Elayne
 * @version 1.0.0
 */
?>
<!-- wp:columns {"metadata":{"categories":["elayne/woocommerce"],"patternName":"elayne/woocommerce/woo-hero","name":"Store Hero"},"className":"alignfull","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
<div class="wp-block-columns alignfull"><!-- wp:column {"verticalAlignment":"stretch","style":{"spacing":{"padding":{"top":"var:preset|spacing|xx-large","right":"var:preset|spacing|x-large","bottom":"var:preset|spacing|xx-large","left":"var:preset|spacing|x-large"}}},"backgroundColor":"main"} -->
<div class="wp-block-column is-vertically-aligned-stretch has-main-background-color has-background" style="padding-top:var(--wp--preset--spacing--xx-large);padding-right:var(--wp--preset--spacing--x-large);padding-bottom:var(--wp--preset--spacing--xx-large);padding-left:var(--wp--preset--spacing--x-large)"><!-- wp:group {"metadata":{"name":"Hero Content"},"style":{"spacing":{"blockGap":"var:preset|spacing|medium"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"Eyebrow Row"},"className":"elayne-hero-eyebrow-row","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group elayne-hero-eyebrow-row"><!-- wp:separator {"className":"elayne-hero-eyebrow-line","backgroundColor":"accent-light"} -->
<hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background elayne-hero-eyebrow-line"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.22em","textTransform":"uppercase"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent-light"} -->
<p class="has-accent-light-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.22em;text-transform:uppercase"><?php esc_html_e( 'New Collection 2025', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontStyle":"normal","fontWeight":"300","lineHeight":"1.05","letterSpacing":"-0.01em"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontSize":"xx-large","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-base-color has-text-color has-heading-font-family has-xx-large-font-size" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;letter-spacing:-0.01em;line-height:1.05"><?php esc_html_e( 'Refined', 'elayne' ); ?><br><em style="color:var(--elayne-accent-light)"><?php esc_html_e( 'Elegance', 'elayne' ); ?></em><br><?php esc_html_e( 'Defined', 'elayne' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Hero Description"},"className":"elayne-hero-desc","layout":{"type":"default"}} -->
<div class="wp-block-group elayne-hero-desc"><!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontWeight":"300","lineHeight":"1.8"}},"textColor":"base","fontSize":"small"} -->
<p class="has-base-color has-text-color has-small-font-size" style="margin-top:0;margin-bottom:0;font-weight:300;line-height:1.8"><?php esc_html_e( 'Premium professional accessories crafted for the discerning practitioner. Where function meets uncompromising sophistication.', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"elayne-hero-buttons","style":{"spacing":{"blockGap":"var:preset|spacing|small","margin":{"top":"var:preset|spacing|large"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left"}} -->
<div class="wp-block-buttons elayne-hero-buttons" style="margin-top:var(--wp--preset--spacing--large)"><!-- wp:button {"backgroundColor":"accent","textColor":"tertiary","className":"is-style-fill","style":{"border":{"radius":"0"},"typography":{"fontStyle":"normal","fontWeight":"500","letterSpacing":"0.16em","textTransform":"uppercase"}}} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-tertiary-color has-accent-background-color has-text-color has-background wp-element-button" style="border-radius:0;font-style:normal;font-weight:500;letter-spacing:0.16em;text-transform:uppercase"><?php esc_html_e( 'Shop Collection', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"base","className":"is-style-outline","style":{"border":{"radius":"0","width":"1px"},"typography":{"fontStyle":"normal","fontWeight":"500","letterSpacing":"0.16em","textTransform":"uppercase"}},"borderColor":"base"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color has-border-color has-base-border-color wp-element-button" style="border-width:1px;border-radius:0;font-style:normal;font-weight:500;letter-spacing:0.16em;text-transform:uppercase"><?php esc_html_e( 'Discover More', 'elayne' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"stretch","className":"elayne-woo-hero-column","style":{"spacing":{"padding":"0"}},"backgroundColor":"secondary"} -->
<div class="wp-block-column is-vertically-aligned-stretch elayne-woo-hero-column has-secondary-background-color has-background" style="padding:0"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/patterns/images/store/leather-bag.webp","alt":"<?php echo esc_attr__( 'Leather bag', 'elayne' ); ?>","dimRatio":30,"minHeight":600,"minHeightUnit":"px","className":"elayne-woo-hero-cover","style":{"dimensions":{"minHeight":"600px"},"spacing":{"padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover elayne-woo-hero-cover" style="min-height:600px;padding-top:var(--wp--preset--spacing--xx-large);padding-bottom:var(--wp--preset--spacing--xx-large)"><img class="wp-block-cover__image-background" alt="<?php echo esc_attr__( 'Leather bag', 'elayne' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/patterns/images/store/leather-bag.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","className":"elayne-hero-watermark","style":{"typography":{"fontStyle":"normal","fontWeight":"300","letterSpacing":"-0.05em"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent-light","fontSize":"x-large"} -->
<p class="has-text-align-center elayne-hero-watermark has-accent-light-color has-text-color has-x-large-font-size" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;letter-spacing:-0.05em"><?php esc_html_e( 'ELAYNE', 'elayne' ); ?><br><?php esc_html_e( 'COLLECTION', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Hero Bottom Strip"},"className":"is-layout-flex wp-block-group-is-layout-flex","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-small","right":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|x-large"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-layout-flex wp-block-group-is-layout-flex" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--x-large);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--x-large)"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"main-accent","fontSize":"medium"} -->
<p class="has-main-accent-color has-text-color has-medium-font-size" style="margin-top:0;margin-bottom:0;font-style:italic;font-weight:400"><?php esc_html_e( 'Artisan crafted since 2018', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"right","style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.18em","textTransform":"uppercase"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"main-accent"} -->
<p class="has-text-align-right has-main-accent-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.18em;text-transform:uppercase"><?php esc_html_e( 'Scroll to explore', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
