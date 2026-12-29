<?php
/**
 * Elayne functions and definitions
 *
 * @package Elayne
 * @since   0.1.0
 */

namespace Elayne;

/**
 * Set up theme defaults and register various WordPress features.
 */
function elayne_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'elayne', get_template_directory() . '/languages' );

	// Enqueue editor styles.
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/css/editor.css' );

	// Remove core block patterns.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\elayne_setup' );

/**
 * Register custom template part areas.
 *
 * @param array $areas Existing template part areas.
 * @return array Modified template part areas.
 */
function elayne_template_part_areas( $areas ) {
	$areas[] = array(
		'area'        => 'menu',
		'area_tag'    => 'nav',
		'label'       => __( 'Menu', 'elayne' ),
		'description' => __( 'The Menu template part area is used for navigation menus.', 'elayne' ),
		'icon'        => 'navigation',
	);

	$areas[] = array(
		'area'        => 'sidebar',
		'area_tag'    => 'aside',
		'label'       => __( 'Sidebar', 'elayne' ),
		'description' => __( 'The Sidebar template part area is used for sidebar content.', 'elayne' ),
		'icon'        => 'layout',
	);

	return $areas;
}
add_filter( 'default_wp_template_part_areas', __NAMESPACE__ . '\elayne_template_part_areas' );

/**
 * Enqueue styles.
 */
