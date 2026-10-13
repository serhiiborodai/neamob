<?php
/**
 * Upload NDC PDF charts to media library and insert into case_results.
 *
 * Env: NEAMOB_NDC_CHARTS_DIR=/path/with/chart-missing-crm.png and chart-auto-capture.png
 *   or defaults next to this script / /tmp/ndc-charts
 */

if (!defined('ABSPATH')) {
    foreach ([dirname(__DIR__) . '/wp-load.php', __DIR__ . '/wp-load.php'] as $wp_load) {
        if (is_readable($wp_load)) {
            require_once $wp_load;
            break;
        }
    }
}

if (!function_exists('update_field')) {
    fwrite(STDERR, "ACF required\n");
    exit(1);
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$post = get_page_by_path('ndc-full-funnel-tracking', OBJECT, 'case_study');
if (!$post) {
    fwrite(STDERR, "NDC case not found\n");
    exit(1);
}
$id = (int) $post->ID;

$dir = getenv('NEAMOB_NDC_CHARTS_DIR') ?: '/tmp/ndc-charts';
$files = [
    'missing' => [
        'path' => $dir . '/chart-p6-1316x696.png',
        'fallback' => $dir . '/chart-xref-23.png',
        'title' => 'NDC chart — leads missing from one CRM',
        'alt' => 'Bar chart: share of leads missing from one of the two CRMs, Jan–Sep 2026',
        'caption' => 'Leads missing from one of the two CRMs (Jan–Sep 2026)',
    ],
    'auto' => [
        'path' => $dir . '/chart-p7-1316x720.png',
        'fallback' => $dir . '/chart-xref-26.png',
        'title' => 'NDC chart — leads captured automatically',
        'alt' => 'Bar chart: share of leads captured automatically, Feb–Sep 2026',
        'caption' => 'Leads captured automatically (Feb–Sep 2026)',
    ],
];

function neamob_sideload_chart(array $file): int
{
    $path = is_readable($file['path']) ? $file['path'] : $file['fallback'];
    if (!is_readable($path)) {
        throw new RuntimeException('Missing chart file: ' . $file['path']);
    }

    $existing = get_page_by_title($file['title'], OBJECT, 'attachment');
    if ($existing) {
        return (int) $existing->ID;
    }

    $tmp = wp_tempnam(basename($path));
    if (!$tmp || !copy($path, $tmp)) {
        throw new RuntimeException('Cannot stage ' . $path);
    }

    $id = media_handle_sideload([
        'name' => basename($path),
        'tmp_name' => $tmp,
    ], 0, $file['title']);

    if (is_wp_error($id)) {
        @unlink($tmp);
        throw new RuntimeException($id->get_error_message());
    }

    update_post_meta((int) $id, '_wp_attachment_image_alt', $file['alt']);
    return (int) $id;
}

$missing_id = neamob_sideload_chart($files['missing']);
$auto_id = neamob_sideload_chart($files['auto']);
$missing_url = wp_get_attachment_url($missing_id);
$auto_url = wp_get_attachment_url($auto_id);

$figure_missing = sprintf(
    '<figure class="case-figure"><img src="%s" alt="%s" loading="lazy" decoding="async" /><figcaption>%s</figcaption></figure>',
    esc_url($missing_url),
    esc_attr($files['missing']['alt']),
    esc_html($files['missing']['caption'])
);

$figure_auto = sprintf(
    '<figure class="case-figure"><img src="%s" alt="%s" loading="lazy" decoding="async" /><figcaption>%s</figcaption></figure>',
    esc_url($auto_url),
    esc_attr($files['auto']['alt']),
    esc_html($files['auto']['caption'])
);

$results = <<<HTML
<p><strong>Before vs After NeaMob</strong></p>
<table>
<thead>
<tr><th>Area</th><th>Before</th><th>After</th></tr>
</thead>
<tbody>
<tr><td>Source of truth</td><td>Two unsynced CRMs, both incomplete</td><td>Two fully synced CRMs with matching lead counts</td></tr>
<tr><td>Lead entry</td><td>Mostly manual by sales team</td><td>Automatic and real-time for all main channels</td></tr>
<tr><td>Call attribution</td><td>None</td><td>DNI tracking numbers per source</td></tr>
<tr><td>Lead data</td><td>Minimal</td><td>UTMs, landing page, GCLID, entry point, etc.</td></tr>
<tr><td>Lead quality</td><td>Not measured</td><td>Qualified Lead metric tracked for every lead</td></tr>
<tr><td>Google Ads online conversions</td><td>One inflated form event; call event broken</td><td>Separate, accurate events per action and form</td></tr>
<tr><td>Google Ads offline conversions</td><td>None</td><td>CRM Lead, Qualified Lead, Unqualified Lead</td></tr>
<tr><td>Google Ads Enhanced Conversions</td><td>Not set up</td><td>Configured</td></tr>
<tr><td>Follow-up automations</td><td>Configured but not working</td><td>Working short- and long-term sequences</td></tr>
<tr><td>Documentation</td><td>None</td><td>Full setup docs, QA process, infrastructure map</td></tr>
</tbody>
</table>

<p><strong>The impact in numbers</strong></p>
<p>Data: raw lead exports from both CRMs, January 1 – September 24, 2026. Leads were matched across CRMs by phone, email, or name.</p>

<p><strong>Leads missing from one of the two CRMs</strong></p>
{$figure_missing}
<ul>
<li>Leads missing from one of the CRMs dropped from <strong>~70%</strong> (Jan–Jun) to <strong>under 4%</strong> (September).</li>
<li><strong>January–February (~45–50%):</strong> the starting point. About half of all leads existed in only one of the two CRMs.</li>
<li><strong>March–June (rising to ~93%):</strong> we began setting up the creation of leads automatically in the marketing CRM (Motion), which increased the gap between the two CRMs, as Quickbase leads were still entered manually by the sales team.</li>
<li><strong>July–August:</strong> we started implementing the two-way sync between the CRMs, and the gap dropped sharply.</li>
<li><strong>September (3.7%):</strong> the CRMs are fully in sync. The small remaining difference is a handful of contacts that are excluded from sync by design (e.g., spam or test leads) or removed by the team after review.</li>
</ul>

<p><strong>Leads captured automatically</strong></p>
{$figure_auto}
<ul>
<li>The share of leads captured automatically grew from <strong>36% in January to 90% in September</strong>.</li>
</ul>

<p><strong>Call attribution</strong></p>
<ul>
<li><strong>100%</strong> of inbound calls are now automatically created in the CRMs and attributed to their source, compared with <strong>0%</strong> before (calls were previously managed and labeled manually), even though calls account for nearly 40% of all leads.</li>
</ul>
HTML;

update_field('case_results', $results, $id);

echo "NDC #{$id} charts inserted\n";
echo "missing={$missing_url}\n";
echo "auto={$auto_url}\n";
echo get_permalink($id) . "\n";
