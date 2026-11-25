<?php
/**
 * Admin CMS for BI dashboard subpages (ACF Free + repeater metaboxes).
 *
 * Empty/unseeded fields fall back to inc/bi-dashboard-content.php.
 *
 * @package Neamob_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NEAMOB_BI_CMS_FLAG = '_bi_dashboard_cms';
const NEAMOB_BI_TEMPLATE = 'page-bi-dashboard.php';

/**
 * @return array<string, array<string, mixed>>
 */
function neamob_bi_cms_repeaters() {
	return array(
		'intro_chips'         => array(
			'title'  => 'Intro — chips',
			'path'   => array( 'intro', 'chips' ),
			'flat'   => 'value',
			'fields' => array(
				'value' => array( 'type' => 'text', 'label' => 'Chip' ),
			),
		),
		'overview_paragraphs' => array(
			'title'  => 'Overview — paragraphs',
			'path'   => array( 'overview', 'paragraphs' ),
			'flat'   => 'text',
			'fields' => array(
				'text' => array( 'type' => 'textarea', 'label' => 'Paragraph', 'rows' => 3 ),
			),
		),
		'overview_items'      => array(
			'title'  => 'Overview — cards',
			'path'   => array( 'overview', 'items' ),
			'fields' => array(
				'num'   => array( 'type' => 'text', 'label' => 'No.', 'width' => '12' ),
				'title' => array( 'type' => 'text', 'label' => 'Title', 'width' => '38' ),
				'text'  => array( 'type' => 'textarea', 'label' => 'Text', 'rows' => 3 ),
			),
		),
		'problem_items'       => array(
			'title'  => 'Problem — cards',
			'path'   => array( 'problem', 'items' ),
			'fields' => array(
				'num'   => array( 'type' => 'text', 'label' => 'No.', 'width' => '12' ),
				'title' => array( 'type' => 'text', 'label' => 'Title', 'width' => '38' ),
				'text'  => array( 'type' => 'textarea', 'label' => 'Text', 'rows' => 2 ),
			),
		),
		'how_steps'           => array(
			'title'  => 'How it works — steps',
			'path'   => array( 'how', 'steps' ),
			'fields' => array(
				'num'    => array( 'type' => 'text', 'label' => 'No.', 'width' => '10' ),
				'title'  => array( 'type' => 'text', 'label' => 'Title', 'width' => '30' ),
				'text'   => array( 'type' => 'textarea', 'label' => 'Text', 'rows' => 2 ),
				'image'  => array( 'type' => 'text', 'label' => 'Theme image filename', 'width' => '30' ),
				'image_id' => array( 'type' => 'image', 'label' => 'Or upload image' ),
			),
		),
		'attr_rules'          => array(
			'title'  => 'Attribution — rules',
			'path'   => array( 'attribution', 'rules' ),
			'fields' => array(
				'tag'   => array( 'type' => 'text', 'label' => 'Tag', 'width' => '20' ),
				'title' => array( 'type' => 'text', 'label' => 'Title', 'width' => '30' ),
				'text'  => array( 'type' => 'textarea', 'label' => 'Text', 'rows' => 2 ),
			),
		),
		'funnel_items'        => array(
			'title'  => 'Funnel — steps (lead page)',
			'path'   => array( 'funnel', 'items' ),
			'fields' => array(
				'num'   => array( 'type' => 'text', 'label' => 'Step', 'width' => '20' ),
				'title' => array( 'type' => 'text', 'label' => 'Title', 'width' => '30' ),
				'text'  => array( 'type' => 'text', 'label' => 'Text' ),
			),
		),
		'data_rules_items'    => array(
			'title'  => 'Data rules (apps page)',
			'path'   => array( 'data_rules', 'rules' ),
			'fields' => array(
				'tag'   => array( 'type' => 'text', 'label' => 'Tag', 'width' => '20' ),
				'title' => array( 'type' => 'text', 'label' => 'Title', 'width' => '30' ),
				'text'  => array( 'type' => 'textarea', 'label' => 'Text', 'rows' => 2 ),
			),
		),
		'tabs_items'          => array(
			'title'  => 'Tabs',
			'path'   => array( 'tabs', 'items' ),
			'fields' => array(
				'title' => array( 'type' => 'text', 'label' => 'Title', 'width' => '30' ),
				'icon'  => array( 'type' => 'text', 'label' => 'Icon file (tab-*.svg)', 'width' => '25' ),
				'text'  => array( 'type' => 'html', 'label' => 'Text (HTML ok)', 'rows' => 3 ),
			),
		),
		'proof_body'          => array(
			'title'  => 'Proof — paragraphs',
			'path'   => array( 'proof', 'body' ),
			'flat'   => 'text',
			'fields' => array(
				'text' => array( 'type' => 'textarea', 'label' => 'Paragraph', 'rows' => 3 ),
			),
		),
		'proof_chips'         => array(
			'title'  => 'Proof — chips',
			'path'   => array( 'proof', 'chips' ),
			'flat'   => 'value',
			'fields' => array(
				'value' => array( 'type' => 'text', 'label' => 'Chip' ),
			),
		),
		'faq_items'           => array(
			'title'  => 'FAQ',
			'path'   => array( 'faq', 'items' ),
			'fields' => array(
				'q' => array( 'type' => 'text', 'label' => 'Question' ),
				'a' => array( 'type' => 'textarea', 'label' => 'Answer', 'rows' => 3 ),
			),
		),
	);
}

