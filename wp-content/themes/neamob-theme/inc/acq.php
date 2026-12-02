<?php
/**
 * Paid acquisition landing. Published URL, visible only to administrators.
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

const NEAMOB_ACQ_SLUG = 'acquisition';
const NEAMOB_ACQ_FORMS_VERSION = '1';

function neamob_is_acq_page(): bool
{
    return is_page(NEAMOB_ACQ_SLUG);
}

function neamob_acq_user_can_view(): bool
{
    return is_user_logged_in() && current_user_can('manage_options');
}

/**
 * Guests and non-admins get a real 404. No login redirect, no public body.
 */
function neamob_acq_access_control(): void
{
    if (!neamob_is_acq_page()) {
        return;
    }

    if (neamob_acq_user_can_view()) {
        nocache_headers();
        return;
    }

    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow, noarchive', true);

    $template = get_query_template('404');
    if ($template) {
        include $template;
    } else {
        echo '<!DOCTYPE html><html><head><title>Not found</title><meta name="robots" content="noindex,nofollow"></head><body><p>Not found.</p></body></html>';
    }
    exit;
}
add_action('template_redirect', 'neamob_acq_access_control', 0);

function neamob_acq_body_class(array $classes): array
{
    if (neamob_is_acq_page()) {
        $classes[] = 'acq-page';
    }
    return $classes;
}
add_filter('body_class', 'neamob_acq_body_class');

function neamob_acq_hide_admin_bar($show)
{
    if (neamob_is_acq_page()) {
        return false;
    }
    return $show;
}
add_filter('show_admin_bar', 'neamob_acq_hide_admin_bar');

function neamob_acq_robots(array $robots): array
{
    if (!neamob_is_acq_page()) {
        return $robots;
    }

    return array_merge($robots, [
        'noindex' => true,
        'nofollow' => true,
        'noarchive' => true,
    ]);
}
add_filter('wp_robots', 'neamob_acq_robots');

function neamob_acq_robots_header(): void
{
    if (neamob_is_acq_page()) {
        header('X-Robots-Tag: noindex, nofollow, noarchive', true);
    }
}
add_action('template_redirect', 'neamob_acq_robots_header', 1);

function neamob_acq_rank_math_robots(array $robots): array
{
    if (!neamob_is_acq_page()) {
        return $robots;
    }

    return [
        'index' => 'noindex',
        'follow' => 'nofollow',
    ];
}
add_filter('rank_math/frontend/robots', 'neamob_acq_rank_math_robots');

function neamob_acq_exclude_from_sitemap(bool $exclude, string $type, $object): bool
{
    if ($type === 'page' && is_object($object) && isset($object->post_name) && $object->post_name === NEAMOB_ACQ_SLUG) {
        return true;
    }
    return $exclude;
}
add_filter('rank_math/sitemap/exclude_object', 'neamob_acq_exclude_from_sitemap', 10, 3);

function neamob_acq_exclude_from_queries(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
        return;
    }

    $page = get_page_by_path(NEAMOB_ACQ_SLUG);
    if (!$page) {
        return;
    }

    $excluded = $query->get('post__not_in');
    $excluded = is_array($excluded) ? $excluded : [];
    $excluded[] = (int) $page->ID;
    $query->set('post__not_in', $excluded);
}
add_action('pre_get_posts', 'neamob_acq_exclude_from_queries');

