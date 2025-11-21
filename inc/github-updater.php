<?php
/**
 * GitHub Auto-Update Functionality
 *
 * Allows theme to be updated directly from GitHub repository
 *
 * @package WPTravel
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WPTravel_GitHub_Updater {
    private $github_user = 'tootranmmo';
    private $github_repo = 'wptravel';
    private $github_branch = 'main';
    private $theme_slug = 'wptravel';
    private $version;

    public function __construct() {
        $this->version = WPTRAVEL_VERSION;

        // Hook into WordPress update system
        add_filter('pre_set_site_transient_update_themes', [$this, 'check_for_update']);
        add_filter('upgrader_source_selection', [$this, 'fix_folder_name'], 10, 4);
    }

    /**
     * Check for theme updates from GitHub
     */
    public function check_for_update($transient) {
        if (empty($transient->checked)) {
            return $transient;
        }

        // Get remote version
        $remote_version = $this->get_remote_version();

        if (!$remote_version) {
            return $transient;
        }

        // Compare versions
        if (version_compare($this->version, $remote_version, '<')) {
            $theme_data = [
                'new_version' => $remote_version,
                'package' => $this->get_download_url(),
                'url' => "https://github.com/{$this->github_user}/{$this->github_repo}",
            ];

            $transient->response[$this->theme_slug] = $theme_data;
        }

        return $transient;
    }

    /**
     * Get remote version from GitHub
     */
    private function get_remote_version() {
        $cache_key = 'wptravel_github_version';
        $cached_version = get_transient($cache_key);

        if ($cached_version !== false) {
            return $cached_version;
        }

        // GitHub API endpoint for latest release
        $api_url = "https://api.github.com/repos/{$this->github_user}/{$this->github_repo}/releases/latest";

        $response = wp_remote_get($api_url, [
            'headers' => [
                'Accept' => 'application/vnd.github.v3+json',
                'User-Agent' => 'WordPress/' . get_bloginfo('version')
            ],
            'timeout' => 10
        ]);

        if (is_wp_error($response)) {
            return false;
        }

        $data = json_decode(wp_remote_retrieve_body($response), true);

        if (!isset($data['tag_name'])) {
            return false;
        }

        // Remove 'v' prefix if present (e.g., v1.0.0 -> 1.0.0)
        $version = ltrim($data['tag_name'], 'v');

        // Cache for 12 hours
        set_transient($cache_key, $version, 12 * HOUR_IN_SECONDS);

        return $version;
    }

    /**
     * Get download URL for latest release
     */
    private function get_download_url() {
        // Try to get from latest release
        $api_url = "https://api.github.com/repos/{$this->github_user}/{$this->github_repo}/releases/latest";

        $response = wp_remote_get($api_url, [
            'headers' => [
                'Accept' => 'application/vnd.github.v3+json',
            ],
            'timeout' => 10
        ]);

        if (!is_wp_error($response)) {
            $data = json_decode(wp_remote_retrieve_body($response), true);

            if (isset($data['zipball_url'])) {
                return $data['zipball_url'];
            }
        }

        // Fallback to branch archive
        return "https://github.com/{$this->github_user}/{$this->github_repo}/archive/refs/heads/{$this->github_branch}.zip";
    }

    /**
     * Fix folder name after download
     */
    public function fix_folder_name($source, $remote_source, $upgrader, $hook_extra) {
        global $wp_filesystem;

        // Only process theme updates
        if (!isset($hook_extra['theme']) || $hook_extra['theme'] !== $this->theme_slug) {
            return $source;
        }

        // Rename folder to match theme slug
        $new_source = trailingslashit($remote_source) . $this->theme_slug . '/';

        if ($wp_filesystem->move($source, $new_source)) {
            return $new_source;
        }

        return $source;
    }

    /**
     * Get changelog from GitHub
     */
    public function get_changelog() {
        $api_url = "https://api.github.com/repos/{$this->github_user}/{$this->github_repo}/releases/latest";

        $response = wp_remote_get($api_url, [
            'headers' => [
                'Accept' => 'application/vnd.github.v3+json',
            ],
            'timeout' => 10
        ]);

        if (is_wp_error($response)) {
            return __('Unable to fetch changelog.', 'wptravel');
        }

        $data = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($data['body'])) {
            return wp_kses_post($data['body']);
        }

        return __('No changelog available.', 'wptravel');
    }
}

// Initialize updater
new WPTravel_GitHub_Updater();

/**
 * Display update notice in admin
 */
function wptravel_update_notice() {
    $transient = get_site_transient('update_themes');

    if (!isset($transient->response['wptravel'])) {
        return;
    }

    $update_data = $transient->response['wptravel'];
    ?>
    <div class="notice notice-info is-dismissible">
        <p>
            <strong><?php esc_html_e('WP Travel Theme Update Available!', 'wptravel'); ?></strong><br>
            <?php printf(
                esc_html__('A new version (%s) is available. %sView details%s or %sUpdate now%s.', 'wptravel'),
                esc_html($update_data['new_version']),
                '<a href="' . esc_url($update_data['url']) . '" target="_blank">',
                '</a>',
                '<a href="' . esc_url(admin_url('themes.php')) . '">',
                '</a>'
            ); ?>
        </p>
    </div>
    <?php
}
add_action('admin_notices', 'wptravel_update_notice');

/**
 * Clear update cache when needed
 */
function wptravel_clear_update_cache() {
    delete_transient('wptravel_github_version');
    delete_site_transient('update_themes');
}

/**
 * Add manual update check button in theme customizer
 */
function wptravel_add_update_check_button($wp_customize) {
    $wp_customize->add_section('wptravel_updates', [
        'title' => __('Theme Updates', 'wptravel'),
        'priority' => 200,
    ]);

    $wp_customize->add_setting('wptravel_check_updates', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('wptravel_check_updates', [
        'label' => __('Check for Updates', 'wptravel'),
        'description' => sprintf(
            __('Current version: %s', 'wptravel'),
            WPTRAVEL_VERSION
        ),
        'section' => 'wptravel_updates',
        'type' => 'button',
    ]);
}
add_action('customize_register', 'wptravel_add_update_check_button');
