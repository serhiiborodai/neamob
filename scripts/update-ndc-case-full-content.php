<?php
/**
 * Expand NDC case study body fields to full PDF content.
 *
 * Usage: wp eval-file scripts/update-ndc-case-full-content.php
 *    or: php scripts/update-ndc-case-full-content.php (from WP root / with bootstrap)
 */

if (!defined('ABSPATH')) {
    $candidates = [
        dirname(__DIR__) . '/wp-load.php',
        __DIR__ . '/wp-load.php',
    ];
    foreach ($candidates as $wp_load) {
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

$post = get_page_by_path('ndc-full-funnel-tracking', OBJECT, 'case_study');
if (!$post) {
    fwrite(STDERR, "NDC case not found\n");
    exit(1);
}
$id = (int) $post->ID;

$excerpt = 'New Dawn Construction was working with two disconnected CRMs, unreliable ad tracking, and lead sources recorded manually by asking each lead. We rebuilt the funnel end-to-end so every lead is captured automatically with full session data, attributed to its source, and fed back into Google Ads as real, CRM-verified conversion data.';

$challenge = <<<'HTML'
<p><strong>Scope:</strong> Full-funnel tracking implementation for a lead generation project, from ad click to qualified lead, across ads, website, call tracking, and two CRMs.</p>
<p><strong>Platforms:</strong> Google Ads, GA4, Google Tag Manager, Motion CRM (GoHighLevel / LeadConnector based), Quickbase, Zapier.</p>
<p>New Dawn Construction was working with two disconnected CRMs, unreliable ad tracking, and lead sources recorded manually by asking each lead. As a result, there was no clear view of how each channel contributed to actual sales, which made it hard to measure source performance, track trends over time, or make confident optimization decisions.</p>

<h3>Before NeaMob</h3>

<p><strong>Google Ads tracking that couldn't be trusted</strong></p>
<ul>
<li><strong>Online events only.</strong> No offline conversions were sent from the CRM, so Google Ads had no visibility into which clicks turned into real leads.</li>
<li><strong>Call conversion didn't work at all,</strong> in a business where calls are a primary flow.</li>
<li><strong>The only event in use, the contact form, was inflated.</strong> It fired on every button click, even when the form was incomplete or never submitted.</li>
<li><strong>Missing best-practice settings,</strong> including Enhanced Conversions, which reduced Google's ability to match leads to users and optimize bidding.</li>
</ul>

<p><strong>No single source of truth</strong></p>
<ul>
<li>The client used two CRMs, which were not synced with each other.</li>
<li>Some leads existed only in one CRM, and some only in the other. Neither held a complete or reliable picture of the pipeline.</li>
</ul>

<p><strong>Leads entered manually</strong></p>
<ul>
<li>There was no automated lead capture. Most leads were typed into the CRM by the sales team by hand.</li>
<li>This meant delays, typos, missing information, and, inevitably, lost leads.</li>
</ul>

<p><strong>Blind to lead sources, especially for calls</strong></p>
<ul>
<li>There was no source tracking in place. For phone calls, the business was completely blind: attribution came down to guesswork or asking the caller, “How did you hear about us?”</li>
<li>The result: unreliable attribution, which led to unreliable reporting and optimization decisions based on incomplete data.</li>
</ul>

<p><strong>No lead quality metric</strong></p>
<ul>
<li>Performance was measured only by total leads and closed customers.</li>
<li>Nothing in between showed whether marketing was bringing in good-quality leads or just a high volume of cheap ones.</li>
</ul>

<p><strong>Follow-up automations that never worked</strong></p>
<ul>
<li>Automated SMS and email sequences for scheduling attempts (trying to book a consultation with new leads) were technically configured, but never actually sent to the leads. Leads that didn't answer the first call were at risk of going cold.</li>
</ul>

<p><strong>No documentation</strong></p>
<ul>
<li>Parts of the stack had been set up over the years, but nobody knew exactly how it all worked or connected.</li>
</ul>
HTML;

$solution = <<<'HTML'
<p>Before making any changes, we audited the existing setup to understand how it worked and whether the client's current CRMs could support everything needed for full-funnel tracking — so we could avoid a CRM migration and any disruption to the client's processes. The audit confirmed they could, allowing us to deliver the full setup within the existing stack and keep the client's workflows and software costs unchanged.</p>

<p>The resulting architecture gives each CRM a clear role:</p>
<ul>
<li><strong>Motion</strong> — Main marketing CRM. Rich integrations and tracking features. Handles lead capture, attribution, call tracking, automations, and conversion events.</li>
<li><strong>Quickbase</strong> — Main business CRM. Used by the sales team to manage leads through the full sales and other processes, from first contact to service delivery.</li>
</ul>

<p><strong>Rebuilt Google Ads online conversion tracking (via GTM)</strong></p>
<ul>
<li>Created a clean set of events, each firing correctly across the whole website:
<ul>
<li>Click to Call – phone number clicks;</li>
<li>Book Appointment – “Book Your Free Consultation” form;</li>
<li>Request Quote – “Get Your Free Quote” form;</li>
<li>Form Submission – all other website forms.</li>
</ul>
</li>
<li>Split form events by flow, so conversion rates can be measured and optimized for each form separately.</li>
<li>All form events now fire only after a successful submission, eliminating false conversions and duplicates.</li>
<li>Mirrored all events in GA4 for consistent reporting.</li>
</ul>

<p><strong>Set up offline conversions from the CRM</strong></p>
<ul>
<li>Motion now sends CRM-verified events back to Google Ads and GA4:
<ul>
<li>CRM Lead – a real lead was created in the CRM;</li>
<li>CRM Qualified Lead / CRM Unqualified Lead – based on the sales team's lead quality assessment.</li>
</ul>
</li>
<li>This feeds Google's algorithm with real business outcomes instead of website clicks, and opens the door to value-based bidding.</li>
</ul>

<p><strong>Configured Enhanced Conversions</strong></p>
<ul>
<li>Enabled Enhanced Conversions, which uses hashed first-party data to match conversions to Google users more accurately.</li>
<li>Why it matters: with cookie restrictions, cross-device journeys, and privacy changes, a meaningful share of conversions can't be matched through cookies alone. Enhanced Conversions recovers that signal, improving measurement accuracy and giving Smart Bidding more data to learn from.</li>
</ul>

<p><strong>Implemented call tracking with Dynamic Number Insertion (DNI)</strong></p>
<ul>
<li>Set up dedicated tracking number pools per source: Google Ads, Google Local Services Ads, Google Business Profile (GMB), Yelp, and Organic.</li>
<li>Each visitor sees a phone number matching the source that brought them, and it stays consistent across all pages and new tabs throughout the session.</li>
<li>Every call is now attributed to its source automatically. No more guessing.</li>
</ul>

<p><strong>Automated lead capture for every channel</strong></p>
<ul>
<li>All website forms, inbound calls, appointment bookings, and inbound SMS are created in Motion automatically, in real time, removing the human factor from lead entry.</li>
<li>Covers all main acquisition channels: Google Ads, Google Organic, Google Business Profile, Google Local Services Ads and Yelp.</li>
<li>Leads that can't be captured automatically (e.g., referrals, emails, direct messages) are added in Quickbase by the client manually and synced over with Motion, so nothing falls outside the system.</li>
</ul>

<p><strong>Enriched every lead with attribution data</strong></p>
<ul>
<li>Each lead now arrives with the full context needed for analysis and optimization:
<ul>
<li>UTMs (source, medium, campaign, content, and keyword);</li>
<li>Landing page URL;</li>
<li>Google Click ID (GCLID);</li>
<li>Lead Source;</li>
<li>Entry Point (how the lead came in: form, call, appointment, SMS, etc.).</li>
</ul>
</li>
</ul>

<p><strong>Introduced a new Qualified Lead metric</strong></p>
<ul>
<li>Added a lead quality field (Qualified / Unqualified).</li>
<li>Worked with the sales team to have it filled in for every new lead.</li>
<li>This gives both marketing and the business an early read on lead quality, so campaigns can be adjusted within days.</li>
<li>It also powers the CRM Qualified Lead conversion sent to Google Ads.</li>
</ul>

<p><strong>Two-way CRM sync</strong></p>
<ul>
<li>Set up Zapier integration between two CRMs so a new lead in either CRM is automatically created in the other.</li>
<li>Quickbase also pushes key sales updates back to Motion, keeping marketing data in step with the sales pipeline.</li>
</ul>

<p><strong>Fixed follow-up automations</strong></p>
<ul>
<li>Rebuilt the SMS and email scheduling-attempt sequences based on the client's own lead flow chart:
<ul>
<li>Short-term (Days 1–4): follow-ups triggered by the number of scheduling attempts after each call attempt;</li>
<li>Long term (1, 3 and 6 months): re-engagement messages for leads that couldn't be reached.</li>
</ul>
</li>
<li>Internal notifications alert the sales team instantly by email and SMS whenever a new lead arrives.</li>
</ul>

<p><strong>Documented everything</strong></p>
<ul>
<li>Created full documentation of the setup: how each piece works, how the systems connect, field logic, workflows, and integrations.</li>
<li>Created a step-by-step QA process (with video walkthroughs) for DNI, forms, online events, and CRM sync.</li>
<li>Built a lead flow and tracking infrastructure map.</li>
<li>The result: the setup is transparent and transferable. Our team can onboard new people quickly; the client understands their own stack, and if the client ever moves on, the next team won't have to start from zero.</li>
</ul>
HTML;

$results = <<<'HTML'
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
<ul>
<li>Leads missing from one of the CRMs dropped from <strong>~70%</strong> (Jan–Jun) to <strong>under 4%</strong> (September).</li>
<li><strong>January–February (~45–50%):</strong> the starting point. About half of all leads existed in only one of the two CRMs.</li>
<li><strong>March–June (rising to ~93%):</strong> we began setting up the creation of leads automatically in the marketing CRM (Motion), which increased the gap between the two CRMs, as Quickbase leads were still entered manually by the sales team.</li>
<li><strong>July–August:</strong> we started implementing the two-way sync between the CRMs, and the gap dropped sharply.</li>
<li><strong>September (3.7%):</strong> the CRMs are fully in sync. The small remaining difference is a handful of contacts that are excluded from sync by design (e.g., spam or test leads) or removed by the team after review.</li>
</ul>

<p><strong>Leads captured automatically</strong></p>
<ul>
<li>The share of leads captured automatically grew from <strong>36% in January to 90% in September</strong>.</li>
</ul>

<p><strong>Call attribution</strong></p>
<ul>
<li><strong>100%</strong> of inbound calls are now automatically created in the CRMs and attributed to their source, compared with <strong>0%</strong> before (calls were previously managed and labeled manually), even though calls account for nearly 40% of all leads.</li>
</ul>
HTML;

$metrics = [
    [
        'metric_value' => '<4%',
        'metric_description' => 'leads missing from one CRM in September (down from ~70% in Jan–Jun)',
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
        'metric_value' => '3.7%',
        'metric_description' => 'CRM gap in September after two-way sync (from a peak near 93% in Mar–Jun)',
    ],
    [
        'metric_value' => '~40%',
        'metric_description' => 'of all leads come from calls — now fully tracked with DNI',
    ],
];

$what_we_did = [
    ['service_name' => 'FULL-FUNNEL TRACKING AUDIT'],
    ['service_name' => 'GOOGLE ADS CONVERSION REBUILD (GTM)'],
    ['service_name' => 'GA4 EVENT MIRRORING'],
    ['service_name' => 'OFFLINE CRM CONVERSIONS'],
    ['service_name' => 'ENHANCED CONVERSIONS'],
    ['service_name' => 'CALL TRACKING (DNI)'],
    ['service_name' => 'AUTOMATED LEAD CAPTURE'],
    ['service_name' => 'ATTRIBUTION DATA ENRICHMENT'],
    ['service_name' => 'QUALIFIED LEAD METRIC'],
    ['service_name' => 'TWO-WAY CRM SYNC (ZAPIER)'],
    ['service_name' => 'FOLLOW-UP AUTOMATIONS'],
    ['service_name' => 'DOCUMENTATION & QA'],
    ['service_name' => 'LEAD FLOW & INFRASTRUCTURE MAP'],
];

update_field('case_excerpt', $excerpt, $id);
update_field('homepage_description', $excerpt, $id);
update_field('case_challenge', $challenge, $id);
update_field('case_solution', $solution, $id);
update_field('case_results', $results, $id);
update_field('case_metrics', $metrics, $id);
update_field('case_what_we_did', $what_we_did, $id);

wp_update_post([
    'ID' => $id,
    'post_excerpt' => wp_strip_all_tags($excerpt),
]);

echo "Updated NDC #{$id}\n";
echo 'challenge=' . strlen($challenge) . " solution=" . strlen($solution) . " results=" . strlen($results) . "\n";
echo get_permalink($id) . "\n";
