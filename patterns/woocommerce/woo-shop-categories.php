<?php
/**
 * Title: Shop by Category
 * Slug: elayne/woocommerce/woo-shop-categories
 * Description: Five-card category grid — section header, one large featured card left, four smaller cards right
 * Categories: elayne/woocommerce
 * Keywords: shop, categories, category, grid, featured
 * Viewport Width: 1280
 * Block Types:
 * Post Types:
 * Inserter: true
 *
 * @package Elayne
 * @version 1.0.0
 */
?>
<!-- wp:group {"align":"wide","metadata":{"categories":["elayne/woocommerce"],"patternName":"elayne/woocommerce/woo-shop-categories","name":"Shop by Category"},"style":{"spacing":{"blockGap":"var:preset|spacing|large","padding":{"top":"var:preset|spacing|xx-large","bottom":"var:preset|spacing|xx-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--xx-large);padding-bottom:var(--wp--preset--spacing--xx-large)"><!-- wp:group {"metadata":{"name":"Categories Header"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.22em","textTransform":"uppercase"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent"} -->
<p class="has-accent-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.22em;text-transform:uppercase"><?php esc_html_e( 'Shop by Category', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"300","lineHeight":"1.1","letterSpacing":"-0.01em"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary","fontSize":"x-large","fontFamily":"heading"} -->
<h2 class="wp-block-heading has-primary-color has-text-color has-heading-font-family has-x-large-font-size" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;letter-spacing:-0.01em;line-height:1.1"><?php esc_html_e( 'Curated for the', 'elayne' ); ?><br><em style="color:var(--wp--preset--color--main-accent)"><?php esc_html_e( 'Professional', 'elayne' ); ?></em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Categories Grid"},"align":"wide","className":"is-style-elayne-woo-categories-grid","style":{"spacing":{"blockGap":"0","margin":{"bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-elayne-woo-categories-grid" style="margin-bottom:0"><!-- wp:cover {"minHeight":680,"minHeightUnit":"px","dimRatio":90,"overlayColor":"main","style":{"dimensions":{"minHeight":"680px"},"spacing":{"padding":{"top":"var:preset|spacing|xx-large","right":"var:preset|spacing|large","bottom":"var:preset|spacing|xx-large","left":"var:preset|spacing|large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover" style="min-height:680px;padding-top:var(--wp--preset--spacing--xx-large);padding-right:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--xx-large);padding-left:var(--wp--preset--spacing--large)"><span aria-hidden="true" class="wp-block-cover__background has-main-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"Category Card Content 1"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.2em","textTransform":"uppercase"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent-light","fontFamily":"heading"} -->
<p class="has-accent-light-color has-text-color has-heading-font-family" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.2em;text-transform:uppercase"><?php esc_html_e( 'Featured Category', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"300","lineHeight":"1.2"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontSize":"x-large","fontFamily":"heading"} -->
<h3 class="wp-block-heading has-base-color has-text-color has-heading-font-family has-x-large-font-size" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;line-height:1.2"><?php esc_html_e( 'Leather Portfolios &amp; Briefcases', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.16em","textTransform":"uppercase"},"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"0"}}},"textColor":"accent-light"} -->
<p class="has-accent-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.16em;text-transform:uppercase"><a href="#" style="color:inherit;text-decoration:none"><?php esc_html_e( 'Shop Now', 'elayne' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"minHeight":330,"minHeightUnit":"px","dimRatio":90,"overlayColor":"main","style":{"dimensions":{"minHeight":"330px"},"spacing":{"padding":{"top":"var:preset|spacing|x-large","right":"var:preset|spacing|large","bottom":"var:preset|spacing|x-large","left":"var:preset|spacing|large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover" style="min-height:330px;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--large)"><span aria-hidden="true" class="wp-block-cover__background has-main-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"Category Card Content 2"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.2em","textTransform":"uppercase"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent-light","fontFamily":"heading"} -->
<p class="has-accent-light-color has-text-color has-heading-font-family" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.2em;text-transform:uppercase"><?php esc_html_e( 'Collection', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"300","lineHeight":"1.2"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontSize":"large","fontFamily":"heading"} -->
<h3 class="wp-block-heading has-base-color has-text-color has-heading-font-family has-large-font-size" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;line-height:1.2"><?php esc_html_e( 'Writing Instruments', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.16em","textTransform":"uppercase"},"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"0"}}},"textColor":"accent-light"} -->
<p class="has-accent-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.16em;text-transform:uppercase"><a href="#" style="color:inherit;text-decoration:none"><?php esc_html_e( 'Explore', 'elayne' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"minHeight":330,"minHeightUnit":"px","dimRatio":90,"overlayColor":"main","style":{"dimensions":{"minHeight":"330px"},"spacing":{"padding":{"top":"var:preset|spacing|x-large","right":"var:preset|spacing|large","bottom":"var:preset|spacing|x-large","left":"var:preset|spacing|large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover" style="min-height:330px;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--large)"><span aria-hidden="true" class="wp-block-cover__background has-main-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"Category Card Content 3"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.2em","textTransform":"uppercase"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent-light","fontFamily":"heading"} -->
<p class="has-accent-light-color has-text-color has-heading-font-family" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.2em;text-transform:uppercase"><?php esc_html_e( 'Collection', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"300","lineHeight":"1.2"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontSize":"large","fontFamily":"heading"} -->
<h3 class="wp-block-heading has-base-color has-text-color has-heading-font-family has-large-font-size" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;line-height:1.2"><?php esc_html_e( 'Legal Stationery', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.16em","textTransform":"uppercase"},"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"0"}}},"textColor":"accent-light"} -->
<p class="has-accent-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.16em;text-transform:uppercase"><a href="#" style="color:inherit;text-decoration:none"><?php esc_html_e( 'Explore', 'elayne' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"minHeight":330,"minHeightUnit":"px","dimRatio":90,"overlayColor":"main","style":{"dimensions":{"minHeight":"330px"},"spacing":{"padding":{"top":"var:preset|spacing|x-large","right":"var:preset|spacing|large","bottom":"var:preset|spacing|x-large","left":"var:preset|spacing|large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover" style="min-height:330px;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--large)"><span aria-hidden="true" class="wp-block-cover__background has-main-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"Category Card Content 4"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.2em","textTransform":"uppercase"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent-light","fontFamily":"heading"} -->
<p class="has-accent-light-color has-text-color has-heading-font-family" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.2em;text-transform:uppercase"><?php esc_html_e( 'New Arrivals', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"300","lineHeight":"1.2"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontSize":"large","fontFamily":"heading"} -->
<h3 class="wp-block-heading has-base-color has-text-color has-heading-font-family has-large-font-size" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;line-height:1.2"><?php esc_html_e( 'Desk Accessories', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.16em","textTransform":"uppercase"},"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"0"}}},"textColor":"accent-light"} -->
<p class="has-accent-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.16em;text-transform:uppercase"><a href="#" style="color:inherit;text-decoration:none"><?php esc_html_e( 'Explore', 'elayne' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"minHeight":330,"minHeightUnit":"px","dimRatio":90,"overlayColor":"main","style":{"dimensions":{"minHeight":"330px"},"spacing":{"padding":{"top":"var:preset|spacing|x-large","right":"var:preset|spacing|large","bottom":"var:preset|spacing|x-large","left":"var:preset|spacing|large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover" style="min-height:330px;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--large);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--large)"><span aria-hidden="true" class="wp-block-cover__background has-main-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"Category Card Content 5"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.2em","textTransform":"uppercase"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent-light","fontFamily":"heading"} -->
<p class="has-accent-light-color has-text-color has-heading-font-family" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.2em;text-transform:uppercase"><?php esc_html_e( 'Gifting', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"300","lineHeight":"1.2"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontSize":"large","fontFamily":"heading"} -->
<h3 class="wp-block-heading has-base-color has-text-color has-heading-font-family has-large-font-size" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;line-height:1.2"><?php esc_html_e( 'Corporate Sets', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontStyle":"normal","fontWeight":"400","letterSpacing":"0.16em","textTransform":"uppercase"},"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"0"}}},"textColor":"accent-light"} -->
<p class="has-accent-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:0;font-size:var(--wp--preset--font-size--small);font-style:normal;font-weight:400;letter-spacing:0.16em;text-transform:uppercase"><a href="#" style="color:inherit;text-decoration:none"><?php esc_html_e( 'Explore', 'elayne' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

