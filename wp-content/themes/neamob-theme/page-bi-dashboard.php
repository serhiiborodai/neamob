<?php
/**
 * Template Name: BI Dashboard Subpage
 * Shared layout for E-commerce / Apps / Lead Generation dashboard pages.
 *
 * @package Neamob_Theme
 */

get_header();

$content = function_exists( 'neamob_get_bi_dashboard_content' ) ? neamob_get_bi_dashboard_content() : null;
if ( ! $content ) {
	echo '<main class="bi-dash"><div class="container"><p>Content not found for this page.</p></div></main>';
	get_footer();
	return;
}

$theme_uri = get_template_directory_uri();
$img_base  = $theme_uri . '/assets/images/bi-dashboards/';
$icon_base = $theme_uri . '/assets/icons/bi-dashboards/';
$bi_url    = home_url( '/business-intelligence/' );
$bi_img    = static function ( $value ) use ( $img_base ) {
	return function_exists( 'neamob_bi_dashboard_asset_url' )
		? neamob_bi_dashboard_asset_url( $value, $img_base )
		: ( $img_base . $value );
};
$bi_icon   = static function ( $value ) use ( $icon_base ) {
	return function_exists( 'neamob_bi_dashboard_asset_url' )
		? neamob_bi_dashboard_asset_url( $value, $icon_base )
		: ( $icon_base . $value );
};
$bi_href   = static function ( $url ) {
	return function_exists( 'neamob_bi_dashboard_href' )
		? neamob_bi_dashboard_href( $url )
		: home_url( $url );
};

$hero  = $content['hero'] ?? array();
$intro = $content['intro'] ?? array();
$ov    = $content['overview'] ?? array();
$prob  = $content['problem'] ?? array();
$how   = $content['how'] ?? array();
$attr  = $content['attribution'] ?? array();
$rules = $content['data_rules'] ?? null;
$funnel = $content['funnel'] ?? null;
$tabs  = $content['tabs'] ?? array();
$proof = $content['proof'] ?? array();
$faq   = $content['faq'] ?? array();
$close = $content['closing'] ?? array();
$page_slug = get_post() ? get_post()->post_name : '';
$bi_dash_mod = $page_slug ? ' bi-dash--' . sanitize_html_class( $page_slug ) : '';
?>

