<?php
/**
 * Per-surface redesign go-live flags with instant rollback.
 *
 * Surfaces: home | portfolio | posts
 * Preview URLs (/home-redesign/ etc.) stay admin-only regardless of flags.
 *
 * @package Neamob_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

const NEAMOB_REDESIGN_LIVE_OPTION = 'neamob_redesign_live';

const NEAMOB_REDESIGN_LIVE_SURFACES = ['home', 'portfolio', 'posts'];

/**
 * Global redesign header (mega menus + mobile drawer) on every page.
 */
function neamob_use_header_v2(): bool
{
    return true;
}

function neamob_header_v2_body_class(array $classes): array
{
    if (neamob_use_header_v2() && !in_array('has-header-v2', $classes, true)) {
        $classes[] = 'has-header-v2';
    }
    return $classes;
}
add_filter('body_class', 'neamob_header_v2_body_class', 5);

/**
 * Default flags (all off).
 *
 * @return array{home:bool,portfolio:bool,posts:bool}
 */
function neamob_redesign_live_defaults(): array
{
    return [
        'home'      => false,
        'portfolio' => false,
        'posts'     => false,
    ];
}

/**
 * @return array{home:bool,portfolio:bool,posts:bool}
 */
function neamob_redesign_live_flags(): array
{
    $stored = get_option(NEAMOB_REDESIGN_LIVE_OPTION, []);
    if (!is_array($stored)) {
        $stored = [];
    }

    $flags = neamob_redesign_live_defaults();
    foreach (NEAMOB_REDESIGN_LIVE_SURFACES as $surface) {
        if (array_key_exists($surface, $stored)) {
            $flags[$surface] = (bool) $stored[$surface];
        }
    }

    return $flags;
}

function neamob_is_redesign_live(string $surface): bool
{
    if (!in_array($surface, NEAMOB_REDESIGN_LIVE_SURFACES, true)) {
        return false;
    }

    $flags = neamob_redesign_live_flags();
    return !empty($flags[$surface]);
}

/**
 * Enable or disable one surface. Returns previous value.
 */
function neamob_set_redesign_live(string $surface, bool $enabled): bool
{
    if (!in_array($surface, NEAMOB_REDESIGN_LIVE_SURFACES, true)) {
        return false;
    }

    $flags = neamob_redesign_live_flags();
    $previous = !empty($flags[$surface]);
    $flags[$surface] = $enabled;
    update_option(NEAMOB_REDESIGN_LIVE_OPTION, $flags, false);

    if (function_exists('wp_cache_flush')) {
        wp_cache_flush();
    }

    return $previous;
}

/**
 * Redesign UI is active for this request (preview URL or live flag).
 * Use for body class, fonts, header/footer v2, overlays — not for access control.
 */
function neamob_is_redesign_active(): bool
{
    if (function_exists('neamob_is_redesign_preview') && neamob_is_redesign_preview()) {
        return true;
    }

    if (neamob_is_redesign_live('home') && is_front_page()) {
        return true;
    }

    if (neamob_is_redesign_live('portfolio') && is_page('portfolio')) {
        return true;
    }

    if (neamob_is_redesign_live('posts') && is_singular('post')) {
        return true;
    }

    return false;
}

/**
 * Serve v2 templates on live URLs when flags are on.
 */
function neamob_redesign_live_template_include(string $template): string
{
    if (neamob_is_redesign_live('home') && is_front_page()) {
        $v2 = locate_template('front-page-v2.php');
        if ($v2) {
            return $v2;
        }
    }

    if (neamob_is_redesign_live('portfolio') && is_page('portfolio')) {
        $v2 = locate_template('page-portfolio-v2.php');
        if ($v2) {
            return $v2;
        }
    }

    return $template;
}
add_filter('template_include', 'neamob_redesign_live_template_include', 99);

/**
 * Body classes for CSS scoped under .redesign-preview + page-template-* selectors.
 */
function neamob_redesign_live_body_class(array $classes): array
{
    if (!neamob_is_redesign_active()) {
        return $classes;
    }

    if (!in_array('redesign-preview', $classes, true)) {
        $classes[] = 'redesign-preview';
    }

    if (neamob_is_redesign_live('home') && is_front_page() && !(function_exists('neamob_is_redesign_preview') && neamob_is_redesign_preview())) {
        foreach (['page-template', 'page-template-front-page-v2'] as $class) {
            if (!in_array($class, $classes, true)) {
                $classes[] = $class;
            }
        }
    }

    if (neamob_is_redesign_live('portfolio') && is_page('portfolio') && !(function_exists('neamob_is_redesign_preview') && neamob_is_redesign_preview())) {
        foreach (['page-template', 'page-template-page-portfolio-v2'] as $class) {
            if (!in_array($class, $classes, true)) {
                $classes[] = $class;
            }
        }
    }

    if (neamob_is_redesign_live('posts') && is_singular('post') && !(function_exists('neamob_is_redesign_preview') && neamob_is_redesign_preview())) {
        foreach (['page-template', 'page-template-single-v2'] as $class) {
            if (!in_array($class, $classes, true)) {
                $classes[] = $class;
            }
        }
    }

    return $classes;
}
add_filter('body_class', 'neamob_redesign_live_body_class', 20);

