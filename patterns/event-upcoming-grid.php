<?php
/**
 * Title: Upcoming Events Grid
 * Slug: elayne/event-upcoming-grid
 * Description: Display upcoming events in a responsive 3-column grid with event details
 * Categories: elayne/events, elayne/card-extended
 * Grid Config: 19rem (event cards with metadata, tags, and CTAs)
 * Keywords: events, calendar, upcoming, workshops, webinars, conferences
 * Viewport Width: 1200
 */
?>
<!-- wp:group {"metadata":{"categories":["elayne/events","elayne/card-extended"],"patternName":"elayne/event-upcoming-grid","name":"Upcoming Events Grid"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxx-large","bottom":"var:preset|spacing|xxx-large","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"base","textColor":"main","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-main-color has-base-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--xxx-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--xxx-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"metadata":{"name":"Header"},"style":{"spacing":{"blockGap":"var:preset|spacing|small"}},"layout":{"type":"constrained","wideSize":"1260px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","style":{"elements":{"link":{"color":{"text":"var:preset|color|main-accent"}}}},"textColor":"main-accent","fontSize":"xx-small"} -->
<p class="is-style-eyebrow has-main-accent-color has-text-color has-link-color has-xx-small-font-size"><?php esc_html_e( 'What\'s on', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontWeight":"700","lineHeight":"1.1","letterSpacing":"-0.02em"}},"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em;line-height:1.1"><?php esc_html_e( 'Upcoming events', 'elayne' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"main-accent","fontSize":"base"} -->
<p class="has-main-accent-color has-text-color has-base-font-size" style="line-height:1.6"><?php esc_html_e( 'Workshops, webinars, and meetups you can join.', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Events Grid"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|large"}},"layout":{"type":"grid","minimumColumnWidth":"19rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"Event Card 1"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"}},"border":{"radius":"var:preset|border-radius|lg","width":"1px"}},"borderColor":"border-light","backgroundColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-border-color has-border-light-border-color has-base-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--lg);padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"metadata":{"name":"Date Badge"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|x-small","right":"var:preset|spacing|x-small"},"blockGap":"3px"},"border":{"radius":"var:preset|border-radius|md","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group has-border-color has-border-light-border-color has-tertiary-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--md);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--x-small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--x-small)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|xx-small","fontWeight":"700","letterSpacing":"0.12em","textTransform":"uppercase"}},"textColor":"main-accent"} -->
<p class="has-text-align-center has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--xx-small);font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'DEC', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|xx-large","fontWeight":"800","lineHeight":"1","letterSpacing":"-0.02em"}}} -->
<p class="has-text-align-center" style="font-size:var(--wp--preset--font-size--xx-large);font-weight:800;letter-spacing:-0.02em;line-height:1"><?php esc_html_e( '19', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|x-small","fontWeight":"500"}},"textColor":"main-accent"} -->
<p class="has-text-align-center has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--x-small);font-weight:500"><?php esc_html_e( 'Fri', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Event Meta"},"style":{"spacing":{"blockGap":"var:preset|spacing|2-x-small"}},"layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|x-small","fontWeight":"600"},"spacing":{"padding":{"top":"var:preset|spacing|2-x-small","bottom":"var:preset|spacing|2-x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"primary-accent","backgroundColor":"primary-accent","textColor":"primary"} -->
<p class="has-primary-color has-primary-accent-background-color has-text-color has-background has-border-color has-primary-accent-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--2-x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--2-x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--x-small);font-weight:600"><?php esc_html_e( 'Online', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"500"}},"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--small);font-weight:500"><?php esc_html_e( '10:30 – 12:00 SGT', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|medium","fontWeight":"700","lineHeight":"1.3","letterSpacing":"-0.01em"}}} -->
<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--medium);font-weight:700;letter-spacing:-0.01em;line-height:1.3"><?php esc_html_e( 'Oceanarium Edu Tour', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","lineHeight":"1.6"}},"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--small);line-height:1.6"><?php esc_html_e( 'A guided learning session with activities and Q&A. Suitable for kids & parents.', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Event Tags"},"style":{"spacing":{"blockGap":"var:preset|spacing|x-small"}},"layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"500"},"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","textColor":"main-accent"} -->
<p class="has-main-accent-color has-tertiary-background-color has-text-color has-background has-border-color has-border-light-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--small);font-weight:500"><?php esc_html_e( '📍 Marina Bay / Sentosa', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"500"},"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","textColor":"main-accent"} -->
<p class="has-main-accent-color has-tertiary-background-color has-text-color has-background has-border-color has-border-light-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--small);font-weight:500"><?php esc_html_e( '📅 Limited seats', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","textColor":"base","style":{"border":{"radius":"var:preset|border-radius|sm","width":"1px"},"spacing":{"padding":{"left":"var:preset|spacing|medium","right":"var:preset|spacing|medium","top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small"}},"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"600"}},"borderColor":"primary-accent"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-base-color has-primary-background-color has-text-color has-background has-border-color has-primary-accent-border-color has-custom-font-size wp-element-button" style="border-width:1px;border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--medium);font-size:var(--wp--preset--font-size--small);font-weight:600"><?php esc_html_e( 'Register', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","backgroundColor":"base","textColor":"main","borderColor":"border-light","style":{"border":{"radius":"var:preset|border-radius|sm","width":"1px"},"spacing":{"padding":{"left":"var:preset|spacing|medium","right":"var:preset|spacing|medium","top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small"}},"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"600"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-main-color has-base-background-color has-text-color has-background has-border-color has-border-light-border-color has-custom-font-size wp-element-button" style="border-width:1px;border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--medium);font-size:var(--wp--preset--font-size--small);font-weight:600"><?php esc_html_e( 'Details', 'elayne' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Event Card 2"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"}},"border":{"radius":"var:preset|border-radius|lg","width":"1px"}},"borderColor":"border-light","backgroundColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-border-color has-border-light-border-color has-base-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--lg);padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"metadata":{"name":"Date Badge"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|x-small","right":"var:preset|spacing|x-small"},"blockGap":"3px"},"border":{"radius":"var:preset|border-radius|md","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group has-border-color has-border-light-border-color has-tertiary-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--md);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--x-small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--x-small)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|xx-small","fontWeight":"700","letterSpacing":"0.12em","textTransform":"uppercase"}},"textColor":"main-accent"} -->
<p class="has-text-align-center has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--xx-small);font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'JAN', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|xx-large","fontWeight":"800","lineHeight":"1","letterSpacing":"-0.02em"}}} -->
<p class="has-text-align-center" style="font-size:var(--wp--preset--font-size--xx-large);font-weight:800;letter-spacing:-0.02em;line-height:1"><?php esc_html_e( '06', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|x-small","fontWeight":"500"}},"textColor":"main-accent"} -->
<p class="has-text-align-center has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--x-small);font-weight:500"><?php esc_html_e( 'Tue', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Event Meta"},"style":{"spacing":{"blockGap":"var:preset|spacing|2-x-small"}},"layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|x-small","fontWeight":"600"},"spacing":{"padding":{"top":"var:preset|spacing|2-x-small","bottom":"var:preset|spacing|2-x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"primary","backgroundColor":"primary","textColor":"base"} -->
<p class="has-base-color has-primary-background-color has-text-color has-background has-border-color has-primary-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--2-x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--2-x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--x-small);font-weight:600"><?php esc_html_e( 'In-person', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|x-small","fontWeight":"500"}},"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--x-small);font-weight:500"><?php esc_html_e( '19:00 – 21:00', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|medium","fontWeight":"700","lineHeight":"1.3","letterSpacing":"-0.01em"}}} -->
<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--medium);font-weight:700;letter-spacing:-0.01em;line-height:1.3"><?php esc_html_e( 'WordPress Performance Night', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","lineHeight":"1.6"}},"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--small);line-height:1.6"><?php esc_html_e( 'Fast sites, Core Web Vitals, caching, and real-case speed audits.', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Event Tags"},"style":{"spacing":{"blockGap":"var:preset|spacing|x-small"}},"layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"500"},"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","textColor":"main-accent"} -->
<p class="has-main-accent-color has-tertiary-background-color has-text-color has-background has-border-color has-border-light-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--small);font-weight:500"><?php esc_html_e( '📍 Amsterdam, NL', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"500"},"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","textColor":"main-accent"} -->
<p class="has-main-accent-color has-tertiary-background-color has-text-color has-background has-border-color has-border-light-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--small);font-weight:500"><?php esc_html_e( '🔔 Free entry', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","textColor":"base","style":{"border":{"radius":"var:preset|border-radius|sm","width":"1px"},"spacing":{"padding":{"left":"var:preset|spacing|medium","right":"var:preset|spacing|medium","top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small"}},"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"600"}},"borderColor":"primary-accent"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-base-color has-primary-background-color has-text-color has-background has-border-color has-primary-accent-border-color has-custom-font-size wp-element-button" style="border-width:1px;border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--medium);font-size:var(--wp--preset--font-size--small);font-weight:600"><?php esc_html_e( 'Get tickets', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","backgroundColor":"base","textColor":"main","borderColor":"border-light","style":{"border":{"radius":"var:preset|border-radius|sm","width":"1px"},"spacing":{"padding":{"left":"var:preset|spacing|medium","right":"var:preset|spacing|medium","top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small"}},"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"600"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-main-color has-base-background-color has-text-color has-background has-border-color has-border-light-border-color has-custom-font-size wp-element-button" style="border-width:1px;border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--medium);font-size:var(--wp--preset--font-size--small);font-weight:600"><?php esc_html_e( 'Details', 'elayne' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Event Card 3"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"}},"border":{"radius":"var:preset|border-radius|lg","width":"1px"}},"borderColor":"border-light","backgroundColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-border-color has-border-light-border-color has-base-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--lg);padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:group {"metadata":{"name":"Date Badge"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|x-small","right":"var:preset|spacing|x-small"},"blockGap":"3px"},"border":{"radius":"var:preset|border-radius|md","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group has-border-color has-border-light-border-color has-tertiary-background-color has-background" style="border-width:1px;border-radius:var(--wp--preset--border-radius--md);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--x-small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--x-small)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|xx-small","fontWeight":"700","letterSpacing":"0.12em","textTransform":"uppercase"}},"textColor":"main-accent"} -->
<p class="has-text-align-center has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--xx-small);font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'FEB', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|xx-large","fontWeight":"800","lineHeight":"1","letterSpacing":"-0.02em"}}} -->
<p class="has-text-align-center" style="font-size:var(--wp--preset--font-size--xx-large);font-weight:800;letter-spacing:-0.02em;line-height:1"><?php esc_html_e( '14', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"var:preset|font-size|x-small","fontWeight":"500"}},"textColor":"main-accent"} -->
<p class="has-text-align-center has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--x-small);font-weight:500"><?php esc_html_e( 'Sat', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Event Meta"},"style":{"spacing":{"blockGap":"var:preset|spacing|2-x-small"}},"layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|x-small","fontWeight":"600"},"spacing":{"padding":{"top":"var:preset|spacing|2-x-small","bottom":"var:preset|spacing|2-x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"primary-accent","backgroundColor":"primary-accent","textColor":"primary"} -->
<p class="has-primary-color has-primary-accent-background-color has-text-color has-background has-border-color has-primary-accent-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--2-x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--2-x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--x-small);font-weight:600"><?php esc_html_e( 'Online', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|x-small","fontWeight":"500"}},"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--x-small);font-weight:500"><?php esc_html_e( '16:00 – 17:30', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"var:preset|font-size|medium","fontWeight":"700","lineHeight":"1.3","letterSpacing":"-0.01em"}}} -->
<h3 class="wp-block-heading" style="font-size:var(--wp--preset--font-size--medium);font-weight:700;letter-spacing:-0.01em;line-height:1.3"><?php esc_html_e( 'SEO for SMEs: Quick Wins', 'elayne' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","lineHeight":"1.6"}},"textColor":"main-accent"} -->
<p class="has-main-accent-color has-text-color" style="font-size:var(--wp--preset--font-size--small);line-height:1.6"><?php esc_html_e( 'A practical checklist you can apply today. Includes Q&A and templates.', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Event Tags"},"style":{"spacing":{"blockGap":"var:preset|spacing|x-small"}},"layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"500"},"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","textColor":"main-accent"} -->
<p class="has-main-accent-color has-tertiary-background-color has-text-color has-background has-border-color has-border-light-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--small);font-weight:500"><?php esc_html_e( '📍 Live stream', 'elayne' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"500"},"spacing":{"padding":{"top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small","left":"var:preset|spacing|small","right":"var:preset|spacing|small"}},"border":{"radius":"var:preset|border-radius|pill","width":"1px"}},"borderColor":"border-light","backgroundColor":"tertiary","textColor":"main-accent"} -->
<p class="has-main-accent-color has-tertiary-background-color has-text-color has-background has-border-color has-border-light-border-color" style="border-width:1px;border-radius:var(--wp--preset--border-radius--pill);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--small);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--small);font-size:var(--wp--preset--font-size--small);font-weight:500"><?php esc_html_e( '🔔 Recording included', 'elayne' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","textColor":"base","style":{"border":{"radius":"var:preset|border-radius|sm","width":"1px"},"spacing":{"padding":{"left":"var:preset|spacing|medium","right":"var:preset|spacing|medium","top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small"}},"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"600"}},"borderColor":"primary-accent"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-base-color has-primary-background-color has-text-color has-background has-border-color has-primary-accent-border-color has-custom-font-size wp-element-button" style="border-width:1px;border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--medium);font-size:var(--wp--preset--font-size--small);font-weight:600"><?php esc_html_e( 'Save seat', 'elayne' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","backgroundColor":"base","textColor":"main","borderColor":"border-light","style":{"border":{"radius":"var:preset|border-radius|sm","width":"1px"},"spacing":{"padding":{"left":"var:preset|spacing|medium","right":"var:preset|spacing|medium","top":"var:preset|spacing|x-small","bottom":"var:preset|spacing|x-small"}},"typography":{"fontSize":"var:preset|font-size|small","fontWeight":"600"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-main-color has-base-background-color has-text-color has-background has-border-color has-border-light-border-color has-custom-font-size wp-element-button" style="border-width:1px;border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--x-small);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-small);padding-left:var(--wp--preset--spacing--medium);font-size:var(--wp--preset--font-size--small);font-weight:600"><?php esc_html_e( 'Details', 'elayne' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