function elayne_enqueue_styles() {
	wp_enqueue_style(
		'elayne-style',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\elayne_enqueue_styles' );

/**
 * Enqueue WooCommerce styles.
 */
function elayne_enqueue_woocommerce_styles() {
	if ( class_exists( 'WooCommerce' ) ) {
		// Main WooCommerce CSS.
		if ( file_exists( get_template_directory() . '/assets/styles/woocommerce.css' ) ) {
			wp_enqueue_style(
				'elayne-woocommerce-style',
				get_template_directory_uri() . '/assets/styles/woocommerce.css',
				array(),
				(string) filemtime( get_template_directory() . '/assets/styles/woocommerce.css' )
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\elayne_enqueue_woocommerce_styles' );

/**
 * WooCommerce block templates shipped by this theme.
 *
 * @return string[] Template slugs.
 */
function elayne_woocommerce_template_slugs() {
	return array(
		'archive-product',
		'archive-product-spa',
		'archive-product-store',
		'single-product',
		'taxonomy-product_cat',
		'taxonomy-product_cat-store',
	);
}

/**
 * Register the WooCommerce integration hooks that apply to this site.
 *
 * The theme ships store templates and store patterns but does not require
 * WooCommerce, so these are hidden on sites where the plugin is not active.
 */
function elayne_woocommerce_hooks() {
	if ( class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_filter( 'get_block_templates', __NAMESPACE__ . '\elayne_filter_woocommerce_templates', 10, 3 );
	add_action( 'init', __NAMESPACE__ . '\elayne_unregister_woocommerce_patterns', 999 );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\elayne_woocommerce_hooks' );

/**
 * Hide the store templates when WooCommerce is not active.
 *
 * Without this, templates such as `single-product` and `archive-product` are
 * listed in the Site Editor on a site that cannot render them.
 *
 * @param \WP_Block_Template[] $query_result  Templates found for the query.
 * @param array                $query         Query arguments.
 * @param string               $template_type 'wp_template' or 'wp_template_part'.
 * @return \WP_Block_Template[] Filtered templates.
 */
function elayne_filter_woocommerce_templates( $query_result, $query, $template_type ) {
	if ( 'wp_template' !== $template_type ) {
		return $query_result;
	}

	$store_templates = elayne_woocommerce_template_slugs();

	return array_values(
		array_filter(
			$query_result,
			static function ( $template ) use ( $store_templates ) {
				return ! in_array( $template->slug, $store_templates, true );
			}
		)
	);
}

/**
 * Unregister the theme's store patterns when WooCommerce is not active.
 *
 * Every pattern in `patterns/woocommerce/` is registered under the
 * `elayne/woocommerce` category and builds on `woocommerce/*` blocks, so
 * without the plugin they insert unrecognised-block placeholders. The category
 * itself is removed too, so the inserter does not show an empty group.
 */
function elayne_unregister_woocommerce_patterns() {
	$registry = \WP_Block_Patterns_Registry::get_instance();

	foreach ( $registry->get_all_registered() as $pattern ) {
		if ( empty( $pattern['name'] ) || empty( $pattern['categories'] ) ) {
			continue;
		}

		if ( in_array( 'elayne/woocommerce', (array) $pattern['categories'], true ) ) {
			unregister_block_pattern( $pattern['name'] );
		}
	}

	unregister_block_pattern_category( 'elayne/woocommerce' );
}

/**
 * Enqueue single product page script.
 */
function elayne_enqueue_product_page_scripts() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	wp_enqueue_script(
		'elayne-woocommerce-product-page',
		get_template_directory_uri() . '/assets/js/woocommerce-product-page.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\elayne_enqueue_product_page_scripts' );

/**
 * Enqueue category filter drawer script on WooCommerce taxonomy archives.
 */
function elayne_enqueue_category_filter_drawer() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	// Load on shop page, product category archives, product tag archives, and any product taxonomy.
	if ( ( function_exists( 'is_shop' ) && is_shop() ) ||
		( function_exists( 'is_product_category' ) && is_product_category() ) ||
		( function_exists( 'is_product_tag' ) && is_product_tag() ) ||
		is_tax( 'product_cat' ) ||
		is_tax( 'product_tag' ) ) {
		wp_enqueue_script(
			'elayne-category-filter-drawer',
			get_template_directory_uri() . '/assets/js/category-filter-drawer.js',
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\elayne_enqueue_category_filter_drawer' );

// Change sale badge label to "Best Seller" on the store.
add_filter(
	'woocommerce_sale_flash',
	function () {
		return '<span class="onsale">' . esc_html__( 'Best Seller', 'elayne' ) . '</span>';
	}
);

/**
 * Generate WooCommerce Product structured data on block-based single product pages.
 *
 * WC_Structured_Data::generate_product_data() is normally triggered by the
 * woocommerce_single_product_summary hook in the classic single-product
 * template. Block themes render the product via WooCommerce blocks and never
 * fire that hook, so Product JSON-LD is silently skipped even though
 * output_structured_data() still runs on wp_footer.
 */
function elayne_add_product_structured_data() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	if ( ! function_exists( 'wc_get_product' ) ) {
		return;
	}

	$product = wc_get_product( get_the_ID() );

	if ( $product instanceof \WC_Product && function_exists( 'WC' ) && isset( WC()->structured_data ) ) {
		WC()->structured_data->generate_product_data( $product );
	}
}
add_action( 'wp_footer', __NAMESPACE__ . '\elayne_add_product_structured_data', 5 );

// Note: WP 6.9 emits a console warning "woocommerce-blocktheme-css was added to the
// iframe incorrectly" when WooCommerce enqueues this stylesheet outside of block hooks.
// WooCommerce fixed this in core via PR #62048 (merged 2025-11-21, shipped in 10.4.0).
// If the warning reappears it is likely a different code path or a plugin conflict —
// WC 10.4.0+ already uses enqueue_block_assets, so no theme workaround is needed.

/**
 * Register pattern categories.
 *
 * Uses register_block_pattern_category() — not the block_categories_all filter.
 * block_categories_all registers categories in the block inserter (for custom
 * registered block types). Elayne is a pattern-only theme with no custom blocks,
 * so those categories would never appear in the inserter. Pattern categories live
 * in the patterns browser and are the correct API here.
 */
function elayne_pattern_categories() {
	$block_pattern_categories = array(
		'elayne/hero'           => array( 'label' => __( 'Hero', 'elayne' ) ),
		'elayne/banner'         => array( 'label' => __( 'Banners', 'elayne' ) ),
		'elayne/features'       => array( 'label' => __( 'Features', 'elayne' ) ),
		'elayne/call-to-action' => array( 'label' => __( 'Call To Action', 'elayne' ) ),
		'elayne/testimonial'    => array( 'label' => __( 'Testimonials', 'elayne' ) ),
		'elayne/team'           => array( 'label' => __( 'Team', 'elayne' ) ),
		'elayne/statistics'     => array( 'label' => __( 'Statistics', 'elayne' ) ),
		'elayne/contact'        => array( 'label' => __( 'Contact', 'elayne' ) ),
		'elayne/card'           => array( 'label' => __( 'Cards', 'elayne' ) ),
		'elayne/card-simple'    => array( 'label' => __( 'Cards: Simple', 'elayne' ) ),
		'elayne/card-extended'  => array( 'label' => __( 'Cards: Extended', 'elayne' ) ),
		'elayne/card-profiles'  => array( 'label' => __( 'Cards: Profiles', 'elayne' ) ),
		'elayne/events'         => array( 'label' => __( 'Events', 'elayne' ) ),
		'elayne/portfolio'      => array( 'label' => __( 'Portfolio', 'elayne' ) ),
		'elayne/pages'          => array( 'label' => __( 'Pages', 'elayne' ) ),
		'elayne/page-layouts'   => array( 'label' => __( 'Page Layouts', 'elayne' ) ),
		'elayne/posts'          => array( 'label' => __( 'Posts', 'elayne' ) ),
		'elayne/spa'            => array( 'label' => __( 'Spa & Wellness', 'elayne' ) ),
		'elayne/legal'          => array( 'label' => __( 'Legal Services', 'elayne' ) ), // Used by the Elayne Legal child theme, which does not register it.
		'elayne/plumbing'       => array( 'label' => __( 'Home Improvement', 'elayne' ) ), // slug kept as 'plumbing' intentionally — renaming would require a DB migration.
		'elayne/fintech'        => array( 'label' => __( 'Fintech & Technology', 'elayne' ) ),
		'elayne/salon'          => array( 'label' => __( 'Beauty & Salon', 'elayne' ) ),
		'elayne/retail'         => array( 'label' => __( 'Retail & E-commerce', 'elayne' ) ),
		'elayne/food-beverage'  => array( 'label' => __( 'Food & Beverage', 'elayne' ) ),
		'elayne/woocommerce'    => array( 'label' => __( 'Store', 'elayne' ) ),
		'elayne/product'        => array( 'label' => __( 'Products', 'elayne' ) ),
		'elayne/grid'           => array( 'label' => __( 'Grids', 'elayne' ) ),
		'elayne/responsive'     => array( 'label' => __( 'Responsive', 'elayne' ) ),
	);

	foreach ( $block_pattern_categories as $slug => $args ) {
		register_block_pattern_category( $slug, $args );
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_pattern_categories', 9 );

/**
 * Add custom image sizes for professional layouts.
 */
function elayne_custom_image_sizes() {
	// Portrait image sizes for grid/archive layouts.
	add_image_size( 'elayne-portrait-xs', 350, 525, true );     // 2:3 aspect ratio (extra small).
	add_image_size( 'elayne-portrait-small', 380, 570, true );  // 2:3 aspect ratio.
	add_image_size( 'elayne-portrait-medium', 380, 507, true ); // 3:4 aspect ratio.
	add_image_size( 'elayne-portrait-large', 380, 475, true );  // 4:5 aspect ratio.

	// Landscape image sizes for grid/archive layouts.
	add_image_size( 'elayne-landscape-small', 400, 225, true ); // 16:9 aspect ratio.

	// Landscape hero image for single post/page templates.
	add_image_size( 'elayne-single-hero', 700, 400, true );     // 16:9-ish.
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\elayne_custom_image_sizes' );

/**
 * Load custom block styles only when the block is used.
 */
function elayne_enqueue_custom_block_styles() {
	// Scan our styles folder to locate block styles.
	$files = glob( get_template_directory() . '/assets/styles/*.css' );

	if ( ! $files ) {
		return;
	}

	foreach ( $files as $file ) {
		// Get the filename and core block name.
		$filename   = basename( $file, '.css' );
		$block_name = str_replace( 'core-', 'core/', $filename );

		wp_enqueue_block_style(
			$block_name,
			array(
				'handle' => "elayne-block-{$filename}",
				'src'    => get_theme_file_uri( "assets/styles/{$filename}.css" ),
				'path'   => get_theme_file_path( "assets/styles/{$filename}.css" ),
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_enqueue_custom_block_styles' );

/**
 * Register CSS effect block styles.
 */
function elayne_register_effect_block_styles() {
	$block_styles = array(
		'core/button'    => array(
			'arrow-slide'    => __( 'Arrow Slide', 'elayne' ),
			'gradient-shift' => __( 'Gradient Shift', 'elayne' ),
			'shimmer'        => __( 'Shimmer', 'elayne' ),
			'glow'           => __( 'Glow', 'elayne' ),
			'border-draw'    => __( 'Border Draw', 'elayne' ),
			'slide-up'       => __( 'Slide Up', 'elayne' ),
		),
		'core/group'     => array(
			'elevate-hover'   => __( 'Elevate on Hover', 'elayne' ),
			'glow-border'     => __( 'Glow Border', 'elayne' ),
			'image-zoom'      => __( 'Image Zoom', 'elayne' ),
			'tilt-card'       => __( 'Tilt Card', 'elayne' ),
			'scale-hover'     => __( 'Scale Hover', 'elayne' ),
			'border-pulse'    => __( 'Border Pulse', 'elayne' ),
			'slide-border'    => __( 'Slide Border', 'elayne' ),
			'reveal'          => __( 'Reveal on Scroll', 'elayne' ),
			'reveal-sequence' => __( 'Reveal Children in Sequence', 'elayne' ),
		),
		'core/image'     => array(
			'zoom-hover'       => __( 'Zoom Hover', 'elayne' ),
			'grayscale-hover'  => __( 'Grayscale Hover', 'elayne' ),
			'rotate-icon'      => __( 'Rotate Icon', 'elayne' ),
			'blur-hover'       => __( 'Blur Hover', 'elayne' ),
			'brightness-hover' => __( 'Brightness Hover', 'elayne' ),
			'sepia-hover'      => __( 'Sepia Hover', 'elayne' ),
			'lift-shadow'      => __( 'Lift Shadow', 'elayne' ),
			'border-reveal'    => __( 'Border Reveal', 'elayne' ),
			'tilt-3d'          => __( 'Tilt 3D', 'elayne' ),
		),
		'core/paragraph' => array(
			'eyebrow'                   => __( 'Eyebrow', 'elayne' ),
			'animated-underline'        => __( 'Animated Underline', 'elayne' ),
			'animated-underline-center' => __( 'Animated Underline Center', 'elayne' ),
			'highlight-fade'            => __( 'Highlight Fade', 'elayne' ),
			'link-hover-shift'          => __( 'Link Hover Shift', 'elayne' ),
			'fade-in'                   => __( 'Fade In', 'elayne' ),
		),
		'core/heading'   => array(
			'gradient-text'          => __( 'Gradient Text', 'elayne' ),
			'gradient-text-animated' => __( 'Gradient Text Animated', 'elayne' ),
			'underline-slide'        => __( 'Underline Slide', 'elayne' ),
			'logo-link'              => __( 'Logo Link', 'elayne' ),
		),
		'core/list'      => array(
			'animated-markers' => __( 'Animated Markers', 'elayne' ),
		),
	);

	foreach ( $block_styles as $block => $styles ) {
		foreach ( $styles as $style_name => $style_label ) {
			register_block_style(
				$block,
				array(
					'name'  => $style_name,
					'label' => $style_label,
				)
			);
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_register_effect_block_styles' );

/**
 * Get the slug of the active style variation, if any.
 *
 * Style variations identify themselves through settings.custom.styleVariation
 * (see styles/plumbing.json and its siblings). Vertical-specific block styles
 * use this to register only on sites where their variation is active, so the
 * editor style picker stays short on other sites. Their CSS still enqueues
 * whenever the block style is used in content.
 *
 * @return string Variation slug, or an empty string when none is set.
 */
function elayne_active_style_variation() {
	$custom = wp_get_global_settings( array( 'custom' ) );
	return empty( $custom['styleVariation'] ) ? '' : $custom['styleVariation'];
}

/**
 * Register plumbing block style variations and enqueue their CSS on demand.
 *
 * CSS files live in assets/styles/block-styles/ and load only on pages where
 * the corresponding block style is used — not globally. The styles themselves
 * only register in the editor when the plumbing variation is active.
 */
function elayne_register_plumbing_block_styles() {
	$styles = array(
		'core/group'     => array(
			'plumbing-service-card'  => __( 'Plumbing Service Card', 'elayne' ),
			'plumbing-featured-card' => __( 'Plumbing Featured Card', 'elayne' ),
			'plumbing-badge'         => __( 'Plumbing Badge', 'elayne' ),
			'plumbing-years-badge'   => __( 'Plumbing Years Badge', 'elayne' ),
			'plumbing-stat-block'    => __( 'Plumbing Stat Block', 'elayne' ),
			'plumbing-check-icon'    => __( 'Plumbing Check Icon', 'elayne' ),
			'plumbing-why-item'      => __( 'Plumbing Why Item', 'elayne' ),
			'plumbing-avatar'        => __( 'Plumbing Avatar', 'elayne' ),
			'plumbing-contact-icon'  => __( 'Plumbing Contact Icon', 'elayne' ),
			'plumbing-cta-call-pill' => __( 'Plumbing CTA Call Pill', 'elayne' ),
			'plumbing-cta-actions'   => __( 'Plumbing CTA Actions', 'elayne' ),
		),
		'core/paragraph' => array(
			'plumbing-section-label' => __( 'Plumbing Section Label', 'elayne' ),
		),
		'core/button'    => array(
			'plumbing-call-btn' => __( 'Plumbing Call Button', 'elayne' ),
		),
	);

	$register_styles = in_array( elayne_active_style_variation(), array( 'plumbing' ), true );

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			if ( $register_styles ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}

			$css_file = "assets/styles/block-styles/{$name}.css";
			if ( file_exists( get_theme_file_path( $css_file ) ) ) {
				wp_enqueue_block_style(
					$block,
					array(
						'handle' => "elayne-{$name}",
						'src'    => get_theme_file_uri( $css_file ),
						'path'   => get_theme_file_path( $css_file ),
					)
				);
			}
		}
	}

	// CSS for plumbing header components (topbar phone pill, nav CTA pill).
	// Uses wp_enqueue_block_style() rather than plumbing-variation.css because
	// it injects into the editor iframe after the editor's own stylesheet, so
	// unscoped selectors win without needing .editor-styles-wrapper hacks.
	// Note: loads on every page (core/group is ubiquitous) regardless of the
	// active style variation — selectors are harmlessly inert on non-plumbing sites.
	$header_components = array( 'plumbing-topbar-phone', 'plumbing-header-cta' );
	foreach ( $header_components as $name ) {
		$css_file = "assets/styles/block-styles/{$name}.css";
		if ( file_exists( get_theme_file_path( $css_file ) ) ) {
			wp_enqueue_block_style(
				'core/group',
				array(
					'handle' => "elayne-{$name}",
					'src'    => get_theme_file_uri( $css_file ),
					'path'   => get_theme_file_path( $css_file ),
				)
			);
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_register_plumbing_block_styles' );

/**
 * Register nail salon block style variations and enqueue their CSS on demand.
 *
 * CSS files live in assets/styles/block-styles/ and load only on pages where
 * the corresponding block style is used — not globally. The styles themselves
 * only register in the editor when the nail-salon variation is active.
 */
function elayne_register_nail_salon_block_styles() {
	$styles = array(
		'core/group'     => array(
			'nail-salon-service-card'  => __( 'Nail Salon Service Card', 'elayne' ),
			'nail-salon-featured-card' => __( 'Nail Salon Featured Card', 'elayne' ),
			'nail-salon-badge'         => __( 'Nail Salon Badge', 'elayne' ),
			'nail-salon-years-badge'   => __( 'Nail Salon Years Badge', 'elayne' ),
			'nail-salon-stat-block'    => __( 'Nail Salon Stat Block', 'elayne' ),
			'nail-salon-check-icon'    => __( 'Nail Salon Check Icon', 'elayne' ),
			'nail-salon-why-item'      => __( 'Nail Salon Why Item', 'elayne' ),
			'nail-salon-avatar'        => __( 'Nail Salon Avatar', 'elayne' ),
			'nail-salon-contact-icon'  => __( 'Nail Salon Contact Icon', 'elayne' ),
		),
		'core/paragraph' => array(
			'nail-salon-section-label' => __( 'Nail Salon Section Label', 'elayne' ),
		),
	);

	$register_styles = in_array( elayne_active_style_variation(), array( 'nail-salon' ), true );

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			if ( $register_styles ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}

			$css_file = "assets/styles/block-styles/{$name}.css";
			if ( file_exists( get_theme_file_path( $css_file ) ) ) {
				wp_enqueue_block_style(
					$block,
					array(
						'handle' => "elayne-{$name}",
						'src'    => get_theme_file_uri( $css_file ),
						'path'   => get_theme_file_path( $css_file ),
					)
				);
			}
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_register_nail_salon_block_styles' );

/**
 * Register Food & Beverage block style variations and enqueue their CSS on demand.
 *
 * Five styles on core/group — one per bistro-design pattern section. Each CSS
 * file loads only on pages where the corresponding section is used. The styles
 * themselves only register in the editor when a food-and-beverage variation
 * (bistro or food-beverage) is active.
 */
function elayne_register_fandb_block_styles() {
	$styles = array(
		'core/group' => array(
			'fandb-header'  => __( 'F&B Header', 'elayne' ),
			'fandb-hero'    => __( 'F&B Hero', 'elayne' ),
			'fandb-marquee' => __( 'F&B Marquee', 'elayne' ),
			'fandb-story'   => __( 'F&B Story', 'elayne' ),
			'fandb-menu'    => __( 'F&B Menu', 'elayne' ),
			'fandb-reserve' => __( 'F&B Reserve', 'elayne' ),
		),
	);

	$register_styles = in_array( elayne_active_style_variation(), array( 'food-beverage', 'bistro' ), true );

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			if ( $register_styles ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}

			$css_file = "assets/styles/block-styles/{$name}.css";
			if ( file_exists( get_theme_file_path( $css_file ) ) ) {
				wp_enqueue_block_style(
					$block,
					array(
						'handle' => "elayne-{$name}",
						'src'    => get_theme_file_uri( $css_file ),
						'path'   => get_theme_file_path( $css_file ),
					)
				);
			}
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_register_fandb_block_styles' );

/**
 * Enqueue the nail salon style variation stylesheet.
 *
 * Uses enqueue_block_assets so the file loads in both the frontend and the
 * FSE editor iframe. Only enqueued when the nail-salon variation is active.
 * Styles are scoped under `.style-variation-nail-salon` so there is zero
 * impact on other style variations or pages.
 */
function elayne_enqueue_nail_salon_variation_styles(): void {
	$custom = wp_get_global_settings( array( 'custom' ) );
	if ( empty( $custom['styleVariation'] ) || 'nail-salon' !== $custom['styleVariation'] ) {
		return;
	}
	wp_enqueue_style(
		'elayne-nail-salon-variation',
		get_template_directory_uri() . '/assets/styles/nail-salon-variation.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\elayne_enqueue_nail_salon_variation_styles' );

/**
 * Add a body class matching the active style variation slug.
 *
 * Reads `settings.custom.styleVariation` from the merged theme.json data
 * (base theme.json + active variation JSON), so when plumbing.json is active
 * the body gets class `style-variation-plumbing`.
 *
 * @param array $classes Existing body classes.
 * @return array Modified body classes.
 */
function elayne_style_variation_body_class( array $classes ): array {
	$custom = wp_get_global_settings( array( 'custom' ) );
	if ( ! empty( $custom['styleVariation'] ) ) {
		$classes[] = 'style-variation-' . sanitize_html_class( $custom['styleVariation'] );
	}
	return $classes;
}
add_filter( 'body_class', __NAMESPACE__ . '\elayne_style_variation_body_class' );

/**
 * Enqueue the plumbing style variation stylesheet.
 *
 * Uses enqueue_block_assets so the file loads in both the frontend and the
 * FSE editor iframe. Only enqueued when the plumbing variation is active.
 * Styles are scoped under `.style-variation-plumbing` (frontend/iframe) and
 * `.editor-styles-wrapper` (editor-only grid fixes), so there is zero impact
 * on other style variations or pages.
 */
function elayne_enqueue_plumbing_variation_styles(): void {
	$custom = wp_get_global_settings( array( 'custom' ) );
	if ( empty( $custom['styleVariation'] ) || 'plumbing' !== $custom['styleVariation'] ) {
		return;
	}
	wp_enqueue_style(
		'elayne-plumbing-variation',
		get_template_directory_uri() . '/assets/styles/plumbing-variation.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\elayne_enqueue_plumbing_variation_styles' );

/**
 * Enqueue the store style variation stylesheet.
 *
 * Uses enqueue_block_assets so the file loads in both the frontend and the
 * FSE editor iframe. Only enqueued when the store variation is active.
 * Styles are scoped under `.style-variation-store` so there is zero impact
 * on other style variations or pages — including other verticals sharing
 * the same header-standard pattern.
 */
function elayne_enqueue_store_variation_styles(): void {
	$custom = wp_get_global_settings( array( 'custom' ) );
	if ( empty( $custom['styleVariation'] ) || 'store' !== $custom['styleVariation'] ) {
		return;
	}
	wp_enqueue_style(
		'elayne-store-variation',
		get_template_directory_uri() . '/assets/styles/store-variation.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\elayne_enqueue_store_variation_styles' );

/**
 * Render ticker content for elayne-ticker group block.
 *
 * Uses render_block filter to inject PHP-generated marquee content
 * into the group block with elayne-ticker className.
 *
 * @param string $block_content The block content.
 * @param array  $block         The block attributes.
 * @return string Modified block content with ticker HTML.
 */
function elayne_render_ticker_block( $block_content, $block ) {
	// Only process core/group blocks with elayne-ticker className.
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'elayne-ticker' ) ) {
		return $block_content;
	}

	// Build ticker items — live WC product categories with hardcoded fallback.
	$terms = taxonomy_exists( 'product_cat' ) ? get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'number'     => 12,
			'orderby'    => 'count',
			'order'      => 'DESC',
		)
	) : array();

	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$ticker_items = array_map(
			function ( $term ) {
				return esc_html( $term->name );
			},
			$terms
		);
	} else {
		$ticker_items = array(
			esc_html__( 'Premium Leather Goods', 'elayne' ),
			esc_html__( 'Legal Stationery', 'elayne' ),
			esc_html__( 'Executive Accessories', 'elayne' ),
			esc_html__( 'Bespoke Briefcases', 'elayne' ),
			esc_html__( 'Fine Writing Instruments', 'elayne' ),
			esc_html__( 'Corporate Gifting', 'elayne' ),
		);
	}

	$ticker_html = '<strong>' . implode( '</strong><span aria-hidden="true">✦</span><strong>', $ticker_items ) . '</strong>';

	// Wrap in ticker track with duplicated content for seamless scrolling.
	$ticker_track = sprintf(
		'<div class="elayne-ticker__track" role="marquee" aria-label="%s"><span class="elayne-ticker__item">%s &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span><span class="elayne-ticker__item" aria-hidden="true">%s &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>',
		esc_attr__( 'Product categories', 'elayne' ),
		$ticker_html,
		$ticker_html
	);

	// Insert ticker track before the closing div tag.
	$block_content = str_replace( '</div>', $ticker_track . '</div>', $block_content );

	return $block_content;
}
add_filter( 'render_block', __NAMESPACE__ . '\elayne_render_ticker_block', 10, 2 );

/**
 * Register WooCommerce block style variations and enqueue their CSS on demand.
 *
 * CSS files live in assets/styles/block-styles/ and load only on pages where
 * the corresponding block style is used — not globally. The styles themselves
 * only register in the editor when the store variation is active.
 */
function elayne_register_woocommerce_block_styles() {
	$styles = array(
		'core/group'                  => array(
			'elayne-ticker'              => __( 'Store Ticker', 'elayne' ),
			'elayne-avatar-circle'       => __( 'Avatar Circle', 'elayne' ),
			'elayne-woo-categories-grid' => __( 'Categories Grid', 'elayne' ),
			'elayne-category-hero'       => __( 'Category Hero', 'elayne' ),
			'elayne-category-toolbar'    => __( 'Category Toolbar', 'elayne' ),
			'elayne-category-products'   => __( 'Category Products', 'elayne' ),
			'elayne-category-meta-bar'   => __( 'Category Meta Bar', 'elayne' ),
		),
		'core/paragraph'              => array(
			'elayne-woo-our-story-watermark' => __( 'Our Story Watermark', 'elayne' ),
		),
		'core/search'                 => array(
			'elayne-woo-newsletter-search' => __( 'Newsletter Search', 'elayne' ),
		),
		'woocommerce/product-filters' => array(
			'elayne-shop-filters-sidebar' => __( 'Shop Filters Sidebar', 'elayne' ),
		),
	);

	$register_styles = in_array( elayne_active_style_variation(), array( 'store' ), true );

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			if ( $register_styles ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}

			$css_file = "assets/styles/block-styles/{$name}.css";
			if ( file_exists( get_theme_file_path( $css_file ) ) ) {
				wp_enqueue_block_style(
					$block,
					array(
						'handle' => "elayne-{$name}",
						'src'    => get_theme_file_uri( $css_file ),
						'path'   => get_theme_file_path( $css_file ),
					)
				);
			}
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_register_woocommerce_block_styles' );

/**
 * Render product attributes spec table inside elayne-product-attributes-table group blocks.
 *
 * Uses render_block filter instead of register_block_type() — themes must not register
 * custom block types (plugin territory per WP.org theme guidelines). The same dynamic
 * rendering is achieved by intercepting core/group blocks with this specific className.
 *
 * @param string    $block_content The block content.
 * @param array     $block         The block attributes.
 * @param \WP_Block $instance      The block instance.
 * @return string Modified block content with product attributes table.
 */
function elayne_render_product_attributes_table( string $block_content, array $block, \WP_Block $instance ): string {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'elayne-product-attributes-table' ) ) {
		return $block_content;
	}
	if ( ! function_exists( 'wc_get_product' ) ) {
		return $block_content;
	}
	$product_id = $instance->context['postId'] ?? get_the_ID();
	$product    = wc_get_product( $product_id );
	if ( ! $product ) {
		return $block_content;
	}
	$product_attributes = $product->get_attributes();
	$rows               = '';
	foreach ( $product_attributes as $attribute ) {
		if ( ! $attribute->get_visible() ) {
			continue;
		}
		$name = wc_attribute_label( $attribute->get_name() );
		if ( $attribute->is_taxonomy() ) {
			$terms  = wc_get_product_terms( $product_id, $attribute->get_name(), array( 'fields' => 'names' ) );
			$values = implode( ', ', $terms );
		} else {
			$values = implode( ', ', $attribute->get_options() );
		}
		if ( ! $values ) {
			continue;
		}
		$rows .= '<tr><td>' . esc_html( $name ) . '</td><td>' . esc_html( $values ) . '</td></tr>';
	}
	if ( ! $rows ) {
		return $block_content;
	}
	return '<figure class="wp-block-table elayne-spec-table" style="margin-top:0;margin-bottom:0"><table><tbody>' . $rows . '</tbody></table></figure>';
}
add_filter( 'render_block', __NAMESPACE__ . '\elayne_render_product_attributes_table', 10, 3 );

/**
 * Render shipping & returns content inside elayne-shipping-returns-content group blocks.
 *
 * @param string $block_content The block content.
 * @param array  $block         The block attributes.
 * @return string Modified block content with shipping and returns information.
 */
function elayne_render_shipping_returns_content( string $block_content, array $block ): string {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'elayne-shipping-returns-content' ) ) {
		return $block_content;
	}
	$fallback = '<p class="has-main-accent-color has-text-color" style="margin-top:0;margin-bottom:0;font-style:normal;font-weight:300;line-height:1.8">'
		. esc_html__( 'Orders dispatched within 3–5 business days. Complimentary shipping on orders over $250. Standard items may be returned within 30 days in original condition.', 'elayne' )
		. '</p>';
	$page     = get_page_by_path( 'shipping-returns' );
	if ( ! $page || 'publish' !== $page->post_status ) {
		return $fallback;
	}
	return apply_filters( 'the_content', $page->post_content );
}
add_filter( 'render_block', __NAMESPACE__ . '\elayne_render_shipping_returns_content', 10, 2 );

/**
 * Register editorial block styles for the main-site redesign hero.
 *
 * Only register in the editor when the bold variation (the main demo site)
 * is active.
 */
function elayne_register_editorial_block_styles() {
	$styles = array(
		'core/site-title' => array(
			'brand-logo' => __( 'Brand Logo', 'elayne' ),
		),
		'core/paragraph'  => array(
			'status-pill'       => __( 'Status Pill', 'elayne' ),
			'editorial-eyebrow' => __( 'Editorial Eyebrow', 'elayne' ),
			'editorial-pill'    => __( 'Editorial Pill', 'elayne' ),
		),
		'core/heading'    => array(
			'editorial-hero-heading'    => __( 'Editorial Hero Heading', 'elayne' ),
			'editorial-footer-wordmark' => __( 'Editorial Footer Wordmark', 'elayne' ),
		),
		'core/group'      => array(
			'editorial-services-stack' => __( 'Editorial Services Stack', 'elayne' ),
			'editorial-service-row'    => __( 'Editorial Service Row', 'elayne' ),
			'editorial-work-grid'      => __( 'Editorial Work Grid', 'elayne' ),
			'editorial-work-card'      => __( 'Editorial Work Card', 'elayne' ),
			'editorial-pull-quote'     => __( 'Editorial Pull Quote', 'elayne' ),
			'editorial-stats'          => __( 'Editorial Stats', 'elayne' ),
			'editorial-cta'            => __( 'Editorial CTA', 'elayne' ),
		),
	);

	$register_styles = in_array( elayne_active_style_variation(), array( 'bold' ), true );

	foreach ( $styles as $block_name => $block_styles ) {
		foreach ( $block_styles as $style_name => $label ) {
			if ( $register_styles ) {
				register_block_style(
					$block_name,
					array(
						'name'  => $style_name,
						'label' => $label,
					)
				);
			}
			$css_path = get_theme_file_path( "assets/styles/block-styles/{$style_name}.css" );
			if ( file_exists( $css_path ) ) {
				wp_enqueue_block_style(
					$block_name,
					array(
						'handle' => "elayne-{$style_name}",
						'src'    => get_theme_file_uri( "assets/styles/block-styles/{$style_name}.css" ),
						'path'   => $css_path,
					)
				);
			}
		}
	}

	// Editorial header sticky + frosted-glass CSS — not a user-visible block style,
	// just loaded conditionally via core/group whenever the group block is present.
	$editorial_header_css = get_theme_file_path( 'assets/styles/block-styles/editorial-header.css' );
	if ( file_exists( $editorial_header_css ) ) {
		wp_enqueue_block_style(
			'core/group',
			array(
				'handle' => 'elayne-editorial-header',
				'src'    => get_theme_file_uri( 'assets/styles/block-styles/editorial-header.css' ),
				'path'   => $editorial_header_css,
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_register_editorial_block_styles' );

/**
 * Register block styles for the homepage patterns (home-* and home-bold-*).
 *
 * CSS files live in assets/styles/block-styles/ and load only on pages where
 * the group block is present. The styles themselves only register in the
 * editor when the bold variation (the main demo site) is active.
 */
function elayne_register_home_block_styles() {
	$styles = array(
		'home-mosaic'       => __( 'Home Mosaic', 'elayne' ),
		'home-facts'        => __( 'Home Facts', 'elayne' ),
		'home-steps'        => __( 'Home Steps', 'elayne' ),
		'home-card'         => __( 'Home Card', 'elayne' ),
		'home-marquee'      => __( 'Home Marquee', 'elayne' ),
		'home-glow'         => __( 'Home Glow', 'elayne' ),
		'home-mega-feature' => __( 'Home Mega Feature', 'elayne' ),
		'home-bold-head'    => __( 'Home Bold Head', 'elayne' ),
		'home-bold-stage'   => __( 'Home Bold Stage', 'elayne' ),
		'home-bold-bento'   => __( 'Home Bold Bento', 'elayne' ),
		'home-bold-cell'    => __( 'Home Bold Cell', 'elayne' ),
		'home-bold-card'    => __( 'Home Bold Card', 'elayne' ),
		'home-bold-steps'   => __( 'Home Bold Steps', 'elayne' ),
		'home-bold-voices'  => __( 'Home Bold Voices', 'elayne' ),
	);

	$register_styles = in_array( elayne_active_style_variation(), array( 'bold' ), true );

	foreach ( $styles as $style_name => $label ) {
		if ( $register_styles ) {
			register_block_style(
				'core/group',
				array(
					'name'  => $style_name,
					'label' => $label,
				)
			);
		}
		$css_path = get_theme_file_path( "assets/styles/block-styles/{$style_name}.css" );
		if ( file_exists( $css_path ) ) {
			wp_enqueue_block_style(
				'core/group',
				array(
					'handle' => "elayne-{$style_name}",
					'src'    => get_theme_file_uri( "assets/styles/block-styles/{$style_name}.css" ),
					'path'   => $css_path,
				)
			);
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\elayne_register_home_block_styles' );

/**
 * Duplicate the content of a home marquee track on the front end, so the
 * CSS loop (translateX -50%) is seamless. The editor keeps a single row.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function elayne_render_home_marquee( $block_content, $block ) {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'home-marquee-track' ) ) {
		return $block_content;
	}

	$start = strpos( $block_content, '>' );
	$end   = strrpos( $block_content, '</div>' );
	if ( false === $start || false === $end ) {
		return $block_content;
	}

	$inner = substr( $block_content, $start + 1, $end - $start - 1 );

	return substr( $block_content, 0, $end ) . '<div class="home-marquee-clone" aria-hidden="true">' . $inner . '</div>' . substr( $block_content, $end );
}
add_filter( 'render_block', __NAMESPACE__ . '\elayne_render_home_marquee', 10, 2 );

/**
 * Add elayne-page-loaded class to <html> in <head> to enable hero animations.
 * Excluded from FSE editor via is_admin() check.
 *
 * @return void
 */
function elayne_page_loaded_head_script() {
	if ( is_admin() ) {
		return;
	}
	echo '<script>document.documentElement.classList.add("elayne-page-loaded");</script>';
}
add_action( 'wp_head', __NAMESPACE__ . '\elayne_page_loaded_head_script', 1 );

/**
 * Include block extensions.
 */
require_once get_template_directory() . '/inc/block-extensions.php';
require_once get_template_directory() . '/inc/search-overlay.php';
require_once get_template_directory() . '/inc/author-bindings.php';
