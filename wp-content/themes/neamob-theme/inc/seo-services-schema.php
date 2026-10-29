<?php
/**
 * Extend Rank Math Organization schema on the homepage (hasOfferCatalog / knowsAbout).
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @param array $data Rank Math JSON-LD graph.
 * @return array
 */
function neamob_extend_organization_services_schema(array $data): array
{
    if (!is_front_page()) {
        return $data;
    }

    $services = [
        [
            'name' => 'Creative & Design',
            'description' => 'Ad creatives for social media, display and video campaigns, along with landing pages and brand identity design. We test and refine creative concepts using A/B testing and performance data.',
            'url' => home_url('/services/creative-design/'),
        ],
        [
            'name' => 'Media & Campaigns',
            'description' => 'Paid search, paid social, programmatic and retargeting across Google, Meta, TikTok, LinkedIn and Amazon, with bids, budgets and creative optimized daily.',
            'url' => home_url('/services/media-campaigns/'),
        ],
        [
            'name' => 'Data Analytics & Insights',
            'description' => 'Bring all your marketing data together in one place with automated Looker Studio dashboards, attribution modeling and customer analysis to understand what drives revenue.',
            'url' => home_url('/services/data-analytics-insights/'),
        ],
        [
            'name' => 'Growth Strategy & Planning',
            'description' => 'Data-driven growth plans that align channel selection, budget allocation, LTV:CAC targets, forecasting and campaign launches to support sustainable growth.',
            'url' => home_url('/services/growth-strategy-planning/'),
        ],
    ];

    $knows_about = [
        'Paid social',
        'Paid search and Shopping',
        'Performance Max',
        'Programmatic and retargeting',
        'Email marketing automation',
        'App user acquisition',
        'Lead generation',
        'Creative performance reports',
        'LTV:CAC tracking',
        'Looker Studio dashboards',
        'Attribution and MMM',
        'Incrementality testing',
        'Pacing and forecasting',
        'Profitability reporting',
    ];

    $offer_items = [];
    foreach ($services as $svc) {
        $offer_items[] = [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => $svc['name'],
                'description' => $svc['description'],
                'url' => $svc['url'],
            ],
        ];
    }

    foreach ($data as $key => $node) {
        if (!is_array($node)) {
            continue;
        }
        $types = isset($node['@type']) ? (array) $node['@type'] : [];
        if (!in_array('Organization', $types, true)) {
            continue;
        }

        if (empty($data[$key]['name'])) {
            $data[$key]['name'] = 'NeaMob';
        }
        if (empty($data[$key]['url'])) {
            $data[$key]['url'] = home_url('/');
        }
        if (empty($data[$key]['sameAs'])) {
            $data[$key]['sameAs'] = ['https://www.linkedin.com/company/neamob/'];
        }

        $data[$key]['hasOfferCatalog'] = [
            '@type' => 'OfferCatalog',
            'name' => 'NeaMob services',
            'itemListElement' => $offer_items,
        ];
        $data[$key]['knowsAbout'] = $knows_about;
        break;
    }

    return $data;
}
add_filter('rank_math/json_ld', 'neamob_extend_organization_services_schema', 20);
