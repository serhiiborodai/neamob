<?php
/**
 * Static content for BI dashboard subpages.
 *
 * @package Neamob_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nav list for BI dashboard subpages.
 *
 * @return array<int, array{slug: string, nav_title: string, url: string}>
 */
function neamob_get_all_bi_dashboard_pages() {
	$theme_uri = get_template_directory_uri();
	$pages = array(
		array(
			'slug'      => 'ecommerce-analytics-dashboards',
			'nav_title' => 'E-commerce Reports',
			'text'      => 'Revenue, ROAS and profit in one view.',
			'icon'      => $theme_uri . '/assets/icons/redesign/bi-nav-ecommerce.svg',
		),
		array(
			'slug'      => 'lead-generation-dashboard',
			'nav_title' => 'Lead Generation Reports',
			'text'      => 'Track every lead to revenue.',
			'icon'      => $theme_uri . '/assets/icons/redesign/bi-nav-lead.svg',
		),
		array(
			'slug'      => 'core-app-dashboards',
			'nav_title' => 'Mobile/Web App Reports',
			'text'      => 'See which users stay and pay.',
			'icon'      => $theme_uri . '/assets/icons/redesign/bi-nav-apps.svg',
		),
	);

	foreach ( $pages as &$page ) {
		$page['url'] = home_url( '/' . $page['slug'] . '/' );
		$content     = neamob_get_bi_dashboard_content( $page['slug'] );
		if ( $content && ! empty( $content['nav_title'] ) ) {
			$page['nav_title'] = $content['nav_title'];
		}
	}
	unset( $page );

	return $pages;
}

/**
 * Page content by slug (defaults to current post).
 *
 * @param string|null $slug Post slug.
 * @return array<string, mixed>|null
 */
function neamob_get_bi_dashboard_content( $slug = null ) {
	if ( null === $slug ) {
		$post = get_post();
		if ( ! $post ) {
			return null;
		}
		$slug = get_post_field( 'post_name', $post );
	}

	$all = neamob_bi_dashboard_content_registry();
	if ( ! isset( $all[ $slug ] ) ) {
		return null;
	}

	$post_id = 0;
	$current = get_post();
	if ( $current && get_post_field( 'post_name', $current ) === $slug ) {
		$post_id = (int) $current->ID;
	} else {
		$page = get_page_by_path( $slug );
		$post_id = $page ? (int) $page->ID : 0;
	}

	if ( $post_id && function_exists( 'neamob_bi_dashboard_apply_cms' ) ) {
		return neamob_bi_dashboard_apply_cms( $all[ $slug ], $post_id );
	}

	return $all[ $slug ];
}

/**
 * @return array<string, array<string, mixed>>
 */
