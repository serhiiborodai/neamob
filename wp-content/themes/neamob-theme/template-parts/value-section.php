<?php
/**
 * Template Part: Value Section (same as Homepage redesign)
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

// Content from front page (shared with homepage)
$front_page_id = (int) get_option('page_on_front');

$value_title = get_field('value_title', $front_page_id) ?: 'We focus on what brings value & the bottom line';
$value_text = get_field('value_text', $front_page_id) ?: 'We transform raw data into insights with analytics, visualization, and infrastructure to drive smarter decisions and better performance.';
$value_button_text = get_field('value_button_text', $front_page_id) ?: 'Book a Free Audit';
$value_button_link = get_field('value_button_link', $front_page_id);
$value_button_url = ($value_button_link && !empty($value_button_link['url'])) ? $value_button_link['url'] : '#audit-form';
$value_stats_number = get_field('value_stats_number', $front_page_id) ?: '+358%';
$value_stats_label = get_field('value_stats_label', $front_page_id) ?: 'Qualified Leads YoY';
$value_report_groups = get_field('value_report_groups', $front_page_id);
if (empty($value_report_groups) || !is_array($value_report_groups)) {
    $value_report_groups = [
        ['group_title' => 'Money', 'group_items' => 'Profitability · Cash Flow · Lifetime value · Cost per Acquisition'],
        ['group_title' => 'Channels', 'group_items' => 'Amazon and Shopify · Offline/Organic Tracking'],
        ['group_title' => 'Growth', 'group_items' => 'Forecasting · Funnel Analysis · Traffic Sources · Attribution'],
    ];
}

$laptop_url = add_query_arg('v', '2', get_template_directory_uri() . '/assets/images/value-laptop.png');
$stats_card_url = add_query_arg('v', '2', get_template_directory_uri() . '/assets/images/value-stats-card.png');
?>

<section class="value-section value-section--v2">
    <div class="container">
        <div class="value-section__grid">
            <div class="value-section__content">
                <h2 class="value-section__title"><?php echo esc_html($value_title); ?></h2>
                <p class="value-section__text"><?php echo esc_html($value_text); ?></p>
                <a href="<?php echo esc_url($value_button_url); ?>" class="btn-updated btn-updated--primary" data-open-audit-form>
                    <span class="btn-updated__dot" aria-hidden="true"></span>
                    <span class="btn-updated__label"><?php echo esc_html($value_button_text); ?></span>
                </a>
            </div>
            <div class="value-section__visual">
                <div class="value-stats-card value-stats-card--v2">
                    <img src="<?php echo esc_url($stats_card_url); ?>" alt="<?php echo esc_attr(trim($value_stats_number . ' ' . $value_stats_label)); ?>" width="230" height="140" loading="lazy">
                </div>
                <div class="value-laptop value-laptop--v2">
                    <img src="<?php echo esc_url($laptop_url); ?>" alt="NeaMob Dashboard" loading="lazy">
                </div>
            </div>
        </div>
        <div class="value-reports value-reports--v2">
            <p class="value-reports__label">Some of Our Reports</p>
            <div class="value-reports__rule" aria-hidden="true"></div>
            <div class="value-reports__columns">
                <?php foreach ($value_report_groups as $group):
                    $title = trim($group['group_title'] ?? '');
                    $items = trim($group['group_items'] ?? '');
                    if ($title === '' && $items === '') {
                        continue;
                    }
                    ?>
                <div class="value-reports__column">
                    <?php if ($title): ?><h3 class="value-reports__column-title"><?php echo esc_html($title); ?></h3><?php endif; ?>
                    <?php if ($items): ?><p class="value-reports__column-items"><?php echo esc_html($items); ?></p><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