/**
 * Scalar ACF map: content path => field name.
 *
 * @return array<string, string>
 */
function neamob_bi_cms_acf_map() {
	return array(
		'nav_title'                    => 'bi_nav_title',
		'breadcrumb'                   => 'bi_breadcrumb',
		'seo.title'                    => 'bi_seo_title',
		'seo.description'              => 'bi_seo_description',
		'seo.focus_keyword'            => 'bi_seo_focus_keyword',
		'hero.h1'                      => 'bi_hero_h1',
		'hero.h1_html'                 => 'bi_hero_h1_html',
		'hero.text'                    => 'bi_hero_text',
		'hero.primary_cta'             => 'bi_hero_primary_cta',
		'hero.secondary_cta'           => 'bi_hero_secondary_cta',
		'hero.secondary_href'          => 'bi_hero_secondary_href',
		'hero.hero_image'              => 'bi_hero_image',
		'hero.hero_image_alt'          => 'bi_hero_image_alt',
		'intro.text_html'              => 'bi_intro_text_html',
		'overview.eyebrow'             => 'bi_overview_eyebrow',
		'overview.h2'                  => 'bi_overview_h2',
		'problem.eyebrow'              => 'bi_problem_eyebrow',
		'problem.h2'                   => 'bi_problem_h2',
		'problem.lead'                 => 'bi_problem_lead',
		'how.eyebrow'                  => 'bi_how_eyebrow',
		'how.h2'                       => 'bi_how_h2',
		'how.id'                       => 'bi_how_id',
		'how.note_html'                => 'bi_how_note_html',
		'attribution.eyebrow'          => 'bi_attr_eyebrow',
		'attribution.h2'               => 'bi_attr_h2',
		'attribution.lead'             => 'bi_attr_lead',
		'attribution.flow.in.label'    => 'bi_attr_flow_in_label',
		'attribution.flow.in.tag'      => 'bi_attr_flow_in_tag',
		'attribution.flow.if.label'    => 'bi_attr_flow_if_label',
		'attribution.flow.if.tag'      => 'bi_attr_flow_if_tag',
		'attribution.flow.out.label'   => 'bi_attr_flow_out_label',
		'attribution.flow.out.tag'     => 'bi_attr_flow_out_tag',
		'attribution.diagram'          => 'bi_attr_diagram',
		'attribution.diagram_mobile'   => 'bi_attr_diagram_mobile',
		'funnel.eyebrow'               => 'bi_funnel_eyebrow',
		'funnel.h2'                    => 'bi_funnel_h2',
		'funnel.lead'                  => 'bi_funnel_lead',
		'funnel.diagram'               => 'bi_funnel_diagram',
		'data_rules.eyebrow'           => 'bi_rules_eyebrow',
		'data_rules.h2'                => 'bi_rules_h2',
		'data_rules.lead'              => 'bi_rules_lead',
		'data_rules.diagram'           => 'bi_rules_diagram',
		'data_rules.diagram_mobile'    => 'bi_rules_diagram_mobile',
		'tabs.eyebrow'                 => 'bi_tabs_eyebrow',
		'tabs.h2'                      => 'bi_tabs_h2',
		'tabs.intro'                   => 'bi_tabs_intro',
		'proof.eyebrow'                => 'bi_proof_eyebrow',
		'proof.h2'                     => 'bi_proof_h2',
		'proof.cta'                    => 'bi_proof_cta',
		'proof.case.eyebrow'           => 'bi_case_eyebrow',
		'proof.case.stat'              => 'bi_case_stat',
		'proof.case.stat_label'        => 'bi_case_stat_label',
		'proof.case.text'              => 'bi_case_text',
		'proof.case.link_label'        => 'bi_case_link_label',
		'proof.case.link_url'          => 'bi_case_link_url',
		'proof.case.image'             => 'bi_case_image',
		'faq.h2'                       => 'bi_faq_h2',
		'faq.intro'                    => 'bi_faq_intro',
		'faq.open_index'               => 'bi_faq_open_index',
		'closing.h2'                   => 'bi_closing_h2',
		'closing.text'                 => 'bi_closing_text',
		'closing.cta'                  => 'bi_closing_cta',
		'closing.note'                 => 'bi_closing_note',
	);
}

/**
 * @param string $type Field type.
 * @return array<string, mixed>
 */
function neamob_bi_cms_acf_type_extras( $type ) {
	if ( 'textarea' === $type ) {
		return array( 'type' => 'textarea', 'rows' => 4 );
	}
	if ( 'html' === $type ) {
		return array(
			'type'         => 'textarea',
			'rows'         => 4,
			'instructions' => 'HTML allowed: a, em, br, strong.',
		);
	}
	if ( 'image' === $type ) {
		return array(
			'type'          => 'image',
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'instructions'  => 'Optional. Empty = theme default image.',
		);
	}
	if ( 'number' === $type ) {
		return array( 'type' => 'number' );
	}
	return array( 'type' => 'text' );
}

/**
 * Register ACF field group (Free-safe: no repeater/group).
 */
