<?php
/**
 * Title: Customer Testimonials
 * Slug: elayne/fandb-testimonials-food
 * Description: Three-column grid of customer reviews and testimonials for restaurants and cafes
 * Categories: elayne/food-beverage, elayne/testimonial, elayne/card-extended
 * Keywords: testimonials, reviews, customers, feedback, ratings, restaurant, dining
 * Viewport Width: 1200
 * Grid Config: 19rem - Complex card layout with star ratings, quotes, and customer info
 */
?>
<!-- wp:group {"metadata":{"categories":["elayne/food-beverage","elayne/testimonial","elayne/card-extended"],"patternName":"elayne/fandb-testimonials-food","name":"Customer Testimonials"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|x-large","bottom":"var:preset|spacing|x-large","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"secondary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-secondary-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--x-large);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--x-large);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:heading {"textAlign":"center","style":{"typography":{"fontWeight":"400"},"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"textColor":"primary","fontFamily":"heading","fontSize":"large"} -->
	<h2 class="wp-block-heading has-text-align-center has-primary-color has-text-color has-heading-font-family has-large-font-size" style="margin-bottom:var(--wp--preset--spacing--small);font-weight:400"><?php esc_html_e( 'What Our Guests Say', 'elayne' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|large"}}},"textColor":"main-accent","fontFamily":"body","fontSize":"base"} -->
	<p class="has-text-align-center has-main-accent-color has-text-color has-body-font-family has-base-font-size" style="margin-bottom:var(--wp--preset--spacing--large)"><?php esc_html_e( 'Read what our guests have to say about their dining experience', 'elayne' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"metadata":{"name":"Testimonials Grid"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|large"}},"layout":{"type":"grid","minimumColumnWidth":"19rem"}} -->
	<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"Testimonial Card 1"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|small"},"border":{"radius":"8px"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-base-background-color has-background" style="border-radius:8px;padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1"},"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"textColor":"border-light","fontSize":"medium"} -->
			<p class="has-text-align-center has-border-light-color has-text-color has-medium-font-size" style="margin-bottom:var(--wp--preset--spacing--small);line-height:1">⭐⭐⭐⭐⭐</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6","fontStyle":"italic"}},"textColor":"main","fontFamily":"body","fontSize":"small"} -->
			<p class="has-main-color has-text-color has-body-font-family has-small-font-size" style="font-style:italic;line-height:1.6"><?php esc_html_e( '"Absolutely exceptional dining experience! The seasonal menu showcases the finest local ingredients, and every dish was perfectly executed. Chef Alexandra\'s attention to detail is evident in every bite."', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|small"}}},"backgroundColor":"border-light"} -->
			<hr class="wp-block-separator has-text-color has-border-light-color has-alpha-channel-opacity has-border-light-background-color has-background" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:var(--wp--preset--spacing--small)"/>
			<!-- /wp:separator -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"primary","fontFamily":"body","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php esc_html_e( 'Sarah Thompson', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"main-accent","fontFamily":"body","fontSize":"x-small"} -->
			<p class="has-main-accent-color has-text-color has-body-font-family has-x-small-font-size"><?php esc_html_e( 'January 2026', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

		<!-- wp:group {"metadata":{"name":"Testimonial Card 2"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|small"},"border":{"radius":"8px"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-base-background-color has-background" style="border-radius:8px;padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1"},"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"textColor":"border-light","fontSize":"medium"} -->
			<p class="has-text-align-center has-border-light-color has-text-color has-medium-font-size" style="margin-bottom:var(--wp--preset--spacing--small);line-height:1">⭐⭐⭐⭐⭐</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6","fontStyle":"italic"}},"textColor":"main","fontFamily":"body","fontSize":"small"} -->
			<p class="has-main-color has-text-color has-body-font-family has-small-font-size" style="font-style:italic;line-height:1.6"><?php esc_html_e( '"The ambiance is perfect for both romantic dinners and business meetings. Outstanding wine selection and the staff\'s knowledge of pairings elevated our entire meal. We\'ll definitely be back!"', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|small"}}},"backgroundColor":"border-light"} -->
			<hr class="wp-block-separator has-text-color has-border-light-color has-alpha-channel-opacity has-border-light-background-color has-background" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:var(--wp--preset--spacing--small)"/>
			<!-- /wp:separator -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"primary","fontFamily":"body","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php esc_html_e( 'Michael Chen', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"main-accent","fontFamily":"body","fontSize":"x-small"} -->
			<p class="has-main-accent-color has-text-color has-body-font-family has-x-small-font-size"><?php esc_html_e( 'December 2025', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

		<!-- wp:group {"metadata":{"name":"Testimonial Card 3"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|medium","bottom":"var:preset|spacing|medium","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"},"blockGap":"var:preset|spacing|small"},"border":{"radius":"8px"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-base-background-color has-background" style="border-radius:8px;padding-top:var(--wp--preset--spacing--medium);padding-right:var(--wp--preset--spacing--medium);padding-bottom:var(--wp--preset--spacing--medium);padding-left:var(--wp--preset--spacing--medium)"><!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1"},"spacing":{"margin":{"bottom":"var:preset|spacing|small"}}},"textColor":"border-light","fontSize":"medium"} -->
			<p class="has-text-align-center has-border-light-color has-text-color has-medium-font-size" style="margin-bottom:var(--wp--preset--spacing--small);line-height:1">⭐⭐⭐⭐⭐</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6","fontStyle":"italic"}},"textColor":"main","fontFamily":"body","fontSize":"small"} -->
			<p class="has-main-color has-text-color has-body-font-family has-small-font-size" style="font-style:italic;line-height:1.6"><?php esc_html_e( '"From the warm welcome to the exquisite dessert, everything was impeccable. The outdoor terrace is stunning, and the farm-to-table philosophy really shines through. Best restaurant in the city!"', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|small","bottom":"var:preset|spacing|small"}}},"backgroundColor":"border-light"} -->
			<hr class="wp-block-separator has-text-color has-border-light-color has-alpha-channel-opacity has-border-light-background-color has-background" style="margin-top:var(--wp--preset--spacing--small);margin-bottom:var(--wp--preset--spacing--small)"/>
			<!-- /wp:separator -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"primary","fontFamily":"body","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php esc_html_e( 'Emma Rodriguez', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"main-accent","fontFamily":"body","fontSize":"x-small"} -->
			<p class="has-main-accent-color has-text-color has-body-font-family has-x-small-font-size"><?php esc_html_e( 'November 2025', 'elayne' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
