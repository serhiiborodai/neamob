<?php
/**
 * Archive template for Case Studies
 */
$case_studies = new WP_Query([
    'post_type' => 'case_study',
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'DESC',
]);

$first_post = null;
$all_posts = [];

if ($case_studies->have_posts()) {
    while ($case_studies->have_posts()) {
        $case_studies->the_post();
        $post = get_post();
        if (function_exists('neamob_case_study_is_homepage_only_shell') && neamob_case_study_is_homepage_only_shell((int) $post->ID)) {
            continue;
        }
        $all_posts[] = $post;
        if (!$first_post) {
            $first_post = $post;
        }
    }
    wp_reset_postdata();
}

if ($first_post) {
    $featured_thumb_id = get_post_thumbnail_id($first_post->ID);
    $featured_preload = $featured_thumb_id ? wp_get_attachment_image_src($featured_thumb_id, 'large') : null;
    if ($featured_preload) {
        add_action('wp_head', static function () use ($featured_preload) {
            echo '<link rel="preload" as="image" href="' . esc_url($featured_preload[0]) . '" fetchpriority="high">' . "\n";
        }, 2);
    }
}

get_header();
?>

<main class="case-studies-archive">
    <div class="container">
        <h1 class="case-studies-archive__title">Case Studies</h1>

        <?php if ($first_post):
            $tags = get_field('case_tags', $first_post->ID) ?: [];
            $excerpt = get_field('case_excerpt', $first_post->ID) ?: get_the_excerpt($first_post->ID);
            $featured_thumb_id = get_post_thumbnail_id($first_post->ID);
            $custom_url = get_field('case_read_more_url', $first_post->ID);
            $link_url = $custom_url ?: get_permalink($first_post->ID);
        ?>
        <!-- Featured Case Study -->
        <article class="case-featured">
            <div class="case-featured__image">
                <?php if ($featured_thumb_id): ?>
                    <?php
                    echo wp_get_attachment_image(
                        $featured_thumb_id,
                        'large',
                        false,
                        [
                            'alt' => $first_post->post_title,
                            'fetchpriority' => 'high',
                            'decoding' => 'sync',
                            'loading' => 'eager',
                        ]
                    );
                    ?>
                <?php else: ?>
                    <div class="case-featured__placeholder"></div>
                <?php endif; ?>
            </div>
            <div class="case-featured__content">
                <?php if ($tags): ?>
                    <div class="case-featured__tags">
                        <?php foreach ($tags as $tag): ?>
                            <span class="case-tag"><?php echo esc_html(is_array($tag) ? $tag['tag_name'] : $tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <h2 class="case-featured__title"><?php echo esc_html($first_post->post_title); ?></h2>
                
                <?php if ($excerpt): ?>
                    <p class="case-featured__excerpt"><?php echo wp_kses_post($excerpt); ?></p>
                <?php endif; ?>
                
                <a href="<?php echo esc_url($link_url); ?>" class="btn-updated btn-updated--ghost case-featured__link"<?php echo $custom_url ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
                    <span class="btn-updated__dot" aria-hidden="true"></span>
                    <span class="btn-updated__label">Learn More</span>
                </a>
            </div>
        </article>
        <?php endif; ?>

        <?php if (!empty($all_posts)): ?>
        <!-- All Case Studies -->
        <div class="case-grid">
            <?php foreach ($all_posts as $post):
                if ($first_post && (int) $post->ID === (int) $first_post->ID) {
                    continue;
                }
                $tags = get_field('case_tags', $post->ID) ?: [];
                $excerpt = get_field('case_excerpt', $post->ID) ?: get_the_excerpt($post->ID);
                $card_thumb_id = get_post_thumbnail_id($post->ID);
                $custom_url = get_field('case_read_more_url', $post->ID);
                $card_link = $custom_url ?: get_permalink($post->ID);
                $link_attrs = $custom_url ? ' target="_blank" rel="noopener noreferrer"' : '';
            ?>
            <article class="case-card">
                <a href="<?php echo esc_url($card_link); ?>" class="case-card__image-link"<?php echo $link_attrs; ?>>
                    <?php if ($card_thumb_id): ?>
                        <?php
                        echo wp_get_attachment_image(
                            $card_thumb_id,
                            'medium_large',
                            false,
                            [
                                'class' => 'case-card__image',
                                'alt' => $post->post_title,
                                'loading' => 'lazy',
                                'decoding' => 'async',
                            ]
                        );
                        ?>
                    <?php else: ?>
                        <div class="case-card__placeholder"></div>
                    <?php endif; ?>
                </a>
                
                <div class="case-card__content">
                    <h3 class="case-card__title">
                        <a href="<?php echo esc_url($card_link); ?>"<?php echo $link_attrs; ?>><?php echo esc_html($post->post_title); ?></a>
                    </h3>
                    
                    <?php if ($excerpt): ?>
                        <p class="case-card__excerpt"><?php echo wp_kses_post($excerpt); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($tags): ?>
                        <div class="case-card__tags">
                            <?php foreach ($tags as $tag): ?>
                                <span class="case-tag case-tag--small"><?php echo esc_html(is_array($tag) ? $tag['tag_name'] : $tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
