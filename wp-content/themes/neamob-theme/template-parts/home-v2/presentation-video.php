<?php
/**
 * Homepage presentation video (between logo wall and Our services).
 *
 * Paused by default; click frame/button to play with sound, click again to pause.
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

$theme_uri = get_template_directory_uri();
$video_src = $theme_uri . '/assets/videos/neamob-presentation.mp4';
$poster    = $theme_uri . '/assets/videos/neamob-presentation-poster.jpg';
$play_btn  = $theme_uri . '/assets/icons/redesign/play-btn.png';
?>

<section class="home-presentation-video" aria-label="NeaMob presentation video">
    <div class="container">
        <div
            class="home-presentation-video__frame"
            data-presentation-video
            role="button"
            tabindex="0"
            aria-label="Play presentation video"
        >
            <video
                class="home-presentation-video__player"
                playsinline
                loop
                preload="metadata"
                poster="<?php echo esc_url($poster); ?>"
            >
                <source src="<?php echo esc_url($video_src); ?>" type="video/mp4">
            </video>
            <span class="home-presentation-video__play" aria-hidden="true">
                <img src="<?php echo esc_url($play_btn); ?>" alt="" width="119" height="80" decoding="async">
            </span>
        </div>
    </div>
</section>
