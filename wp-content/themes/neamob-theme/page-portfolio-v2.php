<?php
/**
 * Template Name: Portfolio (Redesign)
 * Admin-only preview — body.redesign-preview (/portfolio-redesign/).
 *
 * @package Neamob_Theme
 */

get_header();

$hero_title = get_field('portfolio_title') ?: 'Portfolio';
$hero_description = get_field('portfolio_description_v2')
    ?: '1,200+ creatives shipped for 30+ brands, including:';
$hero_cta_text = 'Book a Free Audit';

$theme_uri = get_template_directory_uri();
$assets_dir = get_template_directory() . '/assets/images/portfolio-redesign';
$assets_url = $theme_uri . '/assets/images/portfolio-redesign';
$data_file = $assets_dir . '/gallery-data.json';

$portfolio_items = [];
if (is_readable($data_file)) {
    $decoded = json_decode((string) file_get_contents($data_file), true);
    if (is_array($decoded)) {
        foreach ($decoded as $row) {
            if (empty($row['file'])) {
                continue;
            }
            $path = $assets_dir . '/' . $row['file'];
            if (!is_file($path)) {
                continue;
            }
            $ext = strtolower(pathinfo($row['file'], PATHINFO_EXTENSION));
            $is_video = in_array($ext, ['mp4', 'mov', 'webm'], true);
            $industry = isset($row['industry']) ? (string) $row['industry'] : '';
            $portfolio_items[] = [
                'url'      => $assets_url . '/' . $row['file'],
                'client'   => isset($row['client']) ? (string) $row['client'] : '',
                'title'    => isset($row['title']) ? (string) $row['title'] : '',
                'industry' => $industry,
                'category' => sanitize_title($industry),
                'media'    => isset($row['category']) ? (string) $row['category'] : 'static',
                'is_video' => $is_video,
            ];
        }
    }
}

$portfolio_categories = ['All', 'DTC & E-com', 'Health & Wellness', 'Apps & Tech'];

$client_logos = function_exists('neamob_get_client_logos') ? neamob_get_client_logos() : [];
$blocks = get_field('portfolio_blocks');
$fallback_img_1 = $theme_uri . '/assets/images/portfolio/portfolio-1.png';
$fallback_img_2 = $theme_uri . '/assets/images/portfolio/portfolio-2.png';
$fallback_single = $theme_uri . '/assets/images/portfolio/single-image.png';
$fallback_video_thumb = $theme_uri . '/assets/images/portfolio/video-thumbnail.png';
$fallback_play = $theme_uri . '/assets/images/portfolio/play-button.png';

$logo_items_html = '';
if (!empty($client_logos)) {
    ob_start();
    foreach ($client_logos as $logo_post) {
        // Same as homepage wall: dark logo artwork on white pill chips.
        $logo_img = function_exists('neamob_get_client_logo_image')
            ? neamob_get_client_logo_image($logo_post, 'light')
            : null;
        $logo_url = $logo_img['url'] ?? get_the_post_thumbnail_url($logo_post->ID, 'full');
        if (!$logo_url) {
            continue;
        }
        $link = get_field('client_logo_url', $logo_post->ID);
        if (!$link && function_exists('neamob_client_logo_known_urls')) {
            $known = neamob_client_logo_known_urls();
            $link = $known[$logo_post->post_title] ?? '';
        }
        $item_mod = 'portfolio-logos__item--' . sanitize_title($logo_post->post_title);
        // eager: lazy + off-screen duplicate group breaks translateX(-50%) loop as widths change
        echo '<div class="portfolio-logos__item ' . esc_attr($item_mod) . '">';
        if ($link) {
            echo '<a href="' . esc_url($link) . '" target="_blank" rel="noopener noreferrer">';
            echo '<img src="' . esc_url(add_query_arg('v', '13', $logo_url)) . '" alt="' . esc_attr($logo_post->post_title) . '" loading="eager" decoding="async">';
            echo '</a>';
        } else {
            echo '<img src="' . esc_url(add_query_arg('v', '13', $logo_url)) . '" alt="' . esc_attr($logo_post->post_title) . '" loading="eager" decoding="async">';
        }
        echo '</div>';
    }
    $logo_items_html = ob_get_clean();
}
?>