function neamob_bi_cms_register_acf() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$fields = array(
		array(
			'key'   => 'field_bi_msg',
			'label' => 'How this works',
			'name'  => '',
			'type'  => 'message',
			'message' => 'All copy on this page is editable here. Repeatable blocks (cards, tabs, FAQ, chips) are in metaboxes below. Empty image fields keep the default theme asset.',
		),
	);

	$tabs = array(
		'Identity & SEO' => array(
			'bi_nav_title'          => array( 'Nav title', 'text' ),
			'bi_breadcrumb'         => array( 'Breadcrumb', 'text' ),
			'bi_seo_title'          => array( 'SEO title', 'text' ),
			'bi_seo_description'    => array( 'SEO description', 'textarea' ),
			'bi_seo_focus_keyword'  => array( 'Focus keyword', 'text' ),
		),
		'Hero'           => array(
			'bi_hero_h1'            => array( 'H1 (plain)', 'text' ),
			'bi_hero_h1_html'       => array( 'H1 HTML (em, br)', 'html' ),
			'bi_hero_text'          => array( 'Lead text', 'textarea' ),
			'bi_hero_primary_cta'   => array( 'Primary CTA', 'text' ),
			'bi_hero_secondary_cta' => array( 'Secondary CTA', 'text' ),
			'bi_hero_secondary_href'=> array( 'Secondary href', 'text' ),
			'bi_hero_image'         => array( 'Hero image override', 'image' ),
			'bi_hero_image_alt'     => array( 'Hero image alt', 'text' ),
		),
		'Intro'          => array(
			'bi_intro_text_html'    => array( 'Intro HTML', 'html' ),
		),
		'Overview'       => array(
			'bi_overview_eyebrow'   => array( 'Eyebrow', 'text' ),
			'bi_overview_h2'        => array( 'H2', 'text' ),
		),
		'Problem'        => array(
			'bi_problem_eyebrow'    => array( 'Eyebrow', 'text' ),
			'bi_problem_h2'         => array( 'H2', 'text' ),
			'bi_problem_lead'       => array( 'Lead', 'textarea' ),
		),
		'How it works'   => array(
			'bi_how_eyebrow'        => array( 'Eyebrow', 'text' ),
			'bi_how_h2'             => array( 'H2', 'text' ),
			'bi_how_id'             => array( 'Section id', 'text' ),
			'bi_how_note_html'      => array( 'Note HTML', 'html' ),
		),
		'Attribution'    => array(
			'bi_attr_eyebrow'       => array( 'Eyebrow', 'text' ),
			'bi_attr_h2'            => array( 'H2', 'text' ),
			'bi_attr_lead'          => array( 'Lead', 'textarea' ),
			'bi_attr_flow_in_label' => array( 'Flow IN label', 'text' ),
			'bi_attr_flow_in_tag'   => array( 'Flow IN tag', 'text' ),
			'bi_attr_flow_if_label' => array( 'Flow IF label', 'text' ),
			'bi_attr_flow_if_tag'   => array( 'Flow IF tag', 'text' ),
			'bi_attr_flow_out_label'=> array( 'Flow OUT label', 'text' ),
			'bi_attr_flow_out_tag'  => array( 'Flow OUT tag', 'text' ),
			'bi_attr_diagram'       => array( 'Diagram override', 'image' ),
			'bi_attr_diagram_mobile'=> array( 'Diagram mobile override', 'image' ),
		),
		'Funnel / Rules' => array(
			'bi_funnel_eyebrow'     => array( 'Funnel eyebrow', 'text' ),
			'bi_funnel_h2'          => array( 'Funnel H2', 'text' ),
			'bi_funnel_lead'        => array( 'Funnel lead', 'textarea' ),
			'bi_funnel_diagram'     => array( 'Funnel diagram', 'image' ),
			'bi_rules_eyebrow'      => array( 'Data rules eyebrow', 'text' ),
			'bi_rules_h2'           => array( 'Data rules H2', 'text' ),
			'bi_rules_lead'         => array( 'Data rules lead', 'textarea' ),
			'bi_rules_diagram'      => array( 'Data rules diagram', 'image' ),
			'bi_rules_diagram_mobile'=> array( 'Data rules diagram mobile', 'image' ),
		),
		'Tabs'           => array(
			'bi_tabs_eyebrow'       => array( 'Eyebrow', 'text' ),
			'bi_tabs_h2'            => array( 'H2', 'text' ),
			'bi_tabs_intro'         => array( 'Intro', 'textarea' ),
		),
		'Proof / Case'   => array(
			'bi_proof_eyebrow'      => array( 'Eyebrow', 'text' ),
			'bi_proof_h2'           => array( 'H2', 'text' ),
			'bi_proof_cta'          => array( 'CTA', 'text' ),
			'bi_case_eyebrow'       => array( 'Case eyebrow', 'text' ),
			'bi_case_stat'          => array( 'Case stat', 'text' ),
			'bi_case_stat_label'    => array( 'Case stat label', 'text' ),
			'bi_case_text'          => array( 'Case text', 'textarea' ),
			'bi_case_link_label'    => array( 'Case link label', 'text' ),
			'bi_case_link_url'      => array( 'Case link URL', 'text' ),
			'bi_case_image'         => array( 'Case image override', 'image' ),
		),
		'FAQ / Closing'  => array(
			'bi_faq_h2'             => array( 'FAQ H2', 'text' ),
			'bi_faq_intro'          => array( 'FAQ intro', 'textarea' ),
			'bi_faq_open_index'     => array( 'Open item index (0-based)', 'number' ),
			'bi_closing_h2'         => array( 'Closing H2', 'text' ),
			'bi_closing_text'       => array( 'Closing text', 'textarea' ),
			'bi_closing_cta'        => array( 'Closing CTA', 'text' ),
			'bi_closing_note'       => array( 'Closing note', 'text' ),
		),
	);

	foreach ( $tabs as $tab_label => $tab_fields ) {
		$fields[] = array(
			'key'   => 'field_bi_tab_' . sanitize_key( $tab_label ),
			'label' => $tab_label,
			'name'  => '',
			'type'  => 'tab',
		);
		foreach ( $tab_fields as $name => $def ) {
			$fields[] = array_merge(
				array(
					'key'   => 'field_' . $name,
					'label' => $def[0],
					'name'  => $name,
				),
				neamob_bi_cms_acf_type_extras( $def[1] )
			);
		}
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_bi_dashboard_cms',
			'title'                 => 'BI Dashboard Content',
			'fields'                => $fields,
			'location'              => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => NEAMOB_BI_TEMPLATE,
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'acf_after_title',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}
add_action( 'acf/init', 'neamob_bi_cms_register_acf' );

