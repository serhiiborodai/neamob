<?php
/**
 * SEO + FAQ schema for BI dashboard subpages.
 *
 * @package Neamob_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rank Math / document title + meta for BI dashboard templates.
 */
add_filter( 'rank_math/frontend/title', 'neamob_bi_dashboard_rank_math_title', 20 );
add_filter( 'rank_math/frontend/description', 'neamob_bi_dashboard_rank_math_description', 20 );
add_filter( 'document_title_parts', 'neamob_bi_dashboard_document_title_parts', 20 );
add_action( 'wp_head', 'neamob_bi_dashboard_meta_description_fallback', 1 );
add_action( 'wp_head', 'neamob_bi_dashboard_faq_schema', 30 );

/**
 * @return array<string, mixed>|null
 */
function neamob_bi_dashboard_current_content() {
	if ( ! is_page_template( 'page-bi-dashboard.php' ) ) {
		return null;
	}
	if ( ! function_exists( 'neamob_get_bi_dashboard_content' ) ) {
		return null;
	}
	return neamob_get_bi_dashboard_content();
}

/**
 * @param string $title Title.
 * @return string
 */
function neamob_bi_dashboard_rank_math_title( $title ) {
	$content = neamob_bi_dashboard_current_content();
	if ( $content && ! empty( $content['seo']['title'] ) ) {
		return $content['seo']['title'];
	}
	return $title;
}

/**
 * @param string $desc Description.
 * @return string
 */
function neamob_bi_dashboard_rank_math_description( $desc ) {
	$content = neamob_bi_dashboard_current_content();
	if ( $content && ! empty( $content['seo']['description'] ) ) {
		return $content['seo']['description'];
	}
	return $desc;
}

/**
 * @param array<string, string> $parts Title parts.
 * @return array<string, string>
 */
function neamob_bi_dashboard_document_title_parts( $parts ) {
	$content = neamob_bi_dashboard_current_content();
	if ( $content && ! empty( $content['seo']['title'] ) ) {
		$parts['title'] = $content['seo']['title'];
		unset( $parts['site'] );
	}
	return $parts;
}

/**
 * Fallback meta description when Rank Math is absent.
 */
function neamob_bi_dashboard_meta_description_fallback() {
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$content = neamob_bi_dashboard_current_content();
	if ( ! $content || empty( $content['seo']['description'] ) ) {
		return;
	}
	echo '<meta name="description" content="' . esc_attr( $content['seo']['description'] ) . '">' . "\n";
}

/**
 * FAQPage JSON-LD.
 */
function neamob_bi_dashboard_faq_schema() {
	$content = neamob_bi_dashboard_current_content();
	if ( ! $content || empty( $content['faq']['items'] ) || ! is_array( $content['faq']['items'] ) ) {
		return;
	}

	$entities = array();
	foreach ( $content['faq']['items'] as $item ) {
		if ( empty( $item['q'] ) || empty( $item['a'] ) ) {
			continue;
		}
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $item['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item['a'],
			),
		);
	}
	if ( ! $entities ) {
		return;
	}

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