<main class="portfolio-page portfolio-page-v2">
    <section class="portfolio-hero-v2">
        <div class="portfolio-hero-v2__bg" aria-hidden="true">
            <img
                class="portfolio-hero-v2__bg-img"
                src="<?php echo esc_url($theme_uri . '/assets/images/portfolio-redesign/hero-bg.png'); ?>"
                alt=""
                width="1536"
                height="1024"
            >
        </div>
        <div class="container">
            <h1 class="portfolio-hero-v2__title"><?php echo esc_html($hero_title); ?></h1>
            <?php if ($hero_description): ?>
                <p class="portfolio-hero-v2__text"><?php echo esc_html($hero_description); ?></p>
            <?php endif; ?>
        </div>

        <?php if ($logo_items_html !== ''): ?>
        <div class="portfolio-logos" aria-hidden="false">
            <div class="portfolio-logos__track">
                <div class="portfolio-logos__group">
                    <?php echo $logo_items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_* above ?>
                </div>
                <div class="portfolio-logos__group" aria-hidden="true">
                    <?php echo $logo_items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="container portfolio-hero-v2__cta-wrap">
            <a href="#audit-form" class="btn-updated btn-updated--primary portfolio-hero-v2__cta" data-open-audit-form>
                <span class="btn-updated__dot" aria-hidden="true"></span>
                <span class="btn-updated__label"><?php echo esc_html($hero_cta_text); ?></span>
            </a>
        </div>
    </section>

    <section class="portfolio-gallery-wrap">
        <div class="container">
            <div class="portfolio-tabs">
                <?php
                $cats = is_array($portfolio_categories) ? $portfolio_categories : explode(',', $portfolio_categories);
                foreach ($cats as $index => $cat):
                    $cat = trim($cat);
                ?>
                    <button class="portfolio-tabs__btn <?php echo $index === 0 ? 'active' : ''; ?>" data-filter="<?php echo esc_attr(sanitize_title($cat)); ?>">
                        <?php echo esc_html($cat); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <section class="portfolio-gallery" id="portfolioGallery" aria-live="polite">
            <div class="portfolio-gallery__loader" aria-hidden="true">
                <span class="portfolio-gallery__spinner"></span>
            </div>
            <div class="portfolio-gallery__cursor">
                <svg class="portfolio-gallery__cursor-arrow" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="portfolio-gallery__viewport">
                <div class="portfolio-gallery__track">
                    <?php foreach ($portfolio_items as $item): ?>
                    <div class="portfolio-gallery__item<?php echo $item['is_video'] ? ' portfolio-gallery__item--video' : ''; ?>" data-category="<?php echo esc_attr($item['category']); ?>">
                        <?php if ($item['is_video']): ?>
                        <div
                            class="portfolio-gallery__media portfolio-gallery__media--video"
                            data-portfolio-video-src="<?php echo esc_url($item['url']); ?>"
                            role="button"
                            tabindex="0"
                            aria-label="<?php echo esc_attr(sprintf(__('Play video%s', 'neamob'), $item['client'] ? ': ' . $item['client'] : '')); ?>"
                        >
                            <video data-src="<?php echo esc_url($item['url']); ?>" muted loop playsinline preload="none"></video>
                            <span class="portfolio-gallery__play" aria-hidden="true"></span>
                        </div>
                        <?php else: ?>
                        <div class="portfolio-gallery__media">
                            <img src="<?php echo esc_url($item['url']); ?>" alt="<?php echo esc_attr($item['client'] ?: 'Portfolio'); ?>" loading="lazy">
                        </div>
                        <?php endif; ?>
                        <div class="portfolio-gallery__body">
                            <?php if ($item['client']): ?>
                                <p class="portfolio-gallery__client"><?php echo esc_html($item['client']); ?></p>
                            <?php endif; ?>
                            <?php if ($item['title']): ?>
                                <p class="portfolio-gallery__text"><?php echo esc_html($item['title']); ?></p>
                            <?php endif; ?>
                            <?php if ($item['industry']): ?>
                                <span class="portfolio-gallery__tag"><?php echo esc_html($item['industry']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="swiper-pagination portfolio-gallery__pagination home-v2-pagination" data-portfolio-pagination hidden></div>
        </section>

        <div class="container">
            <div class="portfolio-cta-v2">
                <p class="portfolio-cta-v2__text">Ready to take your marketing to the next level?</p>
                <a href="#audit-form" class="btn-updated btn-updated--primary portfolio-cta-v2__btn" data-open-audit-form>
                    <span class="btn-updated__dot" aria-hidden="true"></span>
                    <span class="btn-updated__label">Book a Free Audit</span>
                </a>
            </div>
        </div>
    </section>

    <?php if ($blocks): foreach ($blocks as $block): ?>
    <section class="portfolio-block" id="<?php echo esc_attr(sanitize_title($block['block_label'])); ?>">
        <div class="container">
            <div class="portfolio-block__layout <?php echo $block['block_layout'] === 'video' ? 'portfolio-block__layout--video' : ''; ?>">
                <div class="portfolio-block__content">
                    <span class="portfolio-block__label"><?php echo esc_html($block['block_label']); ?></span>
                    <h2 class="portfolio-block__title"><?php echo esc_html($block['block_title']); ?></h2>
                    <p class="portfolio-block__text"><?php echo wp_kses_post($block['block_text']); ?></p>
                    <?php if ($block['block_link'] && !empty($block['block_link']['url'])):
                        $link = $block['block_link'];
                        $link_url = $link['url'];
                        $link_href = (strpos($link_url, 'http') === 0) ? $link_url : home_url($link_url);
                    ?>
                        <a href="<?php echo esc_url($link_href); ?>" class="btn-updated btn-updated--ghost portfolio-block__link" <?php echo !empty($link['target']) ? 'target="' . esc_attr($link['target']) . '"' : ''; ?>>
                            <span class="btn-updated__dot" aria-hidden="true"></span>
                            <span class="btn-updated__label"><?php echo esc_html($link['title'] ?: 'Learn More'); ?></span>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="portfolio-block__media">
                    <?php if ($block['block_layout'] === 'video' && $block['block_video_url']): ?>
                        <div class="portfolio-block__video">
                            <?php
                            $video_id = '';
                            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $block['block_video_url'], $matches)) {
                                $video_id = $matches[1];
                            }
                            ?>
                            <div class="video-wrapper" data-video-id="<?php echo esc_attr($video_id); ?>">
                                <img src="<?php echo esc_url($fallback_video_thumb); ?>" alt="Video thumbnail" class="video-thumbnail">
                                <button class="video-play-btn">
                                    <img src="<?php echo esc_url($fallback_play); ?>" alt="Play">
                                </button>
                            </div>
                        </div>
                    <?php elseif ($block['block_layout'] === 'two_images'): ?>
                        <div class="portfolio-block__images portfolio-block__images--two">
                            <?php if ($block['block_image_1']): ?>
                                <img src="<?php echo esc_url($block['block_image_1']['url']); ?>" alt="<?php echo esc_attr($block['block_image_1']['alt']); ?>">
                            <?php else: ?>
                                <img src="<?php echo esc_url($fallback_img_1); ?>" alt="Portfolio">
                            <?php endif; ?>
                            <?php if ($block['block_image_2']): ?>
                                <img src="<?php echo esc_url($block['block_image_2']['url']); ?>" alt="<?php echo esc_attr($block['block_image_2']['alt']); ?>">
                            <?php else: ?>
                                <img src="<?php echo esc_url($fallback_img_2); ?>" alt="Portfolio">
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="portfolio-block__images portfolio-block__images--single">
                            <?php if ($block['block_image_1']): ?>
                                <img src="<?php echo esc_url($block['block_image_1']['url']); ?>" alt="<?php echo esc_attr($block['block_image_1']['alt']); ?>">
                            <?php else: ?>
                                <img src="<?php echo esc_url($fallback_single); ?>" alt="Portfolio">
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endforeach; endif; ?>
</main>