/**
 * @param int $post_id Post ID.
 * @return bool
 */
function neamob_bi_cms_is_dashboard_page( $post_id ) {
	return $post_id && get_post_type( $post_id ) === 'page' && get_page_template_slug( $post_id ) === NEAMOB_BI_TEMPLATE;
}

/**
 * Dot-path get.
 *
 * @param array<string, mixed> $arr Array.
 * @param string               $path Dot path.
 * @return mixed
 */
function neamob_bi_cms_path_get( array $arr, $path ) {
	$parts = explode( '.', $path );
	$cur   = $arr;
	foreach ( $parts as $part ) {
		if ( ! is_array( $cur ) || ! array_key_exists( $part, $cur ) ) {
			return null;
		}
		$cur = $cur[ $part ];
	}
	return $cur;
}

/**
 * Dot-path set.
 *
 * @param array<string, mixed> $arr Array.
 * @param string               $path Dot path.
 * @param mixed                $value Value.
 */
function neamob_bi_cms_path_set( array &$arr, $path, $value ) {
	$parts = explode( '.', $path );
	$ref   =& $arr;
	foreach ( $parts as $i => $part ) {
		if ( $i === count( $parts ) - 1 ) {
			$ref[ $part ] = $value;
			return;
		}
		if ( ! isset( $ref[ $part ] ) || ! is_array( $ref[ $part ] ) ) {
			$ref[ $part ] = array();
		}
		$ref =& $ref[ $part ];
	}
}

/**
 * @param mixed $value Image field.
 * @return bool
 */
function neamob_bi_cms_empty_image( $value ) {
	if ( $value === null || $value === false || $value === '' || $value === 0 || $value === '0' ) {
		return true;
	}
	if ( is_array( $value ) ) {
		return empty( $value['url'] ) && empty( $value['ID'] ) && empty( $value['id'] );
	}
	return false;
}

/**
 * Resolve theme filename or attachment to URL.
 *
 * @param mixed  $value Image id, array, URL, or filename.
 * @param string $base  Theme asset base URL.
 * @return string
 */
function neamob_bi_dashboard_asset_url( $value, $base = '' ) {
	if ( neamob_bi_cms_empty_image( $value ) ) {
		return '';
	}
	if ( is_array( $value ) ) {
		if ( ! empty( $value['url'] ) ) {
			return (string) $value['url'];
		}
		$id = (int) ( $value['ID'] ?? $value['id'] ?? 0 );
		if ( $id ) {
			$url = wp_get_attachment_url( $id );
			return $url ? $url : '';
		}
		if ( ! empty( $value['image_id'] ) ) {
			$url = wp_get_attachment_url( (int) $value['image_id'] );
			if ( $url ) {
				return $url;
			}
		}
		if ( ! empty( $value['image'] ) ) {
			return neamob_bi_dashboard_asset_url( $value['image'], $base );
		}
		return '';
	}
	if ( is_numeric( $value ) ) {
		$url = wp_get_attachment_url( (int) $value );
		if ( $url ) {
			return $url;
		}
	}
	$value = (string) $value;
	if ( preg_match( '#^(https?:)?//#i', $value ) || str_starts_with( $value, '/' ) ) {
		return $value;
	}
	return $base . $value;
}

/**
 * @param string $url URL or path.
 * @return string
 */
function neamob_bi_dashboard_href( $url ) {
	$url = (string) $url;
	if ( $url === '' ) {
		return '';
	}
	if ( preg_match( '#^(https?:)?//#i', $url ) || str_starts_with( $url, '#' ) ) {
		return $url;
	}
	return home_url( $url );
}

/**
 * Read CMS overlay for a post.
 *
 * @param int $post_id Post ID.
 * @return array<string, mixed>
 */