/**
 * When home is live on /, read ACF from home-redesign (content source) without mutating /home.
 * Only remap the front-page post itself — never CPT loops (testimonials, cases, logos, …).
 */
function neamob_redesign_live_acf_post_id($null, $post_id)
{
    if ($null !== null) {
        return $null;
    }

    if (!neamob_is_redesign_live('home') || !is_front_page()) {
        return $null;
    }

    $front_id = (int) get_option('page_on_front');
    if (!$front_id) {
        return $null;
    }

    $src = get_page_by_path('home-redesign');
    if (!$src) {
        return $null;
    }
    $src_id = (int) $src->ID;

    // Explicit get_field(..., $id): remap only when targeting the front page.
    if ($post_id) {
        if (is_numeric($post_id) && (int) $post_id === $front_id) {
            return $src_id;
        }
        return $null;
    }

    // Implicit get_field('x'): remap only while global $post is still the front page.
    global $post;
    if ($post instanceof WP_Post && (int) $post->ID === $front_id) {
        return $src_id;
    }

    return $null;
}
add_filter('acf/pre_load_post_id', 'neamob_redesign_live_acf_post_id', 10, 2);

/**
 * Admin: Appearance → Redesign Live
 */
function neamob_redesign_live_admin_menu(): void
{
    add_theme_page(
        'Redesign Live',
        'Redesign Live',
        'manage_options',
        'neamob-redesign-live',
        'neamob_redesign_live_admin_page'
    );
}
add_action('admin_menu', 'neamob_redesign_live_admin_menu');

function neamob_redesign_live_admin_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $updated = [];
    if (isset($_POST['neamob_redesign_live_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['neamob_redesign_live_nonce'])), 'neamob_redesign_live_save')) {
        foreach (NEAMOB_REDESIGN_LIVE_SURFACES as $surface) {
            $want = !empty($_POST['neamob_redesign_live'][$surface]);
            $prev = neamob_set_redesign_live($surface, $want);
            if ($prev !== $want) {
                $updated[] = sprintf('%s → %s', $surface, $want ? 'ON' : 'OFF');
            }
        }
    }

    $flags = neamob_redesign_live_flags();
    $labels = [
        'home'      => 'Home (/)',
        'portfolio' => 'Portfolio (/portfolio/)',
        'posts'     => 'Blog posts (all singles)',
    ];
    ?>
    <div class="wrap">
        <h1>Redesign Live</h1>
        <p>Each surface flips independently. OFF = classic template instantly (no deploy needed for rollback).</p>
        <?php if ($updated) : ?>
            <div class="notice notice-success is-dismissible"><p>Updated: <?php echo esc_html(implode(', ', $updated)); ?></p></div>
        <?php endif; ?>
        <form method="post">
            <?php wp_nonce_field('neamob_redesign_live_save', 'neamob_redesign_live_nonce'); ?>
            <table class="form-table" role="presentation">
                <?php foreach ($labels as $surface => $label) : ?>
                    <tr>
                        <th scope="row"><?php echo esc_html($label); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="neamob_redesign_live[<?php echo esc_attr($surface); ?>]" value="1" <?php checked(!empty($flags[$surface])); ?>>
                                Live (v2)
                            </label>
                            <p class="description">
                                Now: <strong><?php echo !empty($flags[$surface]) ? 'ON' : 'OFF'; ?></strong>
                            </p>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <?php submit_button('Save flags'); ?>
        </form>
        <hr>
        <p><code>wp neamob redesign status</code> · <code>wp neamob redesign enable home</code> · <code>wp neamob redesign disable home</code></p>
    </div>
    <?php
}

/**
 * WP-CLI: wp neamob redesign status|enable|disable &lt;surface|all&gt;
 */
function neamob_redesign_live_register_cli(): void
{
    if (!defined('WP_CLI') || !WP_CLI) {
        return;
    }

    WP_CLI::add_command('neamob redesign', function ($args, $assoc_args) {
        $action = $args[0] ?? 'status';
        $target = $args[1] ?? 'all';

        if ($action === 'status') {
            $flags = neamob_redesign_live_flags();
            foreach ($flags as $surface => $on) {
                WP_CLI::log(sprintf('%s: %s', $surface, $on ? 'ON' : 'OFF'));
            }
            return;
        }

        if (!in_array($action, ['enable', 'disable'], true)) {
            WP_CLI::error('Usage: wp neamob redesign status|enable|disable [home|portfolio|posts|all]');
        }

        $enabled = $action === 'enable';
        $surfaces = $target === 'all' ? NEAMOB_REDESIGN_LIVE_SURFACES : [$target];

        foreach ($surfaces as $surface) {
            if (!in_array($surface, NEAMOB_REDESIGN_LIVE_SURFACES, true)) {
                WP_CLI::error("Unknown surface: {$surface}");
            }
            $prev = neamob_set_redesign_live($surface, $enabled);
            WP_CLI::success(sprintf('%s: %s → %s', $surface, $prev ? 'ON' : 'OFF', $enabled ? 'ON' : 'OFF'));
        }
    });
}
add_action('cli_init', 'neamob_redesign_live_register_cli');
