<?php
/**
 * Colour contract check for Elayne patterns and style variations.
 *
 * Patterns must work under every style variation, so they may only use the palette
 * slugs every variation defines (the contract), no gradient slugs (no variation
 * shares one) and no hard-coded colours. Variation-specific looks belong in the
 * variation's own CSS, scoped to `.style-variation-<name>`.
 *
 * Fails (exit 1) when:
 * - theme.json or a style variation lacks a contract slug;
 * - a pattern uses a colour slug outside the contract or any gradient slug;
 * - a pattern hard-codes a colour (hex, rgb(), hsl()) in block attributes or inline styles.
 *   Exception: iconColorValue / iconBackgroundColorValue, which core stores next to a
 *   contract slug (iconColor / iconBackgroundColor), and product colour swatches
 *   (className elayne-colour-swatch*), which show product colours, not theme colours.
 *
 * Also prints a contrast report per variation (informational, never fails):
 * the role pairs patterns rely on, with WCAG contrast ratios.
 *
 *     php bin/check-colors.php [theme-dir] [--report]
 *
 * theme-dir defaults to this theme; pass a child theme's directory to check that one.
 * A development script for the command line, never loaded by WordPress.
 *
 * @package Elayne
 */

// phpcs:disable WordPress.Security.EscapeOutput, WordPress.WP.GlobalVariablesOverride, WordPress.WP.AlternativeFunctions, Universal.Operators.DisallowShortTernary -- CLI script outside WordPress.

const CONTRACT = array( 'primary', 'primary-accent', 'primary-alt', 'primary-alt-accent', 'on-primary', 'accent', 'accent-light', 'main', 'main-accent', 'base', 'secondary', 'tertiary', 'border-light', 'border-dark' );

// What to use instead of secondary as text: it is a light tint in most variations
// but mid teal in Spa and dark navy in Plumbing.
const SECONDARY_HINT = 'muted text: main-accent; on a main band: base; on a primary band: on-primary';

// Core helper classes that look like palette classes but are not.
const CORE_CLASSES = array( 'text', 'background', 'link', 'border', 'icon', 'inline', 'custom', 'fixed' );

$args    = array_values( array_filter( array_slice( $argv, 1 ), fn( $a ) => '--' !== substr( $a, 0, 2 ) ) );
$root    = rtrim( $args[0] ?? dirname( __DIR__ ), '/' );
$errors  = array();
$report  = in_array( '--report', $argv, true );
$palette = array();

// --- Variations define the contract ---

$files = array_merge( is_file( "$root/theme.json" ) ? array( "$root/theme.json" ) : array(), glob( "$root/styles/*.json" ), glob( "$root/styles/*/*.json" ) );

foreach ( $files as $file ) {
	$json  = json_decode( (string) file_get_contents( $file ), true );
	$color = $json['settings']['color'] ?? array();
	$name  = basename( $file );

	if ( ! isset( $color['palette'] ) ) {
		continue; // Typography-only or block-style variation.
	}

	$slugs = array();
	foreach ( (array) $color['palette'] as $entry ) {
		$slugs[ $entry['slug'] ] = $entry['color'];
	}
	$palette[ $name ] = array(
		'colors' => $slugs,
		'styles' => $json['styles'] ?? array(),
	);

	foreach ( array_diff( CONTRACT, array_keys( $slugs ) ) as $missing ) {
		$errors[] = "$name: palette lacks contract slug \"$missing\"";
	}
}

// --- Patterns use only the contract ---

$patterns = array_merge( glob( "$root/patterns/*.php" ), glob( "$root/patterns/*/*.php" ), glob( "$root/parts/*.html" ), glob( "$root/templates/*.html" ) );

