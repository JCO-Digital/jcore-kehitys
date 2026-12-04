<?php

/**
 * Plugin bootstrap.
 *
 * @package Jcore\Pakkaus
 */
namespace Jcore\Pakkaus;

use JcoreUpdate_1_7_1\Jcore\Update\Config\UpdateConfig;
use JcoreUpdate_1_7_1\Jcore\Update\Hooks\PluginUpdateHooks;
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Wires every component to its hooks.
 */
final class Plugin
{
    /**
     * The single instance.
     *
     * @var Plugin|null
     */
    private static ?\Jcore\Pakkaus\Plugin $instance = null;
    /**
     * Returns the single instance.
     *
     * @return Plugin
     */
    public static function instance(): \Jcore\Pakkaus\Plugin
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    /**
     * Registers every hook. Called once on `plugins_loaded`.
     *
     * @return void
     */
    public function boot(): void
    {
        // Registers the cron schedule the migration may need to resume polling.
        \Jcore\Pakkaus\Processor::init();
        \Jcore\Pakkaus\Migration::maybe_run();
        $this->register_updater();
        add_action('rest_api_init', array($this, 'register_rest_routes'));
        if (is_admin()) {
            \Jcore\Pakkaus\Admin\Menu::register();
            \Jcore\Pakkaus\Admin\Media::register();
            add_filter('plugin_action_links_' . plugin_basename(JCORE_PAKKAUS_FILE), array($this, 'action_links'));
        }
        if (defined('WP_CLI') && WP_CLI) {
            \WP_CLI::add_command('pakkaus', \Jcore\Pakkaus\Cli::class);
        }
    }
    /**
     * Activation: takes over from the stand-alone Video Optimizer plugin and
     * resumes polling if jobs were left in flight.
     *
     * @return void
     */
    public static function activate(): void
    {
        // `plugins_loaded` has already run on the activation request.
        \Jcore\Pakkaus\Processor::init();
        \Jcore\Pakkaus\Migration::deactivate_legacy_plugin();
        \Jcore\Pakkaus\Migration::maybe_run();
        \Jcore\Pakkaus\Processor::activate();
    }
    /**
     * Deactivation: stops the cron events.
     *
     * @return void
     */
    public static function deactivate(): void
    {
        \Jcore\Pakkaus\Processor::deactivate();
    }
    /**
     * Hooks the plugin into the J&Co Digital update service.
     *
     * The library is vendored into the release; a source checkout without a
     * `composer install` simply runs without update checks.
     *
     * @return void
     */
    private function register_updater(): void
    {
        if (!class_exists(UpdateConfig::class)) {
            return;
        }
        $config = new UpdateConfig(pluginFile: JCORE_PAKKAUS_FILE, slug: 'jcore-pakkaus', version: JCORE_PAKKAUS_VERSION, apiBaseUrl: 'https://update.jcore.fi/v1');
        (new PluginUpdateHooks($config))->register();
    }
    /**
     * Registers the REST routes: the service callback and the admin app's API.
     *
     * @return void
     */
    public function register_rest_routes(): void
    {
        (new \Jcore\Pakkaus\Rest\Callback_Controller())->register_routes();
        (new \Jcore\Pakkaus\Rest\Settings_Controller())->register_routes();
        (new \Jcore\Pakkaus\Rest\Service_Controller())->register_routes();
        (new \Jcore\Pakkaus\Rest\Videos_Controller())->register_routes();
        (new \Jcore\Pakkaus\Rest\Images_Controller())->register_routes();
    }
    /**
     * Adds a Settings link on the Plugins screen.
     *
     * @param string[] $links Existing action links.
     *
     * @return string[]
     */
    public function action_links(array $links): array
    {
        array_unshift($links, sprintf('<a href="%s">%s</a>', esc_url(\Jcore\Pakkaus\Admin\Menu::url('settings')), esc_html__('Settings', 'jcore-pakkaus')));
        return $links;
    }
}