function neamob_setup_acq_page(): void
{
    if (wp_installing() || !function_exists('get_page_by_path')) {
        return;
    }

    $page = get_page_by_path(NEAMOB_ACQ_SLUG);
    if (!$page) {
        $id = wp_insert_post([
            'post_title' => 'Book a Free Performance Audit',
            'post_name' => NEAMOB_ACQ_SLUG,
            'post_status' => 'publish',
            'post_type' => 'page',
            'post_content' => '',
        ], true);
        if (is_wp_error($id)) {
            return;
        }
        $page_id = (int) $id;
    } else {
        $page_id = (int) $page->ID;
    }

    if (get_page_template_slug($page_id) !== 'page-acq.php') {
        update_post_meta($page_id, '_wp_page_template', 'page-acq.php');
    }

    update_post_meta($page_id, 'rank_math_title', 'Book a Free Performance Audit - Neamob');
    update_post_meta($page_id, 'rank_math_description', 'NeaMob plans, creates and runs your ads, then tracks every lead, sale and install back to the spend that brought it. Book a free performance audit.');
    update_post_meta($page_id, 'rank_math_robots', ['index' => 'noindex', 'follow' => 'nofollow']);
}
add_action('after_setup_theme', 'neamob_setup_acq_page', 30);

function neamob_acq_form_id(string $which): int
{
    global $wpdb;

    $title = $which === 'popup' ? 'ACQ Popup' : 'ACQ Bottom';
    $id = $wpdb->get_var($wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'wpcf7_contact_form' AND post_status = 'publish' AND post_title = %s LIMIT 1",
        $title
    ));

    return $id ? (int) $id : 0;
}