foreach ( $patterns as $file ) {
	$rel = substr( $file, strlen( $root ) + 1 );

	foreach ( file( $file ) as $n => $line ) {
		$at   = $rel . ':' . ( $n + 1 );
		$used = array();

		foreach ( array( 'textColor', 'backgroundColor', 'borderColor', 'overlayColor', 'iconColor', 'iconBackgroundColor' ) as $key ) {
			if ( preg_match_all( '/"' . $key . '":"([a-z0-9-]+)"/', $line, $m ) ) {
				$used = array_merge( $used, $m[1] );
			}
		}
		if ( preg_match_all( '/var:preset\|color\|([a-z0-9-]+)/', $line, $m ) ) {
			$used = array_merge( $used, $m[1] );
		}
		if ( preg_match_all( '/var\(--wp--preset--color--([a-z0-9-]+)\)/', $line, $m ) ) {
			$used = array_merge( $used, $m[1] );
		}
		if ( preg_match_all( '/\bhas-([a-z0-9-]+?)-(?:background-color|border-color|color)\b/', $line, $m ) ) {
			$used = array_merge( $used, array_diff( $m[1], CORE_CLASSES ) );
		}

		foreach ( array_unique( array_diff( $used, CONTRACT ) ) as $slug ) {
			$errors[] = "$at: colour slug \"$slug\" is not in the contract";
		}

		// A separator's colour class comes from its background colour, so it is not text.
		$text_line = preg_replace( '/<hr class="wp-block-separator[^"]*"/', '', $line );
		if ( preg_match( '/"textColor":"secondary"|\bhas-secondary-color\b|"text":"var:preset\|color\|secondary"/', $text_line ) ) {
			$errors[] = "$at: \"secondary\" is a background colour, not text (" . SECONDARY_HINT . ')';
		}

		if ( preg_match_all( '/"gradient":"([a-z0-9-]+)"|has-([a-z0-9-]+)-gradient-background|var:preset\|gradient\|([a-z0-9-]+)/', $line, $m ) ) {
			foreach ( array_unique( array_filter( array_merge( $m[1], $m[2], $m[3] ) ) ) as $slug ) {
				$errors[] = "$at: gradient \"$slug\" (no gradient is shared by every variation; put it in the variation's CSS)";
			}
		}

		// Product colour swatches show the product's colours, not the theme's.
		if ( str_contains( $line, 'elayne-colour-swatch' ) ) {
			continue;
		}

		// Hard-coded colours in block attribute values.
		if ( preg_match_all( '/"([A-Za-z]+)":"([^"]*)"/', $line, $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $attr ) {
				if ( in_array( $attr[1], array( 'iconColorValue', 'iconBackgroundColorValue' ), true ) ) {
					continue;
				}
				if ( preg_match( '/#[0-9a-fA-F]{3,8}\b|\b(?:rgba?|hsla?)\(/', $attr[2] ) ) {
					$errors[] = "$at: hard-coded colour in \"{$attr[1]}\": {$attr[2]}";
				}
			}
		}

		// Hard-coded colours in inline styles.
		if ( preg_match_all( '/style="([^"]*)"/', $line, $m ) ) {
			foreach ( $m[1] as $style ) {
				foreach ( explode( ';', $style ) as $decl ) {
					// WooCommerce's product-filters block writes its own overlay defaults.
					if ( str_starts_with( trim( $decl ), '--wc-product-filter' ) ) {
						continue;
					}
					if ( preg_match( '/#[0-9a-fA-F]{3,8}\b|\b(?:rgba?|hsla?)\(/', $decl ) ) {
						$errors[] = "$at: hard-coded colour in inline style: " . trim( $decl );
					}
				}
			}
		}
	}
}

// --- Stylesheets use only the contract ---

/**
 * CSS files to check: every stylesheet except variation-scoped ones and dependencies.
 *
 * `*-variation.css` files load only for their own variation and may use its palette
 * and literal colours freely.
 *
 * @param string $root Theme directory.
 * @return string[]
 */
function css_files( string $root ): array {
	$out = array();
	$it  = new RecursiveIteratorIterator(
		new RecursiveCallbackFilterIterator(
			new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ),
			static fn( $f ) => ! in_array( $f->getFilename(), array( 'vendor', 'node_modules', '.git' ), true )
		)
	);
	foreach ( $it as $f ) {
		if ( 'css' === $f->getExtension() && ! str_ends_with( $f->getFilename(), '-variation.css' ) ) {
			$out[] = $f->getPathname();
		}
	}
	sort( $out );
	return $out;
}

foreach ( css_files( $root ) as $file ) {
	$rel        = substr( $file, strlen( $root ) + 1 );
	$in_comment = false;
	$ignoring   = false;

	foreach ( file( $file ) as $n => $line ) {
		$at = $rel . ':' . ( $n + 1 );

		if ( str_contains( $line, 'colour-contract: ignore-start' ) ) {
			$ignoring = true;
		}
		if ( str_contains( $line, 'colour-contract: ignore-end' ) ) {
			$ignoring = false;
			continue;
		}
		if ( $ignoring || preg_match( '/colour-contract: ignore\b(?!-)/', $line ) ) {
			continue;
		}

		// Drop comments, which may span lines.
		$code = '';
		$rest = $line;
		while ( '' !== $rest ) {
			if ( $in_comment ) {
				$end = strpos( $rest, '*/' );
				if ( false === $end ) {
					break;
				}
				$rest       = substr( $rest, $end + 2 );
				$in_comment = false;
			} else {
				$start = strpos( $rest, '/*' );
				if ( false === $start ) {
					$code .= $rest;
					break;
				}
				$code      .= substr( $rest, 0, $start );
				$rest       = substr( $rest, $start + 2 );
				$in_comment = true;
			}
		}

		if ( preg_match_all( '/--wp--preset--color--([a-z0-9-]+)/', $code, $m ) ) {
			foreach ( array_unique( array_diff( $m[1], CONTRACT ) ) as $slug ) {
				$errors[] = "$at: colour slug \"$slug\" is not in the contract";
			}
		}

		if ( preg_match( '/(?<![\w-])color\s*:\s*var\(\s*--wp--preset--color--secondary\b/', $code ) ) {
			$errors[] = "$at: \"secondary\" is a background colour, not text (" . SECONDARY_HINT . ')';
		}

		if ( preg_match_all( '/#[0-9a-fA-F]{3,8}\b|\b(?:rgba?|hsla?)\([^)]*\)?/', $code, $m, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $m[0] as $hit ) {
				list( $literal, $offset ) = $hit;
				// A var() fallback only applies where the variable is missing.
				if ( preg_match( '/var\(\s*--[a-z0-9-]+\s*,\s*$/i', substr( $code, 0, $offset ) ) ) {
					continue;
				}
				// Translucent black or white: shadows and scrims, neutral under every palette.
				// Comma syntax rgba(0, 0, 0, .1) or space syntax rgb(0 0 0 / .1).
				if ( preg_match( '/^rgba?\(\s*(0[\s,]+0[\s,]+0|255[\s,]+255[\s,]+255)\s*[,\/]\s*0?\.\d+\s*\)$/', $literal ) ) {
					continue;
				}
				$errors[] = "$at: hard-coded colour in CSS: $literal";
			}
		}
	}
}