function neamob_bi_cms_read_overlay( $post_id ) {
	$overlay = array();
	$image_paths = array(
		'hero.hero_image',
		'attribution.diagram',
		'attribution.diagram_mobile',
		'funnel.diagram',
		'data_rules.diagram',
		'data_rules.diagram_mobile',
		'proof.case.image',
	);

	if ( function_exists( 'get_field' ) ) {
		foreach ( neamob_bi_cms_acf_map() as $path => $name ) {
			$value = get_field( $name, $post_id );
			if ( in_array( $path, $image_paths, true ) ) {
				if ( neamob_bi_cms_empty_image( $value ) ) {
					continue;
				}
			} elseif ( neamob_bi_cms_is_blank( $value ) ) {
				continue;
			}
			neamob_bi_cms_path_set( $overlay, $path, $value );
		}
	}

	foreach ( neamob_bi_cms_repeaters() as $key => $rep ) {
		$stored = get_post_meta( $post_id, '_bi_rep_' . $key, true );
		if ( ! is_array( $stored ) || $stored === array() ) {
			continue;
		}
		$rows = $stored;
		if ( ! empty( $rep['flat'] ) ) {
			$sub  = $rep['flat'];
			$rows = array();
			foreach ( $stored as $row ) {
				if ( is_array( $row ) && array_key_exists( $sub, $row ) ) {
					$rows[] = $row[ $sub ];
				} elseif ( ! is_array( $row ) ) {
					$rows[] = $row;
				}
			}
		}
		neamob_bi_cms_path_set( $overlay, implode( '.', $rep['path'] ), $rows );
	}

	return $overlay;
}

/**
 * Merge overlay onto defaults. Seeded pages prefer CMS values (including empty strings).
 *
 * @param array<string, mixed> $defaults Defaults.
 * @param array<string, mixed> $overlay Overlay.
 * @param bool                 $seeded Seeded flag.
 * @return array<string, mixed>
 */
function neamob_bi_cms_merge( array $defaults, array $overlay, $seeded ) {
	foreach ( $overlay as $key => $value ) {
		$default_has = array_key_exists( $key, $defaults );
		$default_val = $default_has ? $defaults[ $key ] : null;

		if ( is_array( $value ) && $default_has && is_array( $default_val ) && neamob_bi_cms_is_assoc( $default_val ) ) {
			$defaults[ $key ] = neamob_bi_cms_merge( $default_val, $value, $seeded );
			continue;
		}

		if ( ! $seeded && neamob_bi_cms_is_blank( $value ) ) {
			continue;
		}

		$defaults[ $key ] = $value;
	}

	return $defaults;
}

/**
 * @param mixed $value Value.
 * @return bool
 */
function neamob_bi_cms_is_blank( $value ) {
	if ( $value === null || $value === false || $value === '' ) {
		return true;
	}
	if ( is_array( $value ) ) {
		return empty( $value );
	}
	return false;
}

/**
 * Ecom YES/NO flow is real only when IN + IF labels exist.
 *
 * @param mixed $flow Flow node.
 * @return bool
 */
function neamob_bi_attr_has_flow( $flow ) {
	if ( ! is_array( $flow ) ) {
		return false;
	}
	$in = trim( (string) ( $flow['in']['label'] ?? '' ) );
	$if = trim( (string) ( $flow['if']['label'] ?? '' ) );
	return $in !== '' && $if !== '';
}

/**
 * @param mixed              $section Section array.
 * @param array<int, string> $keys    Keys that count as content.
 * @return bool
 */
function neamob_bi_section_has_content( $section, array $keys ) {
	if ( ! is_array( $section ) ) {
		return false;
	}
	foreach ( $keys as $key ) {
		$value = $section[ $key ] ?? null;
		if ( is_string( $value ) && trim( $value ) !== '' ) {
			return true;
		}
		if ( is_array( $value ) && $value !== array() ) {
			return true;
		}
	}
	return false;
}

/**
 * @param array<mixed> $arr Array.
 * @return bool
 */
function neamob_bi_cms_is_assoc( array $arr ) {
	if ( function_exists( 'array_is_list' ) ) {
		return ! array_is_list( $arr );
	}
	return array_keys( $arr ) !== range( 0, count( $arr ) - 1 );
}

/**
 * Apply CMS overlay to registry content.
 *
 * @param array<string, mixed> $defaults Registry row.
 * @param int                  $post_id Post ID.
 * @return array<string, mixed>
 */
