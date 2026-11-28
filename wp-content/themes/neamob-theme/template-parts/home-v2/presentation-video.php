<?php
/**
 * Homepage presentation video (between logo wall and Our services).
 *
 * Paused by default. Custom controls: play/pause, scrubber + duration, mute.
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
        <div class="home-presentation-video__frame" data-presentation-video>
            <video
                class="home-presentation-video__player"
                playsinline
                loop
                preload="none"
                data-poster="<?php echo esc_url($poster); ?>"
            >
                <source src="<?php echo esc_url($video_src); ?>" type="video/mp4">
            </video>

            <button
                type="button"
                class="home-presentation-video__play"
                data-presentation-play
                aria-label="Play presentation video"
            >
                <img src="<?php echo esc_url($play_btn); ?>" alt="" width="119" height="80" decoding="async">
            </button>

            <div class="home-presentation-video__controls" data-presentation-controls>
                <button
                    type="button"
                    class="home-presentation-video__ctrl-btn"
                    data-presentation-toggle
                    aria-label="Play"
                >
                    <svg class="home-presentation-video__icon home-presentation-video__icon--play" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M8 5v14l11-7z"/>
                    </svg>
                    <svg class="home-presentation-video__icon home-presentation-video__icon--pause" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false" hidden>
                        <path fill="currentColor" d="M6 5h4v14H6zm8 0h4v14h-4z"/>
                    </svg>
                </button>

                <div class="home-presentation-video__scrub">
                    <label class="screen-reader-text" for="presentation-video-progress">Video progress</label>
                    <input
                        id="presentation-video-progress"
                        class="home-presentation-video__progress"
                        type="range"
                        min="0"
                        max="1000"
                        value="0"
                        step="1"
                        data-presentation-progress
                        aria-valuemin="0"
                        aria-valuemax="0"
                        aria-valuenow="0"
                        aria-valuetext="0 seconds of 0 seconds"
                    >
                </div>

                <span class="home-presentation-video__time" data-presentation-time aria-live="off">0:00 / 0:00</span>

                <button
                    type="button"
                    class="home-presentation-video__ctrl-btn"
                    data-presentation-mute
                    aria-label="Mute"
                    aria-pressed="false"
                >
                    <svg class="home-presentation-video__icon home-presentation-video__icon--sound" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M3 10v4h4l5 5V5L7 10H3zm13.5 2a4.5 4.5 0 0 0-2.3-3.9v7.8A4.5 4.5 0 0 0 16.5 12zM14 3.2v2.1a7 7 0 0 1 0 13.4v2.1a9 9 0 0 0 0-17.6z"/>
                    </svg>
                    <svg class="home-presentation-video__icon home-presentation-video__icon--muted" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false" hidden>
                        <path fill="currentColor" d="M16.5 12a4.5 4.5 0 0 0-2.3-3.9v2.2l2.3 2.3V12zm2.5 0c0 .9-.2 1.7-.5 2.5l1.5 1.5c.6-1.2 1-2.5 1-4 0-3.2-1.8-5.9-4.5-7.2v2.1c1.8 1.1 3 3 3 5.1zM4.3 3 3 4.3 7.7 9H3v4h4l5 5v-6.7l4.7 4.7c-.7.5-1.5.9-2.4 1.1v2.1a9 9 0 0 0 3.9-1.6L19.7 21 21 19.7 4.3 3zM12 4 9.9 6.1 12 8.2V4z"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>
