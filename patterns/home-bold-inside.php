<?php
/**
 * Title: Home Bold Bento Features
 * Slug: elayne/home-bold-inside
 * Description: Bento grid of white feature cards on a tinted page: patterns, style variations with a preview, shop, one contrast card and three short facts
 * Categories: elayne/features
 * Keywords: bento, features, styles, shop, patterns, home, bold
 * Viewport Width: 1400
 * Block Types: core/group
 */
?>
<!-- wp:group {"metadata":{"patternName":"elayne/home-bold-inside","name":"Home Bold Bento Features"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|xx-large"},"margin":{"top":"0","bottom":"0"}}},"align":"full","anchor":"inside","backgroundColor":"tertiary","layout":{"type":"default"}} -->
<div id="inside" class="wp-block-group alignfull has-tertiary-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-bottom:var(--wp--preset--spacing--xx-large)"><!-- wp:group {"metadata":{"name":"Inside"},"style":{"spacing":{"blockGap":"var:preset|spacing|x-large"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"Inside Header"},"align":"wide","className":"is-style-home-bold-head","style":{"spacing":{"blockGap":"var:preset|spacing|medium"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-home-bold-head"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Everything a small business site needs, already designed', 'elayne' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"main-accent","fontSize":"medium"} -->
<p class="has-main-accent-color has-text-color has-medium-font-size"><?php esc_html_e( 'Sections, whole pages, colours and a shop. All of it is edited in the WordPress Site Editor.', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Bento Grid"},"align":"wide","className":"is-style-home-bold-bento","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-home-bold-bento"><!-- wp:group {"metadata":{"name":"Patterns Cell"},"className":"is-style-home-bold-cell home-bold-span-4","backgroundColor":"base","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-cell home-bold-span-4 has-base-background-color has-background"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"home-bold-icon"} -->
<figure class="wp-block-image size-full home-bold-icon"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/patterns/images/home/icon-patterns.svg" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( '140+ patterns', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color"><?php esc_html_e( 'Heroes, services, team, pricing, FAQ and contact sections, plus full pages you insert in one click.', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"home-bold-pill"} -->
<div class="wp-block-buttons home-bold-pill"><!-- wp:button {"backgroundColor":"tertiary","textColor":"main"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-main-color has-tertiary-background-color has-text-color has-background wp-element-button" href="#"><?php esc_html_e( 'Browse the patterns', 'elayne' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Style Variations Cell"},"className":"is-style-home-bold-cell home-bold-span-8 home-bold-cell-split","backgroundColor":"base","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-cell home-bold-span-8 home-bold-cell-split has-base-background-color has-background"><!-- wp:group {"metadata":{"name":"Style Variations Cell Text"},"className":"home-bold-cell-text","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group home-bold-cell-text"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"home-bold-icon"} -->
<figure class="wp-block-image size-full home-bold-icon"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/patterns/images/home/icon-styles.svg" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( '8 style variations', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color"><?php esc_html_e( 'Choose a style and every page takes its colours and fonts. Try one:', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"home-bold-swatches"} -->
<div class="wp-block-buttons home-bold-swatches"><!-- wp:button {"backgroundColor":"main","textColor":"base"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-base-color has-main-background-color has-text-color has-background wp-element-button" href="#"><?php esc_html_e( 'Bistro', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Spa and Wellness', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Home Improvement', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Nail Salon', 'elayne' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Style Preview"},"className":"is-style-home-bold-stage home-bold-stage-peek","backgroundColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-stage home-bold-stage-peek has-primary-background-color has-background"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/patterns/images/home/demo-style-preview.webp" alt="<?php echo esc_attr__( 'Preview of a page in the Bistro style', 'elayne' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Shop Cell"},"className":"is-style-home-bold-cell home-bold-span-7 home-bold-cell-split","backgroundColor":"base","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-cell home-bold-span-7 home-bold-cell-split has-base-background-color has-background"><!-- wp:group {"metadata":{"name":"Shop Cell Text"},"className":"home-bold-cell-text","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group home-bold-cell-text"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"home-bold-icon"} -->
<figure class="wp-block-image size-full home-bold-icon"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/patterns/images/home/icon-shop.svg" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'A shop that matches the site', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color"><?php esc_html_e( 'Shop front, filters, product pages, cart and checkout for WooCommerce, in the same style as every other page.', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"home-bold-pill"} -->
<div class="wp-block-buttons home-bold-pill"><!-- wp:button {"backgroundColor":"tertiary","textColor":"main"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-main-color has-tertiary-background-color has-text-color has-background wp-element-button" href="#"><?php esc_html_e( 'View the shop demo', 'elayne' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Shop Preview"},"className":"is-style-home-bold-stage home-bold-stage-shot","backgroundColor":"primary-alt","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-stage home-bold-stage-shot has-primary-alt-background-color has-background"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/patterns/images/store/leather-bag.webp" alt="<?php echo esc_attr__( 'A leather bag with a tie and notebook', 'elayne' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Blocks Cell"},"className":"is-style-home-bold-cell home-bold-span-5","backgroundColor":"primary","textColor":"on-primary","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-cell home-bold-span-5 has-on-primary-color has-primary-background-color has-text-color has-background"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"home-bold-icon"} -->
<figure class="wp-block-image size-full home-bold-icon"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/patterns/images/home/icon-blocks-white.svg" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'WordPress blocks, and nothing else', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'No page builder, no plugin of its own and no settings screen. What you edit is what WordPress gives you.', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"home-bold-pill"} -->
<div class="wp-block-buttons home-bold-pill"><!-- wp:button {"backgroundColor":"base","textColor":"main"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-main-color has-base-background-color has-text-color has-background wp-element-button" href="#"><?php esc_html_e( 'Read the documentation', 'elayne' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Fast by Default Cell"},"className":"is-style-home-bold-cell home-bold-span-4 home-bold-cell-short","backgroundColor":"base","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-cell home-bold-span-4 home-bold-cell-short has-base-background-color has-background"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Fast by default', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color"><?php esc_html_e( 'No build tools, and each section loads only its own CSS.', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Readable in Every Style Cell"},"className":"is-style-home-bold-cell home-bold-span-4 home-bold-cell-short","backgroundColor":"base","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-cell home-bold-span-4 home-bold-cell-short has-base-background-color has-background"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Readable in every style', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color"><?php esc_html_e( 'Text and background pairs are checked for contrast.', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Ready to Translate Cell"},"className":"is-style-home-bold-cell home-bold-span-4 home-bold-cell-short","backgroundColor":"base","style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-home-bold-cell home-bold-span-4 home-bold-cell-short has-base-background-color has-background"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Ready to translate', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color"><?php esc_html_e( 'Every string in every pattern can be translated.', 'elayne' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