<script>
var portfolioItemsData = <?php echo wp_json_encode($portfolio_items); ?>;

document.addEventListener('DOMContentLoaded', function() {
    var gallery = document.getElementById('portfolioGallery');
    if (!gallery) return;

    var viewport = gallery.querySelector('.portfolio-gallery__viewport');
    var track = gallery.querySelector('.portfolio-gallery__track');
    var cursorEl = gallery.querySelector('.portfolio-gallery__cursor');
    var pagination = gallery.querySelector('[data-portfolio-pagination]');
    var mqDesktop = window.matchMedia('(min-width: 1200px)');
    var swiperInstance = null;
    var cleanupDesktop = null;
    var currentFilter = 'all';
    var refreshTimer = null;
    var isRefreshing = false;

    function esc(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/"/g, '&quot;');
    }

    function filteredItems() {
        if (currentFilter === 'all') return portfolioItemsData.slice();
        return portfolioItemsData.filter(function(item) {
            return item.category === currentFilter;
        });
    }

    function buildCardHTML(item, autoplayVideo) {
        var cls = 'portfolio-gallery__item' + (item.is_video ? ' portfolio-gallery__item--video' : '');
        var html = '<div class="' + cls + '" data-category="' + esc(item.category) + '">';
        if (item.is_video) {
            var label = 'Play video' + (item.client ? ': ' + item.client : '');
            html += '<div class="portfolio-gallery__media portfolio-gallery__media--video" data-portfolio-video-src="' + esc(item.url) + '" role="button" tabindex="0" aria-label="' + esc(label) + '">';
            html += '<video data-src="' + esc(item.url) + '"' + (autoplayVideo ? ' data-autoplay="1"' : '') + ' muted loop playsinline preload="none"></video>';
            html += '<span class="portfolio-gallery__play" aria-hidden="true"></span>';
            html += '</div>';
        } else {
            html += '<div class="portfolio-gallery__media">';
            html += '<img src="' + esc(item.url) + '" alt="' + esc(item.client || 'Portfolio') + '" loading="lazy">';
            html += '</div>';
        }
        html += '<div class="portfolio-gallery__body">';
        if (item.client) html += '<p class="portfolio-gallery__client">' + esc(item.client) + '</p>';
        if (item.title) html += '<p class="portfolio-gallery__text">' + esc(item.title) + '</p>';
        if (item.industry) html += '<span class="portfolio-gallery__tag">' + esc(item.industry) + '</span>';
        html += '</div></div>';
        return html;
    }

    function buildFlatHTML(items, autoplayVideo) {
        return items.map(function(item) {
            return buildCardHTML(item, autoplayVideo);
        }).join('');
    }

    // Mobile only: one swiper-slide = pair of cards
    function buildSlidesHTML(items) {
        var html = '';
        for (var i = 0; i < items.length; i += 2) {
            var pair = items.slice(i, i + 2);
            html += '<div class="portfolio-gallery__slide swiper-slide">';
            pair.forEach(function(item) {
                html += buildCardHTML(item, false);
            });
            html += '</div>';
        }
        return html;
    }

    function hydrateVideo(video, play) {
        if (!video) return;
        var src = video.getAttribute('data-src');
        if (src && !video.getAttribute('src')) {
            video.setAttribute('src', src);
            video.load();
        }
        if (play) {
            var p = video.play();
            if (p && typeof p.catch === 'function') p.catch(function() {});
        }
    }

    function releaseVideo(video) {
        if (!video) return;
        if (!video.paused) video.pause();
        // Keep src once loaded so looping carousel can reuse; only pause offscreen.
    }

    function manageVideos(rootEl, trackEl) {
        var host = rootEl || viewport || gallery;
        var list = trackEl || track;
        if (!host || !list) return;
        var galleryRect = host.getBoundingClientRect();
        var videos = list.querySelectorAll('video');
        for (var i = 0; i < videos.length; i++) {
            var vRect = videos[i].getBoundingClientRect();
            var near = vRect.right > galleryRect.left - 400 && vRect.left < galleryRect.right + 400;
            var visible = vRect.right > galleryRect.left - 80 && vRect.left < galleryRect.right + 80;
            if (near) {
                hydrateVideo(videos[i], visible);
            } else if (!videos[i].paused) {
                releaseVideo(videos[i]);
            }
        }
    }

    function setLoading(on) {
        gallery.classList.toggle('is-loading', on);
        gallery.setAttribute('aria-busy', on ? 'true' : 'false');
    }

    function destroyMobileSwiper() {
        if (swiperInstance) {
            swiperInstance.destroy(true, true);
            swiperInstance = null;
        }
        gallery.classList.remove('is-mobile-swiper');
        if (viewport) viewport.classList.remove('swiper');
        track.classList.remove('swiper-wrapper');
        track.removeAttribute('style');
        track.querySelectorAll('.portfolio-gallery__slide, .portfolio-gallery__item').forEach(function(el) {
            el.classList.remove('swiper-slide');
            el.removeAttribute('style');
        });
        if (pagination) {
            pagination.innerHTML = '';
            pagination.setAttribute('hidden', '');
            pagination.classList.remove('swiper-pagination-bullets', 'swiper-pagination-horizontal');
        }
    }

    function initMobileSwiper() {
        if (typeof Swiper === 'undefined') return;
        var items = filteredItems();
        track.innerHTML = buildSlidesHTML(items);
        track.classList.add('swiper-wrapper');
        if (viewport) viewport.classList.add('swiper');
        gallery.classList.add('is-mobile-swiper');

        if (!items.length) {
            if (pagination) pagination.setAttribute('hidden', '');
            return;
        }

        if (pagination) pagination.removeAttribute('hidden');

        swiperInstance = new Swiper(viewport, {
            slidesPerView: 1,
            spaceBetween: 20,
            speed: 420,
            watchOverflow: true,
            observer: true,
            observeParents: true,
            pagination: pagination
                ? {
                      el: pagination,
                      clickable: true,
                  }
                : undefined,
            on: {
                init: function() { manageVideos(viewport, track); },
                slideChange: function() { manageVideos(viewport, track); },
                resize: function() { manageVideos(viewport, track); },
            },
        });
    }

    function initDesktopScroll() {
        var items = filteredItems();
        var oneSetCount = items.length;
        var origHTML = buildFlatHTML(items, true);

        if (!oneSetCount) {
            track.innerHTML = '';
            return function() {};
        }

        track.innerHTML = origHTML + origHTML + origHTML;

        var scrollPos = 0;
        var speed = 0;
        var rafId = null;
        var totalWidth = 0;
        var mouseX = 0;
        var mouseY = 0;
        var cursorX = 0;
        var cursorY = 0;
        var cursorArrow = cursorEl ? cursorEl.querySelector('.portfolio-gallery__cursor-arrow') : null;
        var videoFrame = 0;

        function measureWidth() {
            var allItems = track.querySelectorAll('.portfolio-gallery__item');
            totalWidth = 0;
            for (var i = 0; i < oneSetCount; i++) {
                totalWidth += allItems[i].offsetWidth + 20;
            }
        }
        measureWidth();

        scrollPos = totalWidth;
        track.style.transform = 'translateX(' + (-scrollPos) + 'px)';
        manageVideos(gallery, track);

        function animate() {
            scrollPos += speed;
            if (scrollPos >= totalWidth * 2) scrollPos -= totalWidth;
            else if (scrollPos < 0) scrollPos += totalWidth;
            track.style.transform = 'translateX(' + (-scrollPos) + 'px)';

            if (cursorEl) {
                cursorX += (mouseX - cursorX) * 0.12;
                cursorY += (mouseY - cursorY) * 0.12;
                cursorEl.style.left = cursorX + 'px';
                cursorEl.style.top = cursorY + 'px';
            }

            videoFrame++;
            if (videoFrame % 20 === 0) manageVideos(gallery, track);

            rafId = requestAnimationFrame(animate);
        }
        rafId = requestAnimationFrame(animate);

        function onEnter() {
            if (cursorEl) cursorEl.classList.add('is-visible');
        }
        function onLeave() {
            if (cursorEl) cursorEl.classList.remove('is-visible');
            speed = 0;
        }
        function onMove(e) {
            var rect = gallery.getBoundingClientRect();
            mouseX = e.clientX - rect.left;
            mouseY = e.clientY - rect.top;
            var ratio = mouseX / rect.width;
            var maxSpeed = 3;
            if (ratio > 0.5) {
                speed = (ratio - 0.5) * 2 * maxSpeed;
                if (cursorArrow) {
                    cursorArrow.innerHTML = '<path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>';
                }
            } else {
                speed = -(0.5 - ratio) * 2 * maxSpeed;
                if (cursorArrow) {
                    cursorArrow.innerHTML = '<path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>';
                }
            }
        }

        gallery.addEventListener('mouseenter', onEnter);
        gallery.addEventListener('mouseleave', onLeave);
        gallery.addEventListener('mousemove', onMove);

        return function cleanup() {
            cancelAnimationFrame(rafId);
            gallery.removeEventListener('mouseenter', onEnter);
            gallery.removeEventListener('mouseleave', onLeave);
            gallery.removeEventListener('mousemove', onMove);
            var videos = track.querySelectorAll('video');
            for (var i = 0; i < videos.length; i++) videos[i].pause();
            track.innerHTML = '';
            track.style.transform = '';
            speed = 0;
            if (cursorEl) cursorEl.classList.remove('is-visible');
        };
    }

    function setup(showLoader) {
        if (isRefreshing) return;
        isRefreshing = true;
        if (showLoader) setLoading(true);

        if (cleanupDesktop) {
            cleanupDesktop();
            cleanupDesktop = null;
        }
        destroyMobileSwiper();

        if (refreshTimer) clearTimeout(refreshTimer);
        refreshTimer = setTimeout(function() {
            if (mqDesktop.matches) {
                cleanupDesktop = initDesktopScroll();
            } else {
                initMobileSwiper();
            }
            requestAnimationFrame(function() {
                setLoading(false);
                isRefreshing = false;
            });
        }, showLoader ? 220 : 0);
    }

    setup(false);

    if (typeof mqDesktop.addEventListener === 'function') {
        mqDesktop.addEventListener('change', function() { setup(false); });
    } else if (typeof mqDesktop.addListener === 'function') {
        mqDesktop.addListener(function() { setup(false); });
    }

    var tabs = document.querySelectorAll('.portfolio-page-v2 .portfolio-tabs__btn');
    tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            if (this.classList.contains('active') && !gallery.classList.contains('is-loading')) return;
            tabs.forEach(function(t) { t.classList.remove('active'); });
            this.classList.add('active');
            currentFilter = this.dataset.filter || 'all';
            setup(true);
        });
    });

    document.querySelectorAll('.portfolio-page-v2 .video-wrapper').forEach(function(wrapper) {
        wrapper.addEventListener('click', function() {
            var videoId = this.dataset.videoId;
            if (videoId) {
                this.innerHTML = '<iframe src="https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>';
            }
        });
    });
});
</script>

<div class="video-overlay video-overlay--soft" id="video-overlay" hidden>
    <div class="video-overlay__backdrop" data-close-video-overlay></div>
    <div class="video-overlay__container" role="dialog" aria-modal="true" aria-label="Video">
        <button type="button" class="video-overlay__close" data-close-video-overlay aria-label="Close video">&times;</button>
        <video class="video-overlay__player" controls playsinline preload="metadata"></video>
    </div>
</div>

<?php
get_template_part('template-parts/contact-form');
get_footer();
?>