// --- Contrast report ---

/**
 * Relative luminance of a hex colour, or null when it is not a plain hex.
 *
 * @param string $hex Colour.
 * @return float|null
 */
function luminance( string $hex ): ?float {
	$hex = ltrim( trim( $hex ), '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( ! preg_match( '/^[0-9a-fA-F]{6}$/', $hex ) ) {
		return null;
	}
	$c = array_map(
		static function ( $v ) {
			$v /= 255;
			return $v <= 0.03928 ? $v / 12.92 : ( ( $v + 0.055 ) / 1.055 ) ** 2.4;
		},
		array_map( 'hexdec', str_split( $hex, 2 ) )
	);
	return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}

/**
 * Resolve a theme.json colour value (slug reference or hex) against a palette.
 *
 * @param string|null $value  Value from styles.
 * @param array       $colors Slug => hex.
 * @return string|null
 */
function resolve( ?string $value, array $colors ): ?string {
	if ( null === $value ) {
		return null;
	}
	if ( preg_match( '/var:preset\|color\|([a-z0-9-]+)|var\(--wp--preset--color--([a-z0-9-]+)\)/', $value, $m ) ) {
		return $colors[ $m[1] ?: $m[2] ] ?? null;
	}
	return $value;
}

if ( $report ) {
	$base_styles = $palette['theme.json']['styles'] ?? array();
	echo "Contrast report (WCAG ratio; 4.5 = AA body text, 3 = AA large text)\n\n";

	foreach ( $palette as $name => $p ) {
		$c      = $p['colors'];
		$styles = array_replace_recursive( $base_styles, $p['styles'] );
		$page   = resolve( $styles['color']['background'] ?? 'var:preset|color|base', $c );
		$text   = resolve( $styles['color']['text'] ?? 'var:preset|color|main', $c );
		$btn_bg = resolve( $styles['elements']['button']['color']['background'] ?? null, $c );
		$btn_tx = resolve( $styles['elements']['button']['color']['text'] ?? null, $c );

		$pairs = array(
			'page text on page'        => array( $text, $page ),
			'main-accent on page'      => array( $c['main-accent'] ?? null, $page ),
			'page text on secondary'   => array( $text, $c['secondary'] ?? null ),
			'page text on tertiary'    => array( $text, $c['tertiary'] ?? null ),
			'base on main (dark band)' => array( $c['base'] ?? null, $c['main'] ?? null ),
			'base on primary-alt'      => array( $c['base'] ?? null, $c['primary-alt'] ?? null ),
			'primary on page'          => array( $c['primary'] ?? null, $page ),
			'accent on page'           => array( $c['accent'] ?? null, $page ),
			'accent-light on main'     => array( $c['accent-light'] ?? null, $c['main'] ?? null ),
			'button text on button'    => array( $btn_tx, $btn_bg ),
		);

		echo "$name\n";
		foreach ( $pairs as $label => $pair ) {
			$a = $pair[0] ? luminance( $pair[0] ) : null;
			$b = $pair[1] ? luminance( $pair[1] ) : null;
			if ( null === $a || null === $b ) {
				printf( "  %-26s n/a\n", $label );
				continue;
			}
			$ratio = ( max( $a, $b ) + 0.05 ) / ( min( $a, $b ) + 0.05 );
			printf( "  %-26s %5.2f %s  (%s on %s)\n", $label, $ratio, $ratio < 3 ? 'LOW' : ( $ratio < 4.5 ? 'large only' : '' ), $pair[0], $pair[1] );
		}
		echo "\n";
	}
}

if ( $errors ) {
	fwrite( STDERR, implode( "\n", $errors ) . "\n\n" . count( $errors ) . " colour contract violation(s).\n" );
	exit( 1 );
}

echo "Colour contract: OK\n";
