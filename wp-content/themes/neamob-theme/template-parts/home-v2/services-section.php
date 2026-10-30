<?php
/**
 * Homepage redesign: Our services (SEO copy + capabilities).
 *
 * Desktop: left aside (label + audit CTA) | right (statement + rows)
 * Mobile: stacked lead → rows → dark audit card → capabilities
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

$theme_uri = get_template_directory_uri();
$arrow_src = $theme_uri . '/assets/icons/redesign/arrow-up-right.svg';

$services = [
    [
        'slug'  => 'creative-design',
        'title' => 'Creative & Design',
        'text'  => 'Ad creatives for social media, display and video campaigns, along with landing pages and brand identity design. We test and refine creative concepts using A/B testing and performance data.',
        'num'   => '01',
    ],
    [
        'slug'  => 'media-campaigns',
        'title' => 'Media & Campaigns',
        'text'  => 'Paid search, paid social, programmatic and retargeting across Google, Meta, TikTok, LinkedIn and Amazon, with bids, budgets and creative optimized daily.',
        'num'   => '02',
    ],
    [
        'slug'  => 'data-analytics-insights',
        'title' => 'Data Analytics & Insights',
        'text'  => 'Bring all your marketing data together in one place with automated Looker Studio dashboards, attribution modeling and customer analysis to understand what drives revenue.',
        'num'   => '03',
    ],
    [
        'slug'  => 'growth-strategy-planning',
        'title' => 'Growth Strategy & Planning',
        'text'  => 'Data-driven growth plans that align channel selection, budget allocation, LTV:CAC targets, forecasting and campaign launches to support sustainable growth.',
        'num'   => '04',
    ],
];

$capabilities = [
    'Expertise' => [
        'Paid social',
        'Paid search and Shopping',
        'Performance Max',
        'Programmatic and retargeting',
        'Email marketing automation',
        'App user acquisition',
        'Lead generation',
    ],
    'Reporting' => [
        'Creative performance reports',
        'LTV:CAC tracking',
        'Looker Studio dashboards',
        'Attribution and MMM',
        'Incrementality testing',
        'Pacing and forecasting',
        'Profitability reporting',
    ],
    'Industries' => [
        ['label' => 'B2B', 'url' => ''],
        ['label' => 'Healthcare', 'url' => home_url('/case-study/driving-qualified-leads-for-canadian-centre-for-addictions-through-strategic-digital-marketing/')],
        ['label' => 'Real estate', 'url' => home_url('/case-study/ilouz-group-bi-driven-media-system/')],
        ['label' => 'Construction and remodeling', 'url' => home_url('/case-study/ndc-full-funnel-tracking/')],
        ['label' => 'Smart home and consumer tech', 'url' => home_url('/case-study/scaling-sensibos-smart-home-business-35-profit-growth-through-performance-marketing/')],
        ['label' => 'Sports and fitness', 'url' => home_url('/case-study/recapp-app-promotion-from-zero/')],
        ['label' => 'Mobile apps and games', 'url' => ''],
        ['label' => 'Ecommerce and retail', 'url' => ''],
    ],
    'Channels and data' => [
        'Google Ads',
        'Microsoft Ads',
        'Meta (Facebook and Instagram)',
        'TikTok',
        'LinkedIn',
        'Amazon',
        'Shopify',
        'CRM and offline sales',
    ],
];

$cta_text = 'Not sure which service you need? Start with a free audit of your advertising accounts.';
$audit_href = '#audit-form';
?>

<section id="services" class="services-section-v2" aria-labelledby="services-title">
    <div class="container">
        <div class="services-section-v2__layout">
            <aside class="services-section-v2__aside">
                <h2 id="services-title" class="services-section-v2__label">Our services</h2>
                <div class="services-section-v2__aside-cta">
                    <p class="services-section-v2__aside-text"><?php echo esc_html($cta_text); ?></p>
                    <a href="<?php echo esc_url($audit_href); ?>" class="btn-updated btn-updated--primary" data-open-audit-form>
                        <span class="btn-updated__dot" aria-hidden="true"></span>
                        <span class="btn-updated__label">Book a Free Audit</span>
                    </a>
                </div>
            </aside>

            <div class="services-section-v2__main">
                <p class="services-section-v2__statement">NeaMob is a performance marketing agency. We bring strategy, paid media, creative, analytics and reporting together in one team.</p>
                <p class="services-section-v2__sub">We provide weekly and monthly performance reports, while our team monitors your campaigns daily to identify opportunities and optimize results.</p>

                <div class="services-section-v2__rows">
                    <?php foreach ($services as $service):
                        $icon = function_exists('neamob_get_service_card_icon')
                            ? neamob_get_service_card_icon($service['slug'])
                            : ['url' => '', 'bg' => 'rgba(0,148,255,0.12)'];
                        $href = home_url('/services/' . $service['slug'] . '/');
                        ?>
                        <article class="service-row-v2">
                            <div class="service-row-v2__icon" style="--icon-bg: <?php echo esc_attr($icon['bg']); ?>">
                                <?php if (!empty($icon['url'])): ?>
                                    <img src="<?php echo esc_url($icon['url']); ?>" alt="" width="24" height="24" loading="lazy">
                                <?php endif; ?>
                            </div>
                            <div class="service-row-v2__body">
                                <div class="service-row-v2__head">
                                    <h3 class="service-row-v2__title"><?php echo esc_html($service['title']); ?></h3>
                                    <span class="service-row-v2__num" aria-hidden="true"><?php echo esc_html($service['num']); ?></span>
                                </div>
                                <p class="service-row-v2__text"><?php echo esc_html($service['text']); ?></p>
                                <a href="<?php echo esc_url($href); ?>"
                                   class="btn-updated btn-updated--ghost service-row-v2__link"
                                   aria-label="<?php echo esc_attr(sprintf('Read more about %s', $service['title'])); ?>">
                                    <span class="btn-updated__dot" aria-hidden="true"></span>
                                    <span class="btn-updated__label">Read More</span>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <aside class="services-section-v2__audit-cta">
            <p class="services-section-v2__audit-cta-text"><?php echo esc_html($cta_text); ?></p>
            <a href="<?php echo esc_url($audit_href); ?>" class="btn-updated btn-updated--primary" data-open-audit-form>
                <span class="btn-updated__dot" aria-hidden="true"></span>
                <span class="btn-updated__label">Book a Free Audit</span>
            </a>
        </aside>

        <div class="services-capabilities">
            <?php foreach ($capabilities as $heading => $items): ?>
                <div class="services-capabilities__col">
                    <h3 class="services-capabilities__heading"><?php echo esc_html($heading); ?></h3>
                    <ul class="services-capabilities__list">
                        <?php if ($heading === 'Industries'): ?>
                            <?php foreach ($items as $item): ?>
                                <li>
                                    <?php if (!empty($item['url'])): ?>
                                        <a class="services-capabilities__link" href="<?php echo esc_url($item['url']); ?>">
                                            <span><?php echo esc_html($item['label']); ?></span>
                                            <img class="services-capabilities__arrow" src="<?php echo esc_url($arrow_src); ?>" alt="" width="14" height="14" loading="lazy">
                                        </a>
                                    <?php else: ?>
                                        <?php echo esc_html($item['label']); ?>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php foreach ($items as $item): ?>
                                <li><?php echo esc_html($item); ?></li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