<main class="bi-dash<?php echo esc_attr( $bi_dash_mod ); ?>">
	<section class="bi-dash-hero">
		<div class="container">
			<div class="bi-dash-hero__grid">
				<div class="bi-dash-hero__copy">
					<nav class="bi-dash-hero__crumbs" aria-label="Breadcrumb">
						<a href="<?php echo esc_url( $bi_url ); ?>">business intelligence</a>
						<span aria-hidden="true">/</span>
						<span><?php echo esc_html( $content['breadcrumb'] ?? '' ); ?></span>
					</nav>
					<h1 class="bi-dash-hero__title">
						<?php
						if ( ! empty( $hero['h1_html'] ) ) {
							echo wp_kses_post( $hero['h1_html'] );
						} else {
							echo esc_html( $hero['h1'] ?? '' );
						}
						?>
					</h1>
					<?php if ( ! empty( $hero['text'] ) ) : ?>
						<p class="bi-dash-hero__text"><?php echo esc_html( $hero['text'] ); ?></p>
					<?php endif; ?>
					<div class="bi-dash-hero__cta">
						<a href="#audit-form" class="btn-updated btn-updated--primary" data-open-audit-form>
							<span class="btn-updated__dot" aria-hidden="true"></span>
							<span class="btn-updated__label"><?php echo esc_html( $hero['primary_cta'] ?? 'Book a Free Audit' ); ?></span>
						</a>
						<?php if ( ! empty( $hero['secondary_cta'] ) ) : ?>
							<?php
							$sec_href = $hero['secondary_href'] ?? '#how-it-works';
							$sec_ext  = (bool) preg_match( '#^https?://#i', (string) $sec_href );
							?>
							<a
								class="bi-dash-hero__link"
								href="<?php echo esc_url( $sec_href ); ?>"
								<?php if ( $sec_ext ) : ?>
									target="_blank" rel="noopener noreferrer"
								<?php endif; ?>
							>
								<?php echo esc_html( $hero['secondary_cta'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
				<?php if ( ! empty( $hero['hero_image'] ) ) : ?>
					<?php
					$hero_src  = $bi_img( $hero['hero_image'] );
					$hero_webp = function_exists( 'neamob_theme_webp_url_if_exists' ) ? neamob_theme_webp_url_if_exists( $hero_src ) : '';
					?>
					<div class="bi-dash-hero__visual">
						<picture>
							<?php if ( $hero_webp ) : ?>
								<source srcset="<?php echo esc_url( $hero_webp ); ?>" type="image/webp">
							<?php endif; ?>
							<img
								src="<?php echo esc_url( $hero_src ); ?>"
								alt="<?php echo esc_attr( $hero['hero_image_alt'] ?? '' ); ?>"
								width="620"
								height="570"
								fetchpriority="high"
								loading="eager"
								decoding="async"
							>
						</picture>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $intro ) : ?>
	<section class="bi-dash-intro">
		<div class="container">
			<?php if ( ! empty( $intro['chips'] ) ) : ?>
				<ul class="bi-dash-intro__chips">
					<?php foreach ( $intro['chips'] as $chip ) : ?>
						<li class="bi-dash-intro__chip"><?php echo esc_html( $chip ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( ! empty( $intro['text_html'] ) ) : ?>
				<p class="bi-dash-intro__text"><?php echo wp_kses_post( $intro['text_html'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $ov ) : ?>
	<section class="bi-dash-section bi-dash-overview">
		<div class="container">
			<div class="bi-dash-section__intro">
				<div class="bi-dash-section__label-col">
					<?php if ( ! empty( $ov['eyebrow'] ) ) : ?>
						<p class="bi-dash-section__eyebrow"><?php echo esc_html( $ov['eyebrow'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bi-dash-section__body-col">
					<h2 class="bi-dash-section__title"><?php echo esc_html( $ov['h2'] ?? '' ); ?></h2>
					<?php if ( ! empty( $ov['paragraphs'] ) ) : ?>
						<div class="bi-dash-section__prose">
							<?php foreach ( $ov['paragraphs'] as $p ) : ?>
								<p><?php echo esc_html( $p ); ?></p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( ! empty( $ov['items'] ) ) : ?>
				<div class="bi-dash-cards bi-dash-cards--3">
					<?php foreach ( $ov['items'] as $item ) : ?>
						<article class="bi-dash-card">
							<span class="bi-dash-card__num" aria-hidden="true"><?php echo esc_html( $item['num'] ?? '' ); ?></span>
							<h3 class="bi-dash-card__title"><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
							<p class="bi-dash-card__text"><?php echo esc_html( $item['text'] ?? '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $prob ) : ?>
	<section class="bi-dash-section bi-dash-problem bi-dash-section--white">
		<div class="container">
			<div class="bi-dash-section__intro">
				<div class="bi-dash-section__label-col">
					<?php if ( ! empty( $prob['eyebrow'] ) ) : ?>
						<p class="bi-dash-section__eyebrow"><?php echo esc_html( $prob['eyebrow'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bi-dash-section__body-col">
					<h2 class="bi-dash-section__title"><?php echo esc_html( $prob['h2'] ?? '' ); ?></h2>
					<?php if ( ! empty( $prob['lead'] ) ) : ?>
						<div class="bi-dash-section__prose">
							<p><?php echo esc_html( $prob['lead'] ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( ! empty( $prob['items'] ) ) : ?>
				<div class="bi-dash-cards bi-dash-cards--3">
					<?php foreach ( $prob['items'] as $item ) : ?>
						<article class="bi-dash-card bi-dash-card--problem">
							<span class="bi-dash-card__num" aria-hidden="true"><?php echo esc_html( $item['num'] ?? '' ); ?></span>
							<h3 class="bi-dash-card__title"><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
							<p class="bi-dash-card__text"><?php echo esc_html( $item['text'] ?? '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $how ) : ?>
	<section class="bi-dash-section bi-dash-how" id="<?php echo esc_attr( $how['id'] ?? 'how-it-works' ); ?>">
		<div class="container">
			<div class="bi-dash-section__intro">
				<div class="bi-dash-section__label-col">
					<?php if ( ! empty( $how['eyebrow'] ) ) : ?>
						<p class="bi-dash-section__eyebrow"><?php echo esc_html( $how['eyebrow'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bi-dash-section__body-col">
					<h2 class="bi-dash-section__title"><?php echo esc_html( $how['h2'] ?? '' ); ?></h2>
				</div>
			</div>
			<?php if ( ! empty( $how['steps'] ) ) : ?>
				<div class="bi-dash-how__steps">
					<?php foreach ( $how['steps'] as $step ) : ?>
						<article class="bi-dash-how__step">
							<?php if ( ! empty( $step['image'] ) ) : ?>
								<img
									class="bi-dash-how__img"
									src="<?php echo esc_url( $bi_img( $step['image'] ) ); ?>"
									alt=""
									width="360"
									height="360"
									loading="lazy"
									decoding="async"
								>
							<?php endif; ?>
							<h3 class="bi-dash-how__title">
								<span class="bi-dash-how__num"><?php echo esc_html( $step['num'] ?? '' ); ?>/</span>
								<?php echo esc_html( $step['title'] ?? '' ); ?>
							</h3>
							<p class="bi-dash-how__text"><?php echo esc_html( $step['text'] ?? '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $how['note_html'] ) ) : ?>
				<p class="bi-dash-how__note"><?php echo wp_kses_post( $how['note_html'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $attr ) : ?>
	<section class="bi-dash-section bi-dash-attr bi-dash-section--white">
		<div class="container">
			<div class="bi-dash-section__intro">
				<div class="bi-dash-section__label-col">
					<?php if ( ! empty( $attr['eyebrow'] ) ) : ?>
						<p class="bi-dash-section__eyebrow"><?php echo esc_html( $attr['eyebrow'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bi-dash-section__body-col">
					<h2 class="bi-dash-section__title"><?php echo esc_html( $attr['h2'] ?? '' ); ?></h2>
					<?php if ( ! empty( $attr['lead'] ) ) : ?>
						<div class="bi-dash-section__prose">
							<p><?php echo esc_html( $attr['lead'] ); ?></p>
						</div>
					<?php endif; ?>

					<?php
					$attr_has_pair = ! empty( $attr['pair']['left'] ) && ! empty( $attr['pair']['right'] );
					$attr_has_flow = ! $attr_has_pair && function_exists( 'neamob_bi_attr_has_flow' ) && neamob_bi_attr_has_flow( $attr['flow'] ?? null );
					?>
					<?php if ( $attr_has_flow ) : $flow = $attr['flow']; ?>
					<div class="bi-dash-flow" aria-label="Attribution rules">
						<div class="bi-dash-flow__node bi-dash-flow__node--in">
							<span class="bi-dash-flow__node-label"><?php echo esc_html( $flow['in']['label'] ?? 'Shopify order' ); ?></span>
							<span class="bi-dash-flow__node-tag"><?php echo esc_html( $flow['in']['tag'] ?? 'IN' ); ?></span>
						</div>
						<div class="bi-dash-flow__stem" aria-hidden="true"></div>
						<div class="bi-dash-flow__node bi-dash-flow__node--if">
							<span class="bi-dash-flow__node-label"><?php echo esc_html( $flow['if']['label'] ?? 'GA4 saw a paid click?' ); ?></span>
							<span class="bi-dash-flow__node-tag"><?php echo esc_html( $flow['if']['tag'] ?? 'IF' ); ?></span>
						</div>
						<div class="bi-dash-flow__branch" aria-hidden="true">
							<span class="bi-dash-flow__yes">yes →</span>
							<span class="bi-dash-flow__no">no→</span>
							<img class="bi-dash-flow__fork" src="<?php echo esc_url( $icon_base . 'attr-lines-yesno.svg' ); ?>" alt="" width="360" height="76">
						</div>
						<div class="bi-dash-flow__rules">
							<?php
							$rule1 = $attr['rules'][0] ?? array();
							$rule2 = $attr['rules'][1] ?? array();
							?>
							<article class="bi-dash-flow__rule bi-dash-flow__rule--yes">
								<span class="bi-dash-flow__rule-tag"><?php echo esc_html( $rule1['tag'] ?? 'Rule 1' ); ?></span>
								<h3 class="bi-dash-flow__rule-title"><?php echo esc_html( $rule1['title'] ?? '' ); ?></h3>
								<p class="bi-dash-flow__rule-text"><?php echo esc_html( $rule1['text'] ?? '' ); ?></p>
							</article>
							<article class="bi-dash-flow__rule bi-dash-flow__rule--no">
								<span class="bi-dash-flow__rule-tag"><?php echo esc_html( $rule2['tag'] ?? 'Rule 2' ); ?></span>
								<h3 class="bi-dash-flow__rule-title"><?php echo esc_html( $rule2['title'] ?? '' ); ?></h3>
								<p class="bi-dash-flow__rule-text"><?php echo esc_html( $rule2['text'] ?? '' ); ?></p>
							</article>
						</div>
						<div class="bi-dash-flow__merge" aria-hidden="true">
							<img src="<?php echo esc_url( $icon_base . 'attr-lines-merge.svg' ); ?>" alt="" width="360" height="76">
						</div>
						<div class="bi-dash-flow__node bi-dash-flow__node--out">
							<span class="bi-dash-flow__node-label"><?php echo esc_html( $flow['out']['label'] ?? 'Each sale counted once' ); ?></span>
							<span class="bi-dash-flow__node-tag"><?php echo esc_html( $flow['out']['tag'] ?? 'OUT' ); ?></span>
						</div>
					</div>
					<?php elseif ( ! empty( $attr['rules'] ) ) : ?>
						<div class="bi-dash-cards bi-dash-cards--2 bi-dash-cards--attr">
							<?php foreach ( $attr['rules'] as $i => $rule ) : ?>
								<?php
								$style = $rule['style'] ?? ( 1 === $i ? 'muted' : '' );
								$mod   = $style ? ' bi-dash-card--' . sanitize_html_class( $style ) : '';
								?>
								<article class="bi-dash-card<?php echo esc_attr( $mod ); ?>">
									<?php if ( ! empty( $rule['tag'] ) ) : ?>
										<span class="bi-dash-card__tag"><?php echo esc_html( $rule['tag'] ); ?></span>
									<?php endif; ?>
									<h3 class="bi-dash-card__title"><?php echo esc_html( $rule['title'] ?? '' ); ?></h3>
									<p class="bi-dash-card__text"><?php echo esc_html( $rule['text'] ?? '' ); ?></p>
								</article>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $attr['pair'] ) && is_array( $attr['pair'] ) ) : ?>
						<?php
						$pair      = $attr['pair'];
						$pair_mode = $pair['mode'] ?? 'vs';
						$pair_sides = array( 'left' => $pair['left'] ?? array(), 'right' => $pair['right'] ?? array() );
						?>
						<div class="bi-dash-pair bi-dash-pair--<?php echo esc_attr( sanitize_html_class( $pair_mode ) ); ?>">
							<?php foreach ( $pair_sides as $side => $card ) : ?>
								<?php if ( empty( $card ) ) { continue; } ?>
								<article class="bi-dash-pair__card bi-dash-pair__card--<?php echo esc_attr( $card['tone'] ?? 'muted' ); ?>">
									<?php if ( ! empty( $card['tag'] ) ) : ?>
										<span class="bi-dash-pair__tag"><?php echo esc_html( $card['tag'] ); ?></span>
									<?php endif; ?>
									<h3 class="bi-dash-pair__title"><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
									<?php if ( ! empty( $card['text'] ) ) : ?>
										<p class="bi-dash-pair__text"><?php echo esc_html( $card['text'] ); ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $card['bars'] ) ) : ?>
										<ul class="bi-dash-bars" aria-hidden="true">
											<?php foreach ( $card['bars'] as $bar ) : ?>
												<li class="bi-dash-bars__row">
													<span class="bi-dash-bars__label"><?php echo esc_html( $bar['label'] ?? '' ); ?></span>
													<span class="bi-dash-bars__track">
														<span class="bi-dash-bars__fill bi-dash-bars__fill--grey" style="width:<?php echo (int) ( $bar['grey'] ?? 0 ); ?>%"></span>
														<?php if ( ! empty( $bar['blue'] ) ) : ?>
															<span class="bi-dash-bars__fill bi-dash-bars__fill--blue" style="width:<?php echo (int) $bar['blue']; ?>%"></span>
														<?php endif; ?>
													</span>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
									<?php if ( ! empty( $card['legend'] ) ) : ?>
										<ul class="bi-dash-pair__legend">
											<?php foreach ( $card['legend'] as $leg ) : ?>
												<li class="bi-dash-pair__legend-item bi-dash-pair__legend-item--<?php echo esc_attr( $leg['tone'] ?? 'grey' ); ?>">
													<?php echo esc_html( $leg['label'] ?? '' ); ?>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</article>
								<?php if ( 'left' === $side ) : ?>
									<span class="bi-dash-pair__badge" aria-hidden="true"><?php echo 'plus' === $pair_mode ? '+' : 'vs'; ?></span>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( empty( $attr['pair'] ) && ! empty( $attr['diagram'] ) ) : ?>
				<?php
				$attr_diagram_dims = array(
					'lead-attr-diagram.png' => array( 782, 313 ),
					'apps-attr-cards.png'   => array( 782, 159 ),
				);
				$attr_diagram_mobile = array(
					'lead-attr-diagram.png' => array( 'file' => 'lead-attr-cards-mobile.png', 'w' => 360, 'h' => 593 ),
					'apps-attr-cards.png'   => array( 'file' => 'apps-attr-cards-mobile.png', 'w' => 360, 'h' => 300 ),
				);
				$attr_diagram_key = ( is_string( $attr['diagram'] ) && false === strpos( $attr['diagram'], '/' ) ) ? $attr['diagram'] : '';
				$attr_diagram_w = isset( $attr_diagram_dims[ $attr_diagram_key ] ) ? $attr_diagram_dims[ $attr_diagram_key ][0] : null;
				$attr_diagram_h = isset( $attr_diagram_dims[ $attr_diagram_key ] ) ? $attr_diagram_dims[ $attr_diagram_key ][1] : null;
				$attr_mobile    = $attr_diagram_mobile[ $attr_diagram_key ] ?? null;
				$attr_mobile_src = '';
				if ( ! empty( $attr['diagram_mobile'] ) ) {
					$attr_mobile_src = $bi_img( $attr['diagram_mobile'] );
				} elseif ( $attr_mobile ) {
					$attr_mobile_src = $bi_img( $attr_mobile['file'] );
				}
				?>
				<?php if ( $attr_mobile_src ) : ?>
				<figure class="bi-dash-diagram bi-dash-diagram--wide bi-dash-diagram--mobile-only">
					<img
						src="<?php echo esc_url( $attr_mobile_src ); ?>"
						alt=""
						<?php if ( $attr_mobile ) : ?>
							width="<?php echo (int) $attr_mobile['w']; ?>"
							height="<?php echo (int) $attr_mobile['h']; ?>"
						<?php endif; ?>
						loading="lazy"
						decoding="async"
					>
				</figure>
				<?php endif; ?>
				<figure class="bi-dash-diagram bi-dash-diagram--wide<?php echo $attr_mobile_src ? ' bi-dash-diagram--desktop-only' : ''; ?>">
					<img
						src="<?php echo esc_url( $bi_img( $attr['diagram'] ) ); ?>"
						alt=""
						<?php if ( $attr_diagram_w && $attr_diagram_h ) : ?>
							width="<?php echo (int) $attr_diagram_w; ?>"
							height="<?php echo (int) $attr_diagram_h; ?>"
						<?php endif; ?>
						loading="lazy"
						decoding="async"
					>
				</figure>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( function_exists( 'neamob_bi_section_has_content' ) ? neamob_bi_section_has_content( $rules, array( 'h2', 'diagram', 'rules' ) ) : $rules ) : ?>
	<section class="bi-dash-section bi-dash-rules bi-dash-section--white">
		<div class="container">
			<div class="bi-dash-section__intro">
				<div class="bi-dash-section__label-col">
					<?php if ( ! empty( $rules['eyebrow'] ) ) : ?>
						<p class="bi-dash-section__eyebrow"><?php echo esc_html( $rules['eyebrow'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bi-dash-section__body-col">
					<h2 class="bi-dash-section__title"><?php echo esc_html( $rules['h2'] ?? '' ); ?></h2>
					<?php if ( ! empty( $rules['lead'] ) ) : ?>
						<div class="bi-dash-section__prose">
							<p><?php echo esc_html( $rules['lead'] ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( ! empty( $rules['diagram'] ) ) : ?>
				<?php
				$rules_diagram_file = $rules['diagram'];
				$rules_diagram_key  = ( is_string( $rules_diagram_file ) && false === strpos( (string) $rules_diagram_file, '/' ) ) ? $rules_diagram_file : '';
				$rules_diagram_mobile = ! empty( $rules['diagram_mobile'] ) ? $rules['diagram_mobile'] : 'apps-rules-diagram-mobile.png';
				$rules_has_mobile = ( 'apps-rules-diagram.png' === $rules_diagram_key ) || ! empty( $rules['diagram_mobile'] );
				$rules_diagram_dims = array(
					'apps-rules-diagram.png'        => array( 1200, 360 ),
					'apps-rules-diagram-mobile.png' => array( 358, 175 ),
				);
				?>
				<?php if ( $rules_has_mobile ) : ?>
					<figure class="bi-dash-diagram bi-dash-diagram--wide bi-dash-diagram--mobile-only">
						<img
							src="<?php echo esc_url( $bi_img( $rules_diagram_mobile ) ); ?>"
							alt=""
							width="358"
							height="175"
							loading="lazy"
							decoding="async"
						>
					</figure>
					<figure class="bi-dash-diagram bi-dash-diagram--wide bi-dash-diagram--desktop-only">
						<img
							src="<?php echo esc_url( $bi_img( $rules_diagram_file ) ); ?>"
							alt=""
							width="1200"
							height="360"
							loading="lazy"
							decoding="async"
						>
					</figure>
				<?php else : ?>
					<?php
					$rules_diagram_w = isset( $rules_diagram_dims[ $rules_diagram_file ] ) ? $rules_diagram_dims[ $rules_diagram_file ][0] : null;
					$rules_diagram_h = isset( $rules_diagram_dims[ $rules_diagram_file ] ) ? $rules_diagram_dims[ $rules_diagram_file ][1] : null;
					?>
					<figure class="bi-dash-diagram bi-dash-diagram--wide">
						<img
							src="<?php echo esc_url( $bi_img( $rules_diagram_file ) ); ?>"
							alt=""
							<?php if ( $rules_diagram_w && $rules_diagram_h ) : ?>
								width="<?php echo (int) $rules_diagram_w; ?>"
								height="<?php echo (int) $rules_diagram_h; ?>"
							<?php endif; ?>
							loading="lazy"
							decoding="async"
						>
					</figure>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( ! empty( $rules['rules'] ) ) : ?>
				<?php
				$rules_count = count( $rules['rules'] );
				$rules_cols  = ( 4 === $rules_count ) ? '4' : ( ( 3 === $rules_count ) ? '3' : '2' );
				?>
				<div class="bi-dash-cards bi-dash-cards--<?php echo esc_attr( $rules_cols ); ?>">
					<?php foreach ( $rules['rules'] as $rule ) : ?>
						<article class="bi-dash-card">
							<h3 class="bi-dash-card__title"><?php echo esc_html( $rule['title'] ?? '' ); ?></h3>
							<p class="bi-dash-card__text"><?php echo esc_html( $rule['text'] ?? '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( function_exists( 'neamob_bi_section_has_content' ) ? neamob_bi_section_has_content( $funnel, array( 'h2', 'diagram', 'items' ) ) : $funnel ) : ?>
	<section class="bi-dash-section bi-dash-funnel">
		<div class="container">
			<div class="bi-dash-section__intro">
				<div class="bi-dash-section__label-col">
					<?php if ( ! empty( $funnel['eyebrow'] ) ) : ?>
						<p class="bi-dash-section__eyebrow"><?php echo esc_html( $funnel['eyebrow'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bi-dash-section__body-col">
					<h2 class="bi-dash-section__title"><?php echo esc_html( $funnel['h2'] ?? '' ); ?></h2>
					<?php if ( ! empty( $funnel['lead'] ) ) : ?>
						<div class="bi-dash-section__prose">
							<p><?php echo esc_html( $funnel['lead'] ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( ! empty( $funnel['diagram'] ) ) : ?>
				<figure class="bi-dash-diagram bi-dash-diagram--wide">
					<img src="<?php echo esc_url( $bi_img( $funnel['diagram'] ) ); ?>" alt="" loading="lazy" decoding="async">
				</figure>
			<?php endif; ?>
			<?php if ( ! empty( $funnel['items'] ) ) : ?>
				<div class="bi-dash-cards bi-dash-cards--5">
					<?php foreach ( $funnel['items'] as $item ) : ?>
						<article class="bi-dash-card">
							<?php if ( ! empty( $item['num'] ) ) : ?>
								<span class="bi-dash-card__num" aria-hidden="true"><?php echo esc_html( $item['num'] ); ?></span>
							<?php endif; ?>
							<h3 class="bi-dash-card__title"><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
							<p class="bi-dash-card__text"><?php echo esc_html( $item['text'] ?? '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $tabs ) : ?>
	<section class="bi-dash-section bi-dash-tabs">
		<div class="container">
			<div class="bi-dash-section__intro">
				<div class="bi-dash-section__label-col">
					<?php if ( ! empty( $tabs['eyebrow'] ) ) : ?>
						<p class="bi-dash-section__eyebrow"><?php echo esc_html( $tabs['eyebrow'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bi-dash-section__body-col">
					<h2 class="bi-dash-section__title"><?php echo esc_html( $tabs['h2'] ?? '' ); ?></h2>
					<?php if ( ! empty( $tabs['intro'] ) ) : ?>
						<div class="bi-dash-section__prose">
							<p><?php echo esc_html( $tabs['intro'] ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( ! empty( $tabs['items'] ) ) : ?>
				<div class="bi-dash-tabs__grid">
					<?php foreach ( $tabs['items'] as $tab ) : ?>
						<article class="bi-dash-tab">
							<?php if ( ! empty( $tab['icon'] ) ) : ?>
								<span class="bi-dash-tab__icon-wrap">
									<img class="bi-dash-tab__icon" src="<?php echo esc_url( $bi_icon( $tab['icon'] ) ); ?>" alt="" width="24" height="24" loading="lazy">
								</span>
							<?php endif; ?>
							<h3 class="bi-dash-tab__title"><?php echo esc_html( $tab['title'] ?? '' ); ?></h3>
							<p class="bi-dash-tab__text"><?php echo wp_kses_post( $tab['text'] ?? '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $proof ) : ?>
	<section class="bi-dash-section bi-dash-proof">
		<div class="container">
			<div class="bi-dash-section__intro">
				<div class="bi-dash-section__label-col">
					<?php if ( ! empty( $proof['eyebrow'] ) ) : ?>
						<p class="bi-dash-section__eyebrow"><?php echo esc_html( $proof['eyebrow'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="bi-dash-section__body-col">
					<h2 class="bi-dash-section__title"><?php echo esc_html( $proof['h2'] ?? '' ); ?></h2>
					<?php if ( ! empty( $proof['body'] ) ) : ?>
						<div class="bi-dash-section__prose">
							<?php
							$proof_paras = is_array( $proof['body'] ) ? $proof['body'] : array( $proof['body'] );
							foreach ( $proof_paras as $para ) :
								?>
								<p><?php echo esc_html( $para ); ?></p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $proof['chips'] ) ) : ?>
						<ul class="bi-dash-proof__chips">
							<?php foreach ( $proof['chips'] as $chip ) : ?>
								<li class="bi-dash-proof__chip"><?php echo esc_html( $chip ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<a href="#audit-form" class="btn-updated btn-updated--primary bi-dash-proof__cta" data-open-audit-form>
						<span class="btn-updated__dot" aria-hidden="true"></span>
						<span class="btn-updated__label"><?php echo esc_html( $proof['cta'] ?? 'Book a Free Audit' ); ?></span>
					</a>
					<?php if ( ! empty( $proof['case'] ) ) : $case = $proof['case']; ?>
						<aside class="bi-dash-case">
							<?php if ( ! empty( $case['image'] ) ) : ?>
								<div class="bi-dash-case__media">
									<img src="<?php echo esc_url( $bi_img( $case['image'] ) ); ?>" alt="" width="360" height="240" loading="lazy" decoding="async">
								</div>
							<?php endif; ?>
							<div class="bi-dash-case__copy">
								<?php if ( ! empty( $case['eyebrow'] ) ) : ?>
									<p class="bi-dash-case__eyebrow"><?php echo esc_html( $case['eyebrow'] ); ?></p>
								<?php endif; ?>
								<p class="bi-dash-case__stat"><?php echo esc_html( $case['stat'] ?? '' ); ?><?php if ( ! empty( $case['stat_inline'] ) ) : ?>
									<span class="bi-dash-case__stat-inline"><?php echo esc_html( $case['stat_inline'] ); ?></span>
								<?php endif; ?></p>
								<?php if ( ! empty( $case['stat_label'] ) ) : ?>
									<p class="bi-dash-case__stat-label"><?php echo esc_html( $case['stat_label'] ); ?></p>
								<?php endif; ?>
								<p class="bi-dash-case__text"><?php echo esc_html( $case['text'] ?? '' ); ?></p>
								<?php if ( ! empty( $case['link_url'] ) ) : ?>
									<a class="bi-dash-case__link" href="<?php echo esc_url( $bi_href( $case['link_url'] ) ); ?>">
										<?php echo esc_html( $case['link_label'] ?? 'Read the case study' ); ?>
									</a>
								<?php endif; ?>
							</div>
						</aside>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $faq && ! empty( $faq['items'] ) ) : ?>
	<section class="bi-dash-section bi-dash-faq" id="faq">
		<div class="container">
			<h2 class="bi-dash-section__title"><?php echo esc_html( $faq['h2'] ?? 'FAQs' ); ?></h2>
			<?php if ( ! empty( $faq['intro'] ) ) : ?>
				<p class="bi-dash-section__lead"><?php echo esc_html( $faq['intro'] ); ?></p>
			<?php endif; ?>
			<div class="bi-dash-faq__list">
				<?php
				$faq_open = isset( $faq['open_index'] ) ? (int) $faq['open_index'] : 0;
				foreach ( $faq['items'] as $i => $item ) :
					?>
					<details class="bi-dash-faq__item"<?php echo $faq_open === $i ? ' open' : ''; ?>>
						<summary>
							<span class="bi-dash-faq__q"><?php echo esc_html( $item['q'] ?? '' ); ?></span>
							<span class="bi-dash-faq__icon" aria-hidden="true">
								<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
							</span>
						</summary>
						<p><?php echo esc_html( $item['a'] ?? '' ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $close ) : ?>
	<section class="bi-dash-closing">
		<div class="container">
			<h2 class="bi-dash-closing__title"><?php echo esc_html( $close['h2'] ?? '' ); ?></h2>
			<?php if ( ! empty( $close['text'] ) ) : ?>
				<p class="bi-dash-closing__text"><?php echo esc_html( $close['text'] ); ?></p>
			<?php endif; ?>
			<a href="#audit-form" class="btn-updated btn-updated--primary" data-open-audit-form>
				<span class="btn-updated__dot" aria-hidden="true"></span>
				<span class="btn-updated__label"><?php echo esc_html( $close['cta'] ?? 'Book a Free Audit' ); ?></span>
			</a>
			<?php if ( ! empty( $close['note'] ) ) : ?>
				<p class="bi-dash-closing__note"><?php echo esc_html( $close['note'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>
</main>

<?php
get_footer();
