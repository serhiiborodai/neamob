<?php
/**
 * Import Recapp + NDC case studies (content from PDFs, media from local paths).
 *
 * Usage:
 *   wp eval-file scripts/import-case-studies-recapp-ndc.php
 *   php scripts/import-case-studies-recapp-ndc.php   (with ABSPATH bootstrap below)
 */

if (!defined('ABSPATH')) {
    // Allow running from repo /scripts or dropped into the WP root on the server.
    $candidates = [
        dirname(__DIR__) . '/wp-load.php',
        __DIR__ . '/wp-load.php',
        dirname(__DIR__, 2) . '/wp-load.php',
    ];
    $loaded = false;
    foreach ($candidates as $wp_load) {
        if (is_readable($wp_load)) {
            require_once $wp_load;
            $loaded = true;
            break;
        }
    }
    if (!$loaded) {
        fwrite(STDERR, "wp-load.php not found\n");
        exit(1);
    }
}

if (!function_exists('update_field')) {
    fwrite(STDERR, "ACF required\n");
    exit(1);
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/**
 * Sideload a local file into the media library (or reuse by title).
 */
function neamob_import_case_asset(string $path, string $title): int
{
    if (!is_readable($path)) {
        throw new RuntimeException("Missing file: {$path}");
    }

    $existing = get_page_by_title($title, OBJECT, 'attachment');
    if ($existing) {
        return (int) $existing->ID;
    }

    $tmp = wp_tempnam(basename($path));
    if (!$tmp || !copy($path, $tmp)) {
        throw new RuntimeException("Cannot stage file: {$path}");
    }

    $file = [
        'name' => basename($path),
        'tmp_name' => $tmp,
    ];
    $id = media_handle_sideload($file, 0, $title);
    if (is_wp_error($id)) {
        @unlink($tmp);
        throw new RuntimeException($id->get_error_message());
    }

    return (int) $id;
}

/**
 * Create or update a case study by slug.
 */
function neamob_upsert_case_study(array $case): int
{
    $existing = get_page_by_path($case['slug'], OBJECT, 'case_study');
    $postarr = [
        'post_type' => 'case_study',
        'post_status' => 'publish',
        'post_title' => $case['title'],
        'post_name' => $case['slug'],
        'post_content' => '',
        'post_excerpt' => wp_strip_all_tags($case['excerpt']),
        'post_date' => $case['post_date'],
        'post_date_gmt' => get_gmt_from_date($case['post_date']),
        'menu_order' => (int) $case['menu_order'],
    ];

    if ($existing) {
        $postarr['ID'] = (int) $existing->ID;
        $id = wp_update_post($postarr, true);
    } else {
        $id = wp_insert_post($postarr, true);
    }

    if (is_wp_error($id)) {
        throw new RuntimeException($id->get_error_message());
    }

    $id = (int) $id;

    // Force publish even if timezone math marked the post as future.
    if (get_post_status($id) !== 'publish') {
        wp_update_post([
            'ID' => $id,
            'post_status' => 'publish',
            'post_date' => $case['post_date'],
            'post_date_gmt' => get_gmt_from_date($case['post_date']),
        ]);
    }

    if (!empty($case['thumb_id'])) {
        set_post_thumbnail($id, (int) $case['thumb_id']);
    }

    $fields = [
        'client_name' => $case['client_name'],
        'badge_value' => $case['badge_value'],
        'badge_text' => $case['badge_text'],
        'case_excerpt' => $case['excerpt'],
        'homepage_description' => $case['excerpt'],
        'show_on_homepage' => 1,
        'case_challenge' => $case['challenge'],
        'case_solution' => $case['solution'],
        'case_results' => $case['results'],
        'case_tags' => $case['tags'],
        'case_metrics' => $case['metrics'],
        'case_what_we_did' => $case['what_we_did'],
        'case_read_more_url' => '/case-study/' . $case['slug'] . '/',
    ];

    foreach ($fields as $key => $value) {
        update_field($key, $value, $id);
    }

    if (!empty($case['logo_id'])) {
        update_field('client_logo', (int) $case['logo_id'], $id);
    } else {
        update_field('client_logo', null, $id);
        delete_post_meta($id, 'client_logo');
        delete_post_meta($id, '_client_logo');
    }

    return $id;
}

$asset_dir = getenv('NEAMOB_CASE_ASSETS') ?: (getenv('HOME') . '/Downloads');
$recapp_img = $asset_dir . '/Blog_photo_Recapp.png';
$ndc_img = $asset_dir . '/Blog_photo_NDC.png';

echo "Assets dir: {$asset_dir}\n";

$recapp_thumb = neamob_import_case_asset($recapp_img, 'Recapp case study photo');
$ndc_thumb = neamob_import_case_asset($ndc_img, 'NDC case study photo');

$ndc_logo_id = 0;
$logo_posts = get_posts([
    'post_type' => 'client_logo',
    'post_status' => 'publish',
    'posts_per_page' => 5,
    's' => 'New Dawn',
]);
foreach ($logo_posts as $lp) {
    if (stripos($lp->post_title, 'New Dawn') !== false) {
        $ndc_logo_id = (int) get_post_thumbnail_id($lp->ID);
        break;
    }
}
if (!$ndc_logo_id) {
    // Fallback: known local attachment filename
    $att = get_posts([
        'post_type' => 'attachment',
        'name' => '12-newdawn',
        'posts_per_page' => 1,
        'post_status' => 'inherit',
    ]);
    if ($att) {
        $ndc_logo_id = (int) $att[0]->ID;
    }
}

// Newest first on archive + homepage (date DESC). Keep both in the past so status stays publish.
$now = current_time('timestamp');
$recapp_date = date('Y-m-d H:i:s', $now - 60);
$ndc_date = date('Y-m-d H:i:s', $now - 3600);

$cases = [
    [
        'slug' => 'recapp-app-promotion-from-zero',
        'title' => 'Recapp: Launching app promotion from zero',
        'client_name' => 'Recapp',
        'badge_value' => '90K+',
        'badge_text' => 'INSTALLS',
        'post_date' => $recapp_date,
        'menu_order' => 0,
        'thumb_id' => $recapp_thumb,
        'logo_id' => 0,
        'excerpt' => 'How we launched paid acquisition for a brand-new sports app from zero — building tracking, creatives, and multi-channel campaigns that grew installs and subscriptions while lowering costs.',
        'tags' => [
            ['tag_name' => 'PERFORMANCE MARKETING'],
            ['tag_name' => 'APP GROWTH'],
        ],
        'metrics' => [
            [
                'metric_value' => '90K+',
                'metric_description' => 'installs in just over a year, starting from zero',
            ],
            [
                'metric_value' => '1,250+',
                'metric_description' => 'subscriptions in the first 6 months after subscriptions launched',
            ],
            [
                'metric_value' => '22%',
                'metric_description' => 'lower CPI in the second half of the collaboration, while scaling monthly budget ~50%',
            ],
            [
                'metric_value' => '59%',
                'metric_description' => 'lower cost per subscription overall (avg. 16% MoM improvement since launch)',
            ],
        ],
        'what_we_did' => [
            ['service_name' => 'CAMPAIGN MANAGEMENT'],
            ['service_name' => 'CREATIVE STRATEGY & TESTING'],
            ['service_name' => 'META ADS'],
            ['service_name' => 'TIKTOK ADS'],
            ['service_name' => 'APPLE ADS'],
            ['service_name' => 'GOOGLE ADS'],
            ['service_name' => 'APPSFLYER & SKAN SETUP'],
            ['service_name' => 'GTM & GA4 TRACKING'],
            ['service_name' => 'AUTOMATED PERFORMANCE DASHBOARD'],
            ['service_name' => 'BUDGET PACING & REALLOCATION'],
        ],
        'challenge' => <<<'HTML'
<p>Launch a brand-new app with no existing audience, data, or brand awareness — and grow installs without buying cheap, low-quality users. The goal was engaged users who come back, ready for monetization later.</p>
<p>The category has extreme seasonality: demand shifts with league calendars, playoffs, and big events. We also needed to reach a younger audience while keeping cost per result under control.</p>
HTML,
        'solution' => <<<'HTML'
<p>We ran the work in four stages: pre-launch testing, launch, engagement, then monetization.</p>
<p><strong>Pre-launch.</strong> A few months before release we ran a website lead-gen campaign for early access. The real purpose was testing messaging, creatives, audiences, and campaign setups so the app launched with a proven setup instead of starting cold.</p>
<p><strong>Launch.</strong> Primary KPI was installs — to collect a user base and confirm the app was stable, tracking was clean, and there were no major bugs. From day one we also tracked in-app events, retention, and cost per retained user (D1/D3/D7).</p>
<p><strong>Engagement.</strong> The primary KPI shifted to cost per first video view. We accepted a higher CPI in exchange for users who actually watch content.</p>
<p><strong>Monetization.</strong> Once subscriptions were available, we gradually shifted focus toward CPS and ROAS.</p>
<p>We built website tracking (GTM + GA4) for last-click measurement in pre-launch, full AppsFlyer setup across iOS and Android including SKAN, and an automated daily dashboard combining ad platform data with AppsFlyer last-click data for every optimization decision.</p>
<p>Across Meta, Apple Ads, and TikTok we continuously tested structures, optimization events, creatives, and bids — including TikTok One for free UGC that became top-performing creatives — while reallocating budget daily to whatever delivered the lowest CPA on the KPI for that stage.</p>
HTML,
        'results' => <<<'HTML'
<p>Blended results since launch:</p>
<ul>
<li><strong>90K+</strong> installs in just over a year, starting from zero.</li>
<li><strong>1,250+</strong> subscriptions in the first 6 months after subscriptions launched.</li>
<li><strong>22% lower CPI</strong> in the second half of the collaboration, while scaling the monthly budget by around 50%.</li>
<li>Cost per subscription down an average of <strong>16% month over month</strong> since launch and <strong>59% lower overall</strong>.</li>
</ul>
HTML,
    ],
    [
        'slug' => 'ndc-full-funnel-tracking',
        'title' => 'NDC: Full-funnel Tracking Implementation',
        'client_name' => 'New Dawn Construction',
        'badge_value' => '90%',
        'badge_text' => 'AUTO CAPTURE',
        'post_date' => $ndc_date,
        'menu_order' => 1,
        'thumb_id' => $ndc_thumb,
        'logo_id' => $ndc_logo_id,
        'excerpt' => 'New Dawn Construction had two disconnected CRMs and unreliable ad tracking. We rebuilt the funnel end-to-end so every lead is captured automatically, attributed to its source, and fed back to Google Ads as CRM-verified conversions.',
        'tags' => [
            ['tag_name' => 'TRACKING & ATTRIBUTION'],
            ['tag_name' => 'CRM INTEGRATION'],
        ],
        'metrics' => [
            [
                'metric_value' => '<4%',
                'metric_description' => 'leads missing from one CRM (down from ~70% in Jan–Jun)',
            ],
            [
                'metric_value' => '90%',
                'metric_description' => 'of leads captured automatically in September (up from 36% in January)',
            ],
            [
                'metric_value' => '100%',
                'metric_description' => 'of inbound calls auto-created in CRMs and attributed to source (was 0%)',
            ],
            [
                'metric_value' => '~40%',
                'metric_description' => 'of all leads come from calls — now fully tracked with DNI',
            ],
        ],
        'what_we_did' => [
            ['service_name' => 'FULL-FUNNEL TRACKING AUDIT'],
            ['service_name' => 'GOOGLE ADS CONVERSION REBUILD'],
            ['service_name' => 'GTM & GA4 EVENT SETUP'],
            ['service_name' => 'OFFLINE CRM CONVERSIONS'],
            ['service_name' => 'ENHANCED CONVERSIONS'],
            ['service_name' => 'CALL TRACKING (DNI)'],
            ['service_name' => 'AUTOMATED LEAD CAPTURE'],
            ['service_name' => 'TWO-WAY CRM SYNC'],
            ['service_name' => 'QUALIFIED LEAD METRIC'],
            ['service_name' => 'FOLLOW-UP AUTOMATIONS'],
            ['service_name' => 'DOCUMENTATION & QA'],
        ],
        'challenge' => <<<'HTML'
<p>New Dawn Construction was working with two disconnected CRMs, unreliable ad tracking, and lead sources recorded manually by asking each lead. There was no clear view of how each channel contributed to actual sales.</p>
<p>Google Ads only saw online events — no offline conversions from the CRM, broken call conversion tracking in a call-heavy business, and an inflated contact-form event that fired on every button click. Leads were typed into the CRM by hand. Call attribution came down to guesswork. Performance was measured only by total leads and closed customers, with no lead-quality metric in between. Follow-up SMS/email sequences were configured but never actually sent.</p>
HTML,
        'solution' => <<<'HTML'
<p>We audited the stack first and confirmed the existing CRMs could support full-funnel tracking — so we delivered inside the current tools with no CRM migration and no change to software costs.</p>
<p>Motion became the main marketing CRM (lead capture, attribution, call tracking, automations, conversion events). Quickbase remained the sales CRM. We rebuilt Google Ads online conversions via GTM with clean events (Click to Call, Book Appointment, Request Quote, Form Submission), set up offline CRM Lead / Qualified / Unqualified conversions, enabled Enhanced Conversions, and implemented call tracking with Dynamic Number Insertion per source.</p>
<p>Every main channel now creates leads in Motion automatically with full attribution (UTMs, landing page, GCLID, entry point). We introduced a Qualified Lead field filled by sales, built two-way Zapier sync between the CRMs, fixed short- and long-term follow-up automations, and documented the full setup with QA walkthroughs and an infrastructure map.</p>
HTML,
        'results' => <<<'HTML'
<p>Data: raw lead exports from both CRMs, January 1 – September 24, 2026.</p>
<ul>
<li>Leads missing from one of the CRMs dropped from <strong>~70%</strong> (Jan–Jun) to <strong>under 4%</strong> in September (3.7%).</li>
<li>Share of leads captured automatically grew from <strong>36% in January to 90% in September</strong>.</li>
<li><strong>100%</strong> of inbound calls are now automatically created in the CRMs and attributed to their source (was 0%), even though calls account for nearly 40% of all leads.</li>
</ul>
HTML,
    ],
];

foreach ($cases as $case) {
    $id = neamob_upsert_case_study($case);
    $url = get_permalink($id);
    echo "OK #{$id} {$case['slug']} → {$url}\n";
    echo "  thumb=" . wp_get_attachment_url((int) $case['thumb_id']) . "\n";
    if (!empty($case['logo_id'])) {
        echo "  logo=" . wp_get_attachment_url((int) $case['logo_id']) . "\n";
    } else {
        echo "  logo=(none — empty white slot on homepage)\n";
    }
}

echo "DONE\n";