function neamob_bi_dashboard_content_registry() {
	static $content = null;

	if ( null !== $content ) {
		return $content;
	}

	$content = array(
		'ecommerce-analytics-dashboards' => array(
			'slug'       => 'ecommerce-analytics-dashboards',
			'nav_title'  => 'E-commerce Reports',
			'breadcrumb' => 'e-commerce',
			'seo'        => array(
				'title'          => 'E-commerce Analytics Dashboards - Neamob',
				'description'    => 'Neamob builds e-commerce analytics dashboard - reports and tabs.',
				'focus_keyword'  => 'e-commerce analytics dashboards',
			),
			'hero'       => array(
				'h1'            => 'E-commerce analytics dashboards for every platform',
				'h1_html'       => 'E-commerce analytics dashboards for <em>every</em> platform',
				'text'          => 'Shopify, GA4, Amazon, Meta, Google and TikTok in one view. We build e-commerce analytics dashboards and reports that turn revenue, ROAS and profit into insights you can trust, and answer the questions your team asks.',
				'primary_cta'   => 'Book a Free Audit',
				'secondary_cta' => 'See how it works',
				'secondary_href' => 'https://datastudio.google.com/reporting/1255ae08-4427-4632-82ee-05a454918c2f/page/p_fma3vrvyjd',
				'hero_image'    => 'ecommerce-hero-dashboard.png',
				'hero_image_alt' => 'Blended view in Neamob\'s e-commerce analytics dashboards showing ROAS, CAC and profit',
			),
			'intro'      => array(
				'chips'     => array( 'Shopify', 'Amazon', 'GA4', 'Meta Ads', 'Google Ads', 'TikTok Ads', 'Looker Studio' ),
				'text_html' => 'Built by our <a href="/services/data-analytics-insights/">data analytics and insights</a> team, it\'s the same e-commerce analytics engine we use to grow our clients\' stores.',
			),
			'overview'   => array(
				'eyebrow'    => 'Overview',
				'h2'         => 'What an e-commerce analytics dashboard is for',
				'paragraphs' => array(
					'An e-commerce analytics dashboard is one live view of the numbers that show whether your store is growing profitably: revenue, ROAS, CAC and profit from your store, marketplace and ad data.',
					'Without it, Shopify and Amazon brands running paid media copy data from six platforms into spreadsheets every week. The same sale gets counted twice, and the report lands after the week is over.',
					'We build our dashboards to replace that routine, with three goals in mind:',
				),
				'items'      => array(
					array(
						'num'   => '01',
						'title' => 'One set of numbers',
						'text'  => 'Orders are matched with sessions and every sale is counted once, so your whole team works from the same figures. Meta, Google and TikTok stop claiming the same sale.',
					),
					array(
						'num'   => '02',
						'title' => 'Profit, not just revenue',
						'text'  => 'Blended ROAS, CPP, AOV, CAC, first-time buyer ROAS and profit after ad spend sit side by side, so you see which channels, markets and products actually make money. Item and country tabs then show where to push next and what to forecast.',
					),
					array(
						'num'   => '03',
						'title' => 'Faster budget decisions',
						'text'  => 'Data flows in automatically, and month-to-date pacing shows where the month will land while there\'s still time to act. You can shift budget before it\'s spent, not after.',
					),
				),
			),
			'problem'    => array(
				'eyebrow' => 'The problem',
				'h2'      => 'Why e-commerce reporting keeps breaking down',
				'lead'    => 'Every platform grades its own homework. Revenue gets counted twice, e-commerce reporting lives in spreadsheets, and by the time the numbers line up, the week is over.',
				'items'   => array(
					array(
						'num'   => '01',
						'title' => 'Double-counted revenue',
						'text'  => 'Meta, Google and TikTok all claim the same sale.',
					),
					array(
						'num'   => '02',
						'title' => 'Manual exports',
						'text'  => 'Hours lost copying numbers between tabs.',
					),
					array(
						'num'   => '03',
						'title' => 'Decisions made too late',
						'text'  => 'By the time the report lands, the budget is spent.',
					),
				),
			),
			'how'        => array(
				'eyebrow'   => 'How it works',
				'h2'        => 'How we build your e-commerce analytics dashboards',
				'id'        => 'how-it-works',
				'steps'     => array(
					array(
						'num'   => '01',
						'title' => 'Connect',
						'text'  => 'APIs pull raw data from your store, marketplaces and ad accounts.',
						'image' => 'ecommerce-how-01.png',
					),
					array(
						'num'   => '02',
						'title' => 'Process',
						'text'  => 'SQL and Python run the ecommerce data analytics on our secure servers.',
						'image' => 'ecommerce-how-02.png',
					),
					array(
						'num'   => '03',
						'title' => 'Visualize',
						'text'  => 'Looker Studio turns it into views your whole team can read in seconds.',
						'image' => 'ecommerce-how-03.png',
					),
				),
				'note_html' => 'Part of our <a href="/business-intelligence/">business intelligence</a> offer: e-commerce business intelligence where every click has a cost.',
			),
			'attribution' => array(
				'eyebrow'  => 'Attribution',
				'h2'       => 'E-commerce attribution you can trust',
				'lead'     => 'E-commerce attribution is where most numbers go wrong. Our blending layer matches Shopify orders with GA4 sessions, turning a basic Shopify analytics dashboard into one you can budget on.',
				'flow'     => array(
					'in'  => array(
						'label' => 'Shopify order',
						'tag'   => 'IN',
					),
					'if'  => array(
						'label' => 'GA4 saw a paid click?',
						'tag'   => 'IF',
					),
					'out' => array(
						'label' => 'Each sale counted once',
						'tag'   => 'OUT',
					),
				),
				'rules'    => array(
					array(
						'tag'   => 'Rule 1',
						'title' => 'GA4 paid override',
						'text'  => 'If GA4 sees a paid click, its UTMs win. Your ads get the credit.',
					),
					array(
						'tag'   => 'Rule 2',
						'title' => 'Shopify fallback',
						'text'  => 'Every other order uses Shopify\'s own attribution, last session first.',
					),
				),
				'diagram'  => null,
			),
			'tabs'       => array(
				'eyebrow' => 'Inside the dashboard',
				'h2'      => 'What\'s inside our e-commerce dashboard, tab by tab',
				'intro'   => 'Every e-commerce analytics dashboard starts from a proven core, then adapts to your business.',
				'items'   => array(
					array(
						'title' => 'Blended',
						'text'  => 'An e-commerce metrics dashboard for the big picture: ROAS, CPP, AOV, CAC, FTB-ROAS and profit after ad spend.',
						'icon'  => 'tab-blended.svg',
					),
					array(
						'title' => 'Channel breakdown',
						'text'  => 'Your e-commerce dashboards side by side, platform-reported vs. last-click.',
						'icon'  => 'tab-channel.svg',
					),
					array(
						'title' => 'Country breakdown',
						'text'  => 'Spot the markets quietly outperforming.',
						'icon'  => 'tab-country.svg',
					),
					array(
						'title' => 'Item breakdown',
						'text'  => 'A product performance dashboard that powers ecommerce forecasting.',
						'icon'  => 'tab-item.svg',
					),
					array(
						'title' => 'Campaign drill-down',
						'text'  => 'Meta, Google and TikTok down to the creative, the same view our <a href="/services/media-campaigns/">paid media management</a> team uses.',
						'icon'  => 'tab-campaign.svg',
					),
					array(
						'title' => 'KPIs and pacing',
						'text'  => 'Your e-commerce KPI dashboard, with MTD progress and a projected end-of-month result.',
						'icon'  => 'tab-kpi.svg',
					),
					array(
						'title' => 'Weekly summary',
						'text'  => 'What happened, what changed, what\'s next.',
						'icon'  => 'tab-summary.svg',
					),
				),
			),
			'proof'      => array(
				'eyebrow' => 'Custom vs. subscription',
				'h2'      => 'Built for you, not for everyone',
				'body'    => 'When you sign up for an e-commerce analytics platform, you get the metrics and attribution rules its developers chose for thousands of other stores. We build a custom e-commerce analytics dashboard around the tools you already use, your product margins, and the KPIs your team reports on. That way, e-commerce performance analytics reflect how your store actually makes money.',
				'cta'     => 'Book a Free Audit',
				'chips'   => array(),
				'case'    => array(
					'eyebrow'     => 'Case study / Sensibo',
					'stat'        => '3.4x',
					'stat_inline' => 'profit in the first year',
					'text'        => 'E-commerce analytics everyone trusted meant faster budget moves and less wasted spend.',
					'link_label' => 'Read the case study',
					'link_url'   => '/case-study/scaling-sensibos-smart-home-business-35-profit-growth-through-performance-marketing/',
					'image'      => 'ecommerce-case.png',
				),
			),
			'faq'        => array(
				'h2'         => 'FAQs',
				'intro'      => 'Got more questions? Reach out to us. We\'re always here to help!',
				'open_index' => 1,
				'items'      => array(
					array(
						'q' => 'What is an e-commerce analytics dashboard?',
						'a' => 'An e-commerce analytics dashboard brings your store, marketplace and ad data into one live view of revenue, ROAS, CAC and profit.',
					),
					array(
						'q' => 'Which metrics should an e-commerce KPI dashboard track?',
						'a' => 'Blended ROAS, CPP, AOV, CAC and profit after marketing. Add first-time buyer ROAS if you\'re scaling acquisition.',
					),
					array(
						'q' => 'Can you combine Shopify, Amazon and GA4?',
						'a' => 'Yes. Your e-commerce analytics dashboard reconciles orders and sessions, so each sale counts once.',
					),
					array(
						'q' => 'Who is it for?',
						'a' => 'Shopify and Amazon brands running paid media on Meta, Google or TikTok.',
					),
				),
			),
			'closing'    => array(
				'h2'   => 'Ready to see your numbers clearly?',
				'text' => 'Our e-commerce analytics consulting starts with your data, not a template. Book a free audit and see what e-commerce analytics dashboards built around your business can reveal.',
				'cta'  => 'Book a Free Audit',
				'note' => 'We reply within 48 hours.',
			),
		),
		'lead-generation-dashboard'      => array(
			'slug'       => 'lead-generation-dashboard',
			'nav_title'  => 'Lead Generation Reports',
			'breadcrumb' => 'lead generation',
			'seo'        => array(
				'title'          => 'Lead Generation Dashboard for Calls, Forms & CRM - Neamob',
				'description'    => 'Know your real cost per qualified lead. No duplicates, sales-rated quality, CRM-verified sales. Up to 94% lower cost per MQL. Book a free audit.',
				'focus_keyword'  => 'lead generation dashboard',
			),
			'hero'       => array(
				'h1'            => 'Lead generation dashboard that tracks every lead to revenue',
				'h1_html'       => 'Lead generation dashboard that tracks <em>every</em> lead to revenue',
				'text'          => 'Calls, forms and CRM stages in one view. Our lead generation dashboard follows every lead from ad click to paying customer, so you know which spend brings revenue.',
				'primary_cta'   => 'Book a Free Audit',
				'secondary_cta' => 'See how it works',
				'secondary_href' => 'https://datastudio.google.com/reporting/420ab387-3c75-4ad2-b52c-a245ec6e65fc/page/p_fma3vrvyjd',
				'hero_image'    => 'lead-hero.png',
				'hero_image_alt' => 'Lead generation dashboard showing calls, forms, cost per lead and qualified leads by channel',
			),
			'intro'      => array(
				'chips'     => array( 'Google Ads', 'Facebook', 'TikTok', 'Bing', 'CallTrackingMetrics', 'Salesforce', 'Looker Studio' ),
				'text_html' => 'Built by our <a href="/services/data-analytics-insights/">data analytics and insights</a> team, our lead tracking follows every lead from ad click to call, form and customer.',
			),
			'overview'   => array(
				'eyebrow'    => 'Overview',
				'h2'         => 'What a lead generation dashboard is for',
				'paragraphs' => array(
					'A lead generation dashboard is one view of every lead your ads bring in, from the first click to a paying customer. It joins ad spend, calls, forms and CRM stages, so cost per lead, qualified leads and customers sit side by side.',
					'Without it, marketing reports leads and sales reports customers, and nobody can connect the two. Ad platforms count every form as a win, the same person shows up as three leads, and the budget keeps following volume instead of quality.',
					'We build our dashboards to close that gap, with three goals in mind:',
				),
				'items'      => array(
					array(
						'num'   => '01',
						'title' => 'Quality, not just volume',
						'text'  => 'Your sales team\'s 0 to 5 star scores and MQL and SQL stages flow back into the dashboard, so you can see which campaigns bring leads worth calling.',
					),
					array(
						'num'   => '02',
						'title' => 'One lead, counted once',
						'text'  => 'Calls and forms are matched to a single person and their real touchpoint, so duplicates disappear and every platform gets credit only for the leads it actually brought.',
					),
					array(
						'num'   => '03',
						'title' => 'Budget that follows customers',
						'text'  => 'Cost per unique lead, cost per qualified lead and cost per customer sit next to each other, so spend moves toward the channels that close.',
					),
				),
			),
			'problem'    => array(
				'eyebrow' => 'The problem',
				'h2'      => 'More leads isn\'t the same as more customers',
				'lead'    => 'Ad platforms count every form as a win. Calls, forms and sales notes live in different tools, and by the time a monthly lead generation report lands, the budget has already moved.',
				'items'   => array(
					array(
						'num'   => '01',
						'title' => 'Duplicate leads',
						'text'  => 'One person calls twice and fills a form: three leads on paper.',
					),
					array(
						'num'   => '02',
						'title' => 'No quality signal',
						'text'  => 'Sales knows which leads were good. Your ads don\'t.',
					),
					array(
						'num'   => '03',
						'title' => 'Reports arrive too late',
						'text'  => 'Last month\'s numbers can\'t move this week\'s budget.',
					),
				),
			),
			'how'        => array(
				'eyebrow'   => 'How it works',
				'h2'        => 'How we build your lead generation dashboard',
				'id'        => 'how-it-works',
				'steps'     => array(
					array(
						'num'   => '01',
						'title' => 'Connect',
						'text'  => 'Lead tracking joins your ad platforms with CallTrackingMetrics and your CRM: Salesforce, HubSpot, BMBY, Motion or whatever your team uses.',
						'image' => 'lead-how-01.png',
					),
					array(
						'num'   => '02',
						'title' => 'Process',
						'text'  => 'SQL and Python remove duplicates, apply your sales team\'s 0 to 5 star lead quality score and move leads through MQL and SQL stages.',
						'image' => 'lead-how-02.png',
					),
					array(
						'num'   => '03',
						'title' => 'Visualize',
						'text'  => 'Looker Studio turns it into views your marketing and sales teams both read the same way.',
						'image' => 'lead-how-03.png',
					),
				),
				'note_html' => 'Part of our <a href="/business-intelligence/">business intelligence</a> offer: all our lead generation dashboards run on our own secure servers.',
			),
			'attribution' => array(
				'eyebrow'  => 'Attribution',
				'h2'       => 'Lead attribution you can trust',
				'lead'     => 'Every platform reports its own leads. We match each call and form to its touchpoint with CTM last-click data, so lead attribution shows who actually brought the lead.',
				'rules'    => array(),
				'diagram'  => null,
				'pair'     => array(
					'mode'  => 'vs',
					'left'  => array(
						'tag'    => 'Platform-reported',
						'tone'   => 'muted',
						'title'  => 'What the ad platform claims',
						'text'   => 'Leads, conversions and cost as Google, Facebook, TikTok or Bing count them.',
						'bars'   => array(
							array( 'label' => 'Google', 'grey' => 96, 'blue' => 0 ),
							array( 'label' => 'Facebook', 'grey' => 88, 'blue' => 0 ),
							array( 'label' => 'TikTok', 'grey' => 80, 'blue' => 0 ),
							array( 'label' => 'Bing', 'grey' => 68, 'blue' => 0 ),
						),
						'legend' => array(
							array( 'tone' => 'grey', 'label' => 'Leads each platform claims' ),
						),
					),
					'right' => array(
						'tag'    => 'CTM last-click',
						'tone'   => 'accent',
						'title'  => 'What really happened',
						'text'   => 'The same metrics, re-attributed from real calls and forms, side by side with the platform view.',
						'bars'   => array(
							array( 'label' => 'Google', 'grey' => 96, 'blue' => 70 ),
							array( 'label' => 'Facebook', 'grey' => 88, 'blue' => 52 ),
							array( 'label' => 'TikTok', 'grey' => 80, 'blue' => 38 ),
							array( 'label' => 'Bing', 'grey' => 68, 'blue' => 56 ),
						),
						'legend' => array(
							array( 'tone' => 'blue', 'label' => 'Leads confirmed by CTM' ),
							array( 'tone' => 'grey', 'label' => 'Platform claim' ),
						),
					),
				),
			),
			'funnel'     => array(
				'eyebrow' => 'The funnel',
				'h2'      => 'Lead generation metrics beyond lead count',
				'lead'    => 'The Blended tab works as a marketing funnel dashboard: from sessions to unique leads, qualified leads and customers, with the cost at every step.',
				'diagram' => 'lead-funnel.png',
				'items'   => array(
					array(
						'num'   => 'Step 1',
						'title' => 'Sessions',
						'text'  => 'GA4 sessions and users',
					),
					array(
						'num'   => 'Step 2',
						'title' => 'Unique leads',
						'text'  => 'Each person once. CPuL',
					),
					array(
						'num'   => 'Step 3',
						'title' => 'Qualified leads',
						'text'  => 'Meets your bar. CP-Q',
					),
					array(
						'num'   => 'Step 4',
						'title' => '4–5 star leads',
						'text'  => 'Most likely to convert',
					),
					array(
						'num'   => 'Step 5',
						'title' => 'Customers',
						'text'  => 'Paying clients. CPA',
					),
				),
			),
			'tabs'       => array(
				'eyebrow' => 'Inside the dashboard',
				'h2'      => 'Your lead generation dashboard, tab by tab',
				'intro'   => 'All our lead generation dashboards share one data layer, then adapt to how your team sells.',
				'items'   => array(
					array(
						'title' => 'Breakdowns',
						'text'  => 'Channel, landing page, location and device side by side, plus month-over-month by state.',
						'icon'  => 'tab-channel.svg',
					),
					array(
						'title' => 'Blended',
						'text'  => 'Spend, leads, CPL and qualified leads for every platform, plus blended totals: a marketing KPI dashboard for the whole account.',
						'icon'  => 'tab-blended.svg',
					),
					array(
						'title' => 'Organic',
						'text'  => 'Google Business Profile, organic search and direct: the leads you don\'t pay per click for.',
						'icon'  => 'tab-summary.svg',
					),
					array(
						'title' => 'Sales',
						'text'  => 'A sales pipeline dashboard with days to qualify, days to convert and calls to convert.',
						'icon'  => 'tab-kpi.svg',
					),
					array(
						'title' => 'Hours and weekdays',
						'text'  => 'Lead conversion rate by hour and day (customers / unique leads), so ads and sales cover the best times.',
						'icon'  => 'tab-item.svg',
					),
					array(
						'title' => 'Cohorts',
						'text'  => 'Compare D0 and D7 performance by the day, week or month leads first arrived.',
						'icon'  => 'tab-country.svg',
					),
					array(
						'title' => 'Platforms and snapshots',
						'text'  => 'Google, Facebook, TikTok, Bing and Acuity, down to campaign, keyword and creative.',
						'icon'  => 'tab-campaign.svg',
					),
					array(
						'title' => 'Quality trend',
						'text'  => 'See how lead quality, qualification rate and customer conversion move week over week.',
						'icon'  => 'tab-kpi.svg',
					),
					array(
						'title' => 'Google pacing',
						'text'  => 'Every location on budget, with projected month-end spend and the daily spend needed to hit goal.',
						'icon'  => 'tab-summary.svg',
					),
				),
			),
			'proof'      => array(
				'eyebrow' => 'Who it\'s for',
				'h2'      => 'Built for businesses that sell by phone and form',
				'body'    => 'Our lead generation dashboards work for any team that turns calls, forms and appointments into customers.',
				'cta'     => 'Book a Free Audit',
				'chips'   => array(
					'Healthcare and treatment centers',
					'Real estate developers',
					'Construction and home services',
					'Multi-location businesses',
				),
				'case'    => array(
					'eyebrow'     => 'Case study / Canadian Centre for Addictions',
					'stat'        => '+468%',
					'stat_label'  => 'monthly qualified leads',
					'text'        => 'Tracking qualified leads, not raw leads, changed where the budget went.',
					'link_label'  => 'Read the case study',
					'link_url'    => '/case-study/driving-qualified-leads-for-canadian-centre-for-addictions-through-strategic-digital-marketing/',
					'image'       => 'lead-case.png',
				),
			),
			'faq'        => array(
				'h2'         => 'FAQs',
				'intro'      => 'Got more questions? Reach out to us. We\'re always here to help!',
				'open_index' => 1,
				'items'      => array(
					array(
						'q' => 'What is a lead generation dashboard ?',
						'a' => 'A lead generation dashboard joins ad spend, calls, forms and CRM data, so you see cost per lead, qualified leads and customers in one place.',
					),
					array(
						'q' => 'Which metrics matter most?',
						'a' => 'The lead generation metrics that matter are cost per unique lead, cost per qualified lead, qualification rate and cost per customer.',
					),
					array(
						'q' => 'Can you connect our call tracking and CRM?',
						'a' => 'Yes. CallTrackingMetrics, Salesforce, HubSpot, BMBY, Motion or the tool your team already uses.',
					),
					array(
						'q' => 'How do you know which leads are good?',
						'a' => 'Your sales team rates each lead from 0 to 5 stars. Those scores flow back into the dashboard and into how we spend.',
					),
				),
			),
			'closing'    => array(
				'h2'   => 'Ready to see which spend brings customers?',
				'text' => 'Book a free audit and we\'ll show you what a lead generation dashboard built around your pipeline can reveal.',
				'cta'  => 'Book a Free Audit',
				'note' => 'We reply within 48 hours.',
			),
		),
		'core-app-dashboards'          => array(
			'slug'       => 'core-app-dashboards',
			'nav_title'  => 'Mobile/Web App Reports',
			'breadcrumb' => 'mobile and web apps',
			'seo'        => array(
				'title'          => 'Application Analytics Dashboards - Mobile & Web App Growth - Neamob',
				'description'    => 'App dashboards that join Meta, Google, Apple Search Ads and TikTok spend with AppsFlyer installs, retention and subscriptions. Book a free audit.',
				'focus_keyword'  => 'app dashboards / app dashboard',
			),
			'hero'       => array(
				'h1'            => 'Mobile and web apps dashboards',
				'h1_html'       => 'Mobile and web<br>apps dashboards',
				'text'          => 'App dashboards for mobile/web app analytics that follow every user from ad click to install, retention and first payment. Meta, Google, Apple Search Ads, TikTok and X spend, joined with AppsFlyer.',
				'primary_cta'   => 'Book a Free Audit',
				'secondary_cta' => 'See how it works',
				'secondary_href' => 'https://datastudio.google.com/reporting/a6aec0e2-3411-4025-bf29-610727eb4d48/page/p_6e6kajxs5d',
				'hero_image'    => 'apps-hero.png',
				'hero_image_alt' => 'App dashboards showing CPI, retention and subscriptions by channel for an iOS and Android app',
			),
			'intro'      => array(
				'chips'     => array( 'Meta', 'Google Ads', 'Apple Search Ads', 'TikTok', 'X', 'AppsFlyer', 'Looker Studio' ),
				'text_html' => 'Built by our <a href="/services/data-analytics-insights/">data analytics and insights</a> team, our app analytics and reporting joins every ad platform with AppsFlyer, so installs, retention and revenue speak the same language.',
			),
			'overview'   => array(
				'eyebrow'    => 'Overview',
				'h2'         => 'What mobile and web app dashboards are for',
				'paragraphs' => array(
					'An app dashboard is one view of how your paid users behave after the ad: installs, retention, subscriptions and revenue, joined with the spend that brought them and split by iOS, Android and web. For web apps, a sign-up takes the place of the install.',
					'Without it, every ad platform reports its own installs, AppsFlyer holds what users do next, and the two rarely meet. Reinstalls inflate the numbers, subscriptions land on the wrong day, and budgets follow cheap installs instead of users who stay.',
					'We build our dashboards to connect the install to what comes after, with three goals in mind:',
				),
				'items'      => array(
					array(
						'num'   => '01',
						'title' => 'One user, counted once',
						'text'  => 'Platform installs sit next to AppsFlyer installs, reinstalls are removed, and AppsFlyer sets the CPI, so every channel is judged on real users.',
					),
					array(
						'num'   => '02',
						'title' => 'Retention, not just installs',
						'text'  => 'D1, D3 and D7 retention and key-event cohorts show which channels bring users who come back, not just users who download.',
					),
					array(
						'num'   => '03',
						'title' => 'Revenue tied to spend',
						'text'  => 'Subscriptions and trials count on the install day, so D7 ROAS and CAC point to the campaigns that actually pay back.',
					),
				),
			),
			'problem'    => array(
				'eyebrow' => 'The problem',
				'h2'      => 'An install only buys a chance',
				'lead'    => 'Ad platforms report their own installs, AppsFlyer sees what users do next, and most digital product dashboards stop at the install count. Growth depends on what happens after.',
				'items'   => array(
					array(
						'num'   => '01',
						'title' => 'Inflated installs',
						'text'  => 'Platforms and reinstalls count the same user twice.',
					),
					array(
						'num'   => '02',
						'title' => 'Revenue on the wrong day',
						'text'  => 'Subscriptions aren\'t tied back to the spend that won them.',
					),
					array(
						'num'   => '03',
						'title' => 'No view past day 0',
						'text'  => 'You see the install, not whether the user came back.',
					),
				),
			),
			'how'        => array(
				'eyebrow'   => 'How it works',
				'h2'        => 'Application analytics dashboards built on your data',
				'id'        => 'how-it-works',
				'steps'     => array(
					array(
						'num'   => '01',
						'title' => 'Connect',
						'text'  => 'APIs pull Meta, Google Ads, Apple Search Ads, TikTok, X and AppsFlyer data into our PostgreSQL servers: digital product application analytics with one source of truth.',
						'image' => 'apps-how-01.png',
					),
					array(
						'num'   => '02',
						'title' => 'Process',
						'text'  => 'SQL and Python de-duplicate users, build retention cohorts and attribute every in-app event to the channel that brought the user.',
						'image' => 'apps-how-02.png',
					),
					array(
						'num'   => '03',
						'title' => 'Visualize',
						'text'  => 'Looker Studio turns it into views split by iOS, Android and web, by day, week or month.',
						'image' => 'apps-how-03.png',
					),
				),
				'note_html' => 'Part of our <a href="/business-intelligence/">business intelligence</a> offer.',
			),
			'attribution' => array(
				'eyebrow'  => 'Source of truth',
				'h2'       => 'Mobile app attribution you can trust',
				'lead'     => 'Every AppsFlyer media source maps to one dashboard channel, from Facebook and Apple Search Ads to Organic. That keeps mobile app analytics honest: platform installs sit next to AppsFlyer installs, and AppsFlyer sets the CPI.',
				'rules'    => array(),
				'diagram'  => null,
				'pair'     => array(
					'mode'  => 'plus',
					'left'  => array(
						'tag'   => 'Ad platform APIs',
						'tone'  => 'muted',
						'title' => 'Spend, impressions, clicks',
						'text'  => 'From Meta, Google Ads, Apple Search Ads, TikTok and X.',
					),
					'right' => array(
						'tag'   => 'AppsFlyer',
						'tone'  => 'accent',
						'title' => 'Installs, retention, revenue',
						'text'  => 'Every in-app event joined to the user\'s first install, per user and platform.',
					),
				),
			),
			'data_rules' => array(
				'eyebrow'  => 'Data rules',
				'h2'      => 'The rules behind the numbers',
				'lead'    => 'Clean app analytics depends on a few strict rules, applied the same way every day.',
				'diagram' => 'apps-rules-diagram.png',
				'rules'   => array(
					array(
						'tag'   => '',
						'title' => 'Today is excluded',
						'text'  => 'An incomplete day never skews the numbers.',
					),
					array(
						'tag'   => '',
						'title' => 'One user, one install',
						'text'  => 'Reinstalls don\'t inflate installs or retention.',
					),
					array(
						'tag'   => '',
						'title' => 'Cohorts need time',
						'text'  => 'D7 retention shows only once a cohort is 8 days old.',
					),
					array(
						'tag'   => '',
						'title' => 'Install date first',
						'text'  => 'Subscriptions count on the install day, tied to the spend that won them.',
					),
				),
			),
			'tabs'       => array(
				'eyebrow' => 'Inside the dashboard',
				'h2'      => 'App dashboards for growth analytics, tab by tab',
				'intro'   => 'Every app dashboard starts from the same analytics core, then adapts to how your app earns.',
				'items'   => array(
					array(
						'title' => 'Blended',
						'text'  => 'Spend, AppsFlyer installs and revenue for iOS, Android and web, with CPI, CAC and D7 ROAS.',
						'icon'  => 'tab-blended.svg',
					),
					array(
						'title' => 'Engagement funnel',
						'text'  => 'Key actions, notifications, usage habits and D1, D3 and D7 mobile app retention.',
						'icon'  => 'tab-kpi.svg',
					),
					array(
						'title' => 'Channel breakdown',
						'text'  => 'Facebook, Apple Search Ads, Google, TikTok, X, Affiliate and Organic side by side.',
						'icon'  => 'tab-channel.svg',
					),
					array(
						'title' => 'Country breakdown',
						'text'  => 'Where installs are cheap, where users stay and where they pay.',
						'icon'  => 'tab-country.svg',
					),
					array(
						'title' => 'Subscriptions',
						'text'  => 'Plans, trials, trial-to-paid rate, renewals and revenue at D0, D7 and D30.',
						'icon'  => 'tab-item.svg',
					),
					array(
						'title' => 'Cohorts',
						'text'  => 'Retention and key-event cohorts by install day, plus how fast new users find value.',
						'icon'  => 'tab-summary.svg',
					),
					array(
						'title' => 'Platforms and snapshots',
						'text'  => 'Mobile and web app metrics like CTR, CPC, CPM, CPI and click-to-install rate, down to campaign, keyword and creative.',
						'icon'  => 'tab-campaign.svg',
					),
					array(
						'title' => 'KPIs',
						'text'  => 'Spend, installs and CPI against goal, with month-end projections.',
						'icon'  => 'tab-kpi.svg',
					),
					array(
						'title' => 'Weekly executive summary',
						'text'  => 'App performance analytics by platform, week over week, with what we changed and what\'s next.',
						'icon'  => 'tab-summary.svg',
					),
				),
			),
			'proof'      => array(
				'eyebrow' => 'Who it\'s for',
				'h2'      => 'Built for apps that grow on paid users',
				'body'    => array(
					'Our digital product analytics serves subscription apps on iOS, Android and web that buy users on Meta, Google Ads, Apple Search Ads, TikTok and X.',
					'For web apps with sign-ups and paid plans, web app analytics works the same way: the same digital product dashboards, with a sign-up in place of the install.',
				),
				'cta'     => 'Book a Free Audit',
				'chips'   => array(
					'Subscription mobile apps',
					'Web apps with paid plans',
					'iOS, Android and web',
				),
				'case'    => array(
					'eyebrow'     => 'Case study / RecApp',
					'stat'        => '+194%',
					'stat_label'  => 'monthly installs',
					'text'        => 'App analytics that followed users past the install showed which channels to scale.',
					'link_label'  => 'Read the case study',
					'link_url'    => '/case-study/recapp-app-promotion-from-zero/',
					'image'       => 'apps-case.png',
				),
			),
			'faq'        => array(
				'h2'         => 'FAQs',
				'intro'      => 'Got more questions? Reach out to us. We\'re always here to help!',
				'open_index' => 1,
				'items'      => array(
					array(
						'q' => 'What are app dashboards for growth analytics?',
						'a' => 'App dashboards join ad spend with AppsFlyer installs, retention, subscriptions and revenue, so you see which channel brings users who stay and pay.',
					),
					array(
						'q' => 'Can application analytics dashboards cover iOS, Android and web together?',
						'a' => 'Yes. Every metric splits by platform, and the Blended tab adds them up.',
					),
					array(
						'q' => 'What\'s the difference between app analytics and product analytics?',
						'a' => 'Ours follows users from the ad that brought them to the revenue they generate. A product analytics dashboard looks at how people use features inside a digital product. We focus on the first and connect it to the second.',
					),
					array(
						'q' => 'Which tools do you connect?',
						'a' => 'Meta, Google Ads, Apple Search Ads, TikTok, X and AppsFlyer, plus any other source your app relies on.',
					),
				),
			),
			'closing'    => array(
				'h2'   => 'Ready to see which users stay and pay?',
				'text' => 'Book a free audit and see what app dashboards built on your analytics can reveal.',
				'cta'  => 'Book a Free Audit',
				'note' => 'We reply within 48 hours.',
			),
		),
	);

	return $content;
}
