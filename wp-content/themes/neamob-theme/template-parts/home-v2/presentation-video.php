<?php
/**
 * Homepage presentation video (between logo wall and Our services).
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

$theme_uri = get_template_directory_uri();
$video_src = $theme_uri . '/assets/videos/neamob-presentation.mp4';
$poster    = $theme_uri . '/assets/videos/neamob-presentation-poster.jpg';
?>

<section class="home-presentation-video" aria-label="NeaMob presentation video">
    <div class="container">
        <div class="home-presentation-video__frame">
            <video
                class="home-presentation-video__player"
                data-autoplay-on-scroll
                muted
                playsinline
                loop
                preload="metadata"
                poster="<?php echo esc_url($poster); ?>"
            >
                <source src="<?php echo esc_url($video_src); ?>" type="video/mp4">
            </video>
        </div>
    </div>
</section>