function neamob_bi_dashboard_apply_cms( array $defaults, $post_id ) {
	if ( ! $post_id ) {
		return $defaults;
	}
	$overlay = neamob_bi_cms_read_overlay( $post_id );
	$seeded  = (bool) get_post_meta( $post_id, NEAMOB_BI_CMS_FLAG, true );
	$merged  = neamob_bi_cms_merge( $defaults, $overlay, $seeded );

	$reg_href = $defaults['hero']['secondary_href'] ?? '';
	$cms_href = $merged['hero']['secondary_href'] ?? '';
	if ( is_string( $cms_href ) && '#how-it-works' === $cms_href && is_string( $reg_href ) && preg_match( '#^https?://#i', $reg_href ) ) {
		$merged['hero']['secondary_href'] = $reg_href;
	}

	$case_stat = $merged['proof']['case']['stat'] ?? '';
	if ( '3.4x profit in the first year' === $case_stat ) {
		$merged['proof']['case']['stat']        = '3.4x';
		$merged['proof']['case']['stat_inline'] = 'profit in the first year';
	}

	$pair = $merged['attribution']['pair'] ?? null;
	$has_pair = is_array( $pair ) && ! empty( $pair['left'] ) && ! empty( $pair['right'] );
	if ( $has_pair || ! neamob_bi_attr_has_flow( $merged['attribution']['flow'] ?? null ) ) {
		unset( $merged['attribution']['flow'] );
	}
	if ( isset( $merged['data_rules'] ) && ! neamob_bi_section_has_content( $merged['data_rules'], array( 'h2', 'diagram', 'rules' ) ) ) {
		unset( $merged['data_rules'] );
	}
	if ( isset( $merged['funnel'] ) && ! neamob_bi_section_has_content( $merged['funnel'], array( 'h2', 'diagram', 'items' ) ) ) {
		unset( $merged['funnel'] );
	}

	if ( ! empty( $merged['how']['steps'] ) && is_array( $merged['how']['steps'] ) ) {
		foreach ( $merged['how']['steps'] as &$step ) {
			if ( is_array( $step ) && ! empty( $step['image_id'] ) ) {
				$step['image'] = (int) $step['image_id'];
			}
		}
		unset( $step );
	}

	return $merged;
}

/**
 * Seed ACF + repeaters from PHP registry (once, unless $force).
 *
 * @param int  $post_id Post ID.
 * @param bool $force Overwrite.
 * @return bool
 */
function neamob_bi_dashboard_seed_cms( $post_id, $force = false ) {
	if ( ! neamob_bi_cms_is_dashboard_page( $post_id ) ) {
		return false;
	}
	if ( ! $force && get_post_meta( $post_id, NEAMOB_BI_CMS_FLAG, true ) ) {
		return false;
	}

	$slug = get_post_field( 'post_name', $post_id );
	if ( ! function_exists( 'neamob_bi_dashboard_content_registry' ) ) {
		return false;
	}
	$all  = neamob_bi_dashboard_content_registry();
	$data = $all[ $slug ] ?? null;
	if ( ! $data ) {
		return false;
	}

	$image_paths = array(
		'hero.hero_image',
		'attribution.diagram',
		'attribution.diagram_mobile',
		'funnel.diagram',
		'data_rules.diagram',
		'data_rules.diagram_mobile',
		'proof.case.image',
	);

	if ( function_exists( 'update_field' ) ) {
		foreach ( neamob_bi_cms_acf_map() as $path => $name ) {
			if ( in_array( $path, $image_paths, true ) ) {
				continue;
			}
			$value = neamob_bi_cms_path_get( $data, $path );
			if ( $value === null ) {
				continue;
			}
			update_field( $name, $value, $post_id );
		}
	}

	foreach ( neamob_bi_cms_repeaters() as $key => $rep ) {
		$value = neamob_bi_cms_path_get( $data, implode( '.', $rep['path'] ) );
		if ( $value === null ) {
			continue;
		}
		if ( ! is_array( $value ) ) {
			$value = array( $value );
		}
		if ( ! empty( $rep['flat'] ) ) {
			$sub    = $rep['flat'];
			$packed = array();
			foreach ( $value as $item ) {
				$packed[] = is_array( $item ) ? $item : array( $sub => $item );
			}
			$value = $packed;
		}
		update_post_meta( $post_id, '_bi_rep_' . $key, $value );
	}

	update_post_meta( $post_id, NEAMOB_BI_CMS_FLAG, '1' );
	return true;
}

/**
 * Ensure pages exist, have the template, and are seeded.
 *
 * @param bool $force Force reseed.
 * @return array<string, int>
 */
function neamob_bi_dashboard_ensure_pages( $force = false ) {
	$titles = array(
		'ecommerce-analytics-dashboards' => 'E-commerce Analytics Dashboards',
		'lead-generation-dashboard'      => 'Lead Generation Dashboard',
		'core-app-dashboards'            => 'Mobile and Web Apps Dashboards',
	);
	$ids = array();
	foreach ( $titles as $slug => $title ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $title,
					'post_name'   => $slug,
				)
			);
		} else {
			$id = (int) $page->ID;
			if ( $page->post_status !== 'publish' ) {
				wp_update_post(
					array(
						'ID'          => $id,
						'post_status' => 'publish',
					)
				);
			}
		}
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', NEAMOB_BI_TEMPLATE );
			neamob_bi_dashboard_seed_cms( $id, $force );
			$ids[ $slug ] = (int) $id;
		}
	}
	return $ids;
}

function neamob_bi_cms_metaboxes() {
	$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	if ( ! $post_id || ! neamob_bi_cms_is_dashboard_page( $post_id ) ) {
		return;
	}
	neamob_bi_dashboard_seed_cms( $post_id, false );

	foreach ( neamob_bi_cms_repeaters() as $key => $rep ) {
		add_meta_box(
			'bi_rep_' . $key,
			$rep['title'],
			'neamob_bi_cms_render_repeater_metabox',
			'page',
			'normal',
			'high',
			array( 'key' => $key )
		);
	}
}
add_action( 'add_meta_boxes_page', 'neamob_bi_cms_metaboxes' );

/**
 * @param WP_Post              $post Post.
 * @param array<string, mixed> $box Box.
 */