function neamob_ensure_acq_forms(): void
{
    if (!class_exists('WPCF7_ContactForm')) {
        return;
    }
    if (get_option('neamob_acq_forms_version') === NEAMOB_ACQ_FORMS_VERSION) {
        return;
    }

    $recipient = 'twyx.us@gmail.com';
    $sender = 'neamob@twyx.us';
    $home = get_posts([
        'post_type' => 'wpcf7_contact_form',
        'title' => 'Home CTA Short',
        'posts_per_page' => 1,
        'post_status' => 'publish',
    ]);
    if (!empty($home)) {
        $mail = get_post_meta($home[0]->ID, '_mail', true);
        if (is_array($mail)) {
            if (!empty($mail['recipient'])) {
                $recipient = $mail['recipient'];
            }
            if (!empty($mail['sender'])) {
                $sender = $mail['sender'];
            }
        }
    }

    $messages = [
        'mail_sent_ok' => 'Request received. A strategist will email you within 48 hours to set up your audit.',
        'mail_sent_ng' => 'There was an error. Please try again.',
        'validation_error' => 'Please check the highlighted fields.',
        'accept_terms' => 'Please accept the terms.',
        'invalid_required' => 'Please fill out this field.',
        'invalid_too_long' => 'This field is too long.',
        'invalid_too_short' => 'This field is too short.',
        'upload_failed' => 'Upload failed.',
        'upload_file_type_invalid' => 'This file type is not allowed.',
        'upload_file_too_large' => 'This file is too large.',
        'upload_failed_php_error' => 'Upload failed.',
        'invalid_date' => 'Please enter a date.',
        'date_too_early' => 'This date is too early.',
        'date_too_late' => 'This date is too late.',
        'invalid_number' => 'Please enter a number.',
        'number_too_small' => 'This number is too small.',
        'number_too_large' => 'This number is too large.',
        'quiz_answer_not_correct' => 'The answer is not correct.',
        'captcha_not_match' => 'Please try the captcha again.',
        'invalid_email' => 'Please enter an email address.',
        'invalid_url' => 'Please enter a URL.',
        'invalid_tel' => 'Please enter a telephone number.',
    ];

    $popup = <<<'CF7'
<div class="cta-short-form__row">
<div class="cta-short-form__field">
<label><span class="required">*</span>Full name</label>
[text* full-name autocomplete:name placeholder "John Doe"]
</div>
<div class="cta-short-form__field">
<label><span class="required">*</span>Email</label>
[email* your-email autocomplete:email placeholder "john@mail.com"]
</div>
<div class="cta-short-form__field">
<label><span class="required">*</span>Company name</label>
[text* company autocomplete:organization placeholder "Company"]
</div>
<div class="cta-short-form__field">
<label><span class="required">*</span>Interest</label>
[select* interest first_as_label "Select..." "Qualified leads" "Online sales" "App installs" "Something else"]
</div>
<div class="cta-short-form__submit">
[submit "Book a Free Audit"]
</div>
</div>
[hidden acq-source default:popup]
[recaptcha]
CF7;

    $bottom = <<<'CF7'
<label><span class="required-asterisk">*</span>Full name[text* full-name autocomplete:name]</label>
<label><span class="required-asterisk">*</span>Email[email* your-email autocomplete:email]</label>
<label>Phone number[tel phone autocomplete:tel]</label>
<label><span class="required-asterisk">*</span>Company name[text* company autocomplete:organization]</label>
<label>Role[select role first_as_label "Select..." "Founder or CEO" "Marketing" "Sales" "Product" "Other"]</label>
<label><span class="required-asterisk">*</span>Interest[select* interest first_as_label "Select..." "Qualified leads" "Online sales" "App installs" "Something else"]</label>
<label>Leave us a message[textarea message]</label>
[submit "Book a Free Audit"]
[hidden acq-source default:bottom]
[recaptcha]
CF7;

    $forms = [
        'ACQ Popup' => [
            'markup' => $popup,
            'subject' => 'ACQ popup — [full-name]',
            'body' => "Source: [acq-source]\nName: [full-name]\nEmail: [your-email]\nCompany: [company]\nInterest: [interest]\n",
        ],
        'ACQ Bottom' => [
            'markup' => $bottom,
            'subject' => 'ACQ audit form — [full-name]',
            'body' => "Source: [acq-source]\nName: [full-name]\nEmail: [your-email]\nPhone: [phone]\nCompany: [company]\nRole: [role]\nInterest: [interest]\nMessage: [message]\n",
        ],
    ];

    foreach ($forms as $title => $spec) {
        $mail = [
            'active' => true,
            'subject' => $spec['subject'],
            'sender' => $sender,
            'recipient' => $recipient,
            'body' => $spec['body'],
            'additional_headers' => 'Reply-To: [your-email]',
            'attachments' => '',
            'use_html' => false,
        ];

        $form_id = neamob_acq_form_id($title === 'ACQ Popup' ? 'popup' : 'bottom');

        if (!$form_id) {
            $form_id = wp_insert_post([
                'post_type' => 'wpcf7_contact_form',
                'post_title' => $title,
                'post_status' => 'publish',
            ], true);
            if (is_wp_error($form_id)) {
                continue;
            }
            $form_id = (int) $form_id;
        }

        update_post_meta($form_id, '_form', $spec['markup']);
        update_post_meta($form_id, '_mail', $mail);
        update_post_meta($form_id, '_mail_2', ['active' => false]);
        update_post_meta($form_id, '_messages', $messages);
    }

    update_option('neamob_acq_forms_version', NEAMOB_ACQ_FORMS_VERSION, false);
}
add_action('init', 'neamob_ensure_acq_forms', 21);

function neamob_acq_disable_cf7_autop($autop)
{
    if (neamob_is_acq_page()) {
        return false;
    }
    return $autop;
}
add_filter('wpcf7_autop_or_not', 'neamob_acq_disable_cf7_autop');

function neamob_acq_assets(): void
{
    if (!neamob_is_acq_page()) {
        return;
    }

    $fonts = get_template_directory() . '/assets/fonts/acq-fonts.css';
    wp_enqueue_style(
        'neamob-acq-fonts',
        get_template_directory_uri() . '/assets/fonts/acq-fonts.css',
        [],
        file_exists($fonts) ? (string) filemtime($fonts) : '1'
    );

    $path = get_template_directory() . '/js/acq.js';
    wp_enqueue_script(
        'neamob-acq',
        get_template_directory_uri() . '/js/acq.js',
        [],
        file_exists($path) ? (string) filemtime($path) : '1',
        true
    );
}
add_action('wp_enqueue_scripts', 'neamob_acq_assets', 30);