function neamob_bi_cms_render_repeater_metabox( $post, $box ) {
	$key = $box['args']['key'] ?? '';
	$rep = neamob_bi_cms_repeaters()[ $key ] ?? null;
	if ( ! $rep ) {
		return;
	}
	wp_nonce_field( 'neamob_bi_cms_save', 'neamob_bi_cms_nonce' );
	$rows = get_post_meta( $post->ID, '_bi_rep_' . $key, true );
	if ( ! is_array( $rows ) ) {
		$rows = array();
	}
	?>
	<div class="bi-cms-rep" data-key="<?php echo esc_attr( $key ); ?>">
		<div class="bi-cms-rep__list">
			<?php foreach ( $rows as $i => $row ) : ?>
				<?php neamob_bi_cms_render_row( $key, $rep, (int) $i, is_array( $row ) ? $row : array() ); ?>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button bi-cms-rep__add">+ Add</button>
		<template class="bi-cms-rep__tpl">
			<?php neamob_bi_cms_render_row( $key, $rep, '__i__', array() ); ?>
		</template>
	</div>
	<?php
}

/**
 * @param string               $key Repeater key.
 * @param array<string, mixed> $rep Config.
 * @param int|string           $i Index.
 * @param array<string, mixed> $row Row.
 */
function neamob_bi_cms_render_row( $key, array $rep, $i, array $row ) {
	?>
	<div class="bi-cms-row">
		<span class="bi-cms-row__handle" aria-hidden="true">&#9776;</span>
		<div class="bi-cms-row__fields">
			<?php foreach ( $rep['fields'] as $name => $field ) : ?>
				<?php
				$type  = $field['type'];
				$label = $field['label'];
				$val   = $row[ $name ] ?? '';
				$width = isset( $field['width'] ) ? (int) $field['width'] : 0;
				$style = $width ? ' style="flex:1 1 ' . $width . '%;min-width:120px"' : '';
				$fname = 'bi_rep[' . $key . '][' . $i . '][' . $name . ']';
				?>
				<label class="bi-cms-field"<?php echo $style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<span><?php echo esc_html( $label ); ?></span>
					<?php if ( 'textarea' === $type || 'html' === $type ) : ?>
						<textarea name="<?php echo esc_attr( $fname ); ?>" rows="<?php echo (int) ( $field['rows'] ?? 2 ); ?>"><?php echo esc_textarea( (string) $val ); ?></textarea>
					<?php elseif ( 'image' === $type ) : ?>
						<span class="bi-cms-image">
							<input type="hidden" class="bi-cms-image__id" name="<?php echo esc_attr( $fname ); ?>" value="<?php echo esc_attr( (string) $val ); ?>">
							<button type="button" class="button bi-cms-image__pick">Select</button>
							<button type="button" class="button bi-cms-image__clear">Clear</button>
							<span class="bi-cms-image__preview">
								<?php
								if ( $val ) {
									$src = wp_get_attachment_image_url( (int) $val, 'thumbnail' );
									if ( $src ) {
										echo '<img src="' . esc_url( $src ) . '" alt="">';
									} else {
										echo esc_html( (string) $val );
									}
								}
								?>
							</span>
						</span>
					<?php else : ?>
						<input type="text" name="<?php echo esc_attr( $fname ); ?>" value="<?php echo esc_attr( (string) $val ); ?>">
					<?php endif; ?>
				</label>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button bi-cms-row__remove">&times;</button>
	</div>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function neamob_bi_cms_save_repeaters( $post_id ) {
	if ( ! isset( $_POST['neamob_bi_cms_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['neamob_bi_cms_nonce'] ) ), 'neamob_bi_cms_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( get_page_template_slug( $post_id ) !== NEAMOB_BI_TEMPLATE ) {
		return;
	}

	$posted = isset( $_POST['bi_rep'] ) && is_array( $_POST['bi_rep'] ) ? wp_unslash( $_POST['bi_rep'] ) : array();

	foreach ( neamob_bi_cms_repeaters() as $key => $rep ) {
		$rows = array();
		if ( ! empty( $posted[ $key ] ) && is_array( $posted[ $key ] ) ) {
			foreach ( $posted[ $key ] as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$clean   = array();
				$has_val = false;
				foreach ( $rep['fields'] as $name => $field ) {
					$raw = $row[ $name ] ?? '';
					if ( 'html' === $field['type'] ) {
						$clean[ $name ] = wp_kses_post( $raw );
					} elseif ( 'textarea' === $field['type'] ) {
						$clean[ $name ] = sanitize_textarea_field( $raw );
					} elseif ( 'image' === $field['type'] ) {
						$clean[ $name ] = (int) $raw;
					} else {
						$clean[ $name ] = sanitize_text_field( $raw );
					}
					if ( ! neamob_bi_cms_is_blank( $clean[ $name ] ) ) {
						$has_val = true;
					}
				}
				if ( $has_val ) {
					$rows[] = $clean;
				}
			}
		}
		update_post_meta( $post_id, '_bi_rep_' . $key, $rows );
	}

	update_post_meta( $post_id, NEAMOB_BI_CMS_FLAG, '1' );
}
add_action( 'save_post_page', 'neamob_bi_cms_save_repeaters' );

/**
 * @param string $hook Hook.
 */
function neamob_bi_cms_admin_assets( $hook ) {
	if ( $hook !== 'post.php' && $hook !== 'post-new.php' ) {
		return;
	}
	$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	if ( ! $post_id || ! neamob_bi_cms_is_dashboard_page( $post_id ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script( 'jquery-ui-sortable' );

	$css = '
	.bi-cms-rep { margin: 0 0 8px; }
	.bi-cms-row { display:flex; gap:8px; align-items:flex-start; padding:12px; margin-bottom:8px; background:#f6f7f7; border:1px solid #dcdcde; border-radius:4px; }
	.bi-cms-row__handle { cursor:move; color:#888; padding-top:18px; }
	.bi-cms-row__fields { flex:1; display:flex; flex-wrap:wrap; gap:8px 12px; }
	.bi-cms-field { display:flex; flex-direction:column; gap:4px; flex:1 1 100%; }
	.bi-cms-field span { font-size:12px; color:#646970; }
	.bi-cms-field input, .bi-cms-field textarea { width:100%; }
	.bi-cms-row__remove { color:#b32d2e; margin-top:16px; }
	.bi-cms-image { display:flex; gap:6px; align-items:center; flex-wrap:wrap; }
	.bi-cms-image__preview img { width:48px; height:48px; object-fit:cover; border-radius:4px; }
	';
	wp_add_inline_style( 'wp-admin', $css );

	$js = <<<'JS'
	jQuery(function($){
		function reindex(list, key){
			list.children('.bi-cms-row').each(function(i){
				$(this).find('[name]').each(function(){
					this.name = this.name.replace(new RegExp('bi_rep\\['+key+'\\]\\[(?:__i__|\\d+)\\]'), 'bi_rep['+key+']['+i+']');
				});
			});
		}
		$('.bi-cms-rep').each(function(){
			var wrap = $(this);
			var key = wrap.data('key');
			var list = wrap.find('.bi-cms-rep__list');
			list.sortable({ handle:'.bi-cms-row__handle', update: function(){ reindex(list, key); } });
			wrap.on('click', '.bi-cms-rep__add', function(){
				var html = wrap.find('.bi-cms-rep__tpl').html().replace(/__i__/g, String(list.children().length));
				list.append(html);
				reindex(list, key);
			});
			wrap.on('click', '.bi-cms-row__remove', function(){
				$(this).closest('.bi-cms-row').remove();
				reindex(list, key);
			});
			wrap.on('click', '.bi-cms-image__pick', function(e){
				e.preventDefault();
				var box = $(this).closest('.bi-cms-image');
				var frame = wp.media({ title:'Select image', multiple:false, library:{ type:'image' } });
				frame.on('select', function(){
					var att = frame.state().get('selection').first().toJSON();
					box.find('.bi-cms-image__id').val(att.id);
					box.find('.bi-cms-image__preview').html(att.sizes && att.sizes.thumbnail ? '<img src="'+att.sizes.thumbnail.url+'">' : '<img src="'+att.url+'">');
				});
				frame.open();
			});
			wrap.on('click', '.bi-cms-image__clear', function(e){
				e.preventDefault();
				var box = $(this).closest('.bi-cms-image');
				box.find('.bi-cms-image__id').val('');
				box.find('.bi-cms-image__preview').empty();
			});
		});
	});
	JS;
	wp_add_inline_script( 'jquery-ui-sortable', $js );
}
add_action( 'admin_enqueue_scripts', 'neamob_bi_cms_admin_assets' );

/**
 * Hide the page editor — content lives in ACF/metaboxes.
 */
function neamob_bi_cms_hide_editor() {
	$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	if ( $post_id && neamob_bi_cms_is_dashboard_page( $post_id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'admin_head', 'neamob_bi_cms_hide_editor' );

add_filter(
	'use_block_editor_for_post',
	static function ( $use, $post ) {
		if ( $post && neamob_bi_cms_is_dashboard_page( (int) $post->ID ) ) {
			return false;
		}
		return $use;
	},
	10,
	2
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'neamob bi-dashboard',
		function ( $args, $assoc_args ) {
			$cmd   = $args[0] ?? 'status';
			$force = ! empty( $assoc_args['force'] );
			if ( $cmd === 'seed' || $cmd === 'ensure' ) {
				$ids = neamob_bi_dashboard_ensure_pages( $force );
				foreach ( $ids as $slug => $id ) {
					WP_CLI::log( $slug . ' #' . $id . ' seeded=' . ( get_post_meta( $id, NEAMOB_BI_CMS_FLAG, true ) ? '1' : '0' ) );
				}
				WP_CLI::success( 'ok ' . count( $ids ) );
				return;
			}
			if ( $cmd === 'status' ) {
				foreach ( array( 'ecommerce-analytics-dashboards', 'lead-generation-dashboard', 'core-app-dashboards' ) as $slug ) {
					$page = get_page_by_path( $slug );
					if ( ! $page ) {
						WP_CLI::log( $slug . ' MISSING' );
						continue;
					}
					WP_CLI::log(
						sprintf(
							'%s #%d template=%s seeded=%s',
							$slug,
							$page->ID,
							get_page_template_slug( $page->ID ) ?: '-',
							get_post_meta( $page->ID, NEAMOB_BI_CMS_FLAG, true ) ? '1' : '0'
						)
					);
				}
				return;
			}
			WP_CLI::error( 'Usage: wp neamob bi-dashboard status|seed [--force]' );
		}
	);
}
