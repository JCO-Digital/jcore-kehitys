<?php

/**
 * Handles the update configuration and hooks for the plugin.
 *
 * @package Jcore\Dummy
 */
namespace Jcore\Dummy;

use JcoreUpdate_1_4_0\Jcore\Update\Config\UpdateConfig;
use JcoreUpdate_1_4_0\Jcore\Update\Hooks\PluginUpdateHooks;
use JcoreUpdate_1_4_0\Jcore\Update\Support\PluginHelper;
// Exit if ABSPATH is not defined.
if (!defined('ABSPATH')) {
    exit;
}
if (class_exists('JcoreUpdate_1_4_0\Jcore\Update\Config\UpdateConfig') && class_exists('JcoreUpdate_1_4_0\Jcore\Update\Hooks\PluginUpdateHooks')) {
    $config = new UpdateConfig(pluginFile: JCORE_DUMMY_PLUGIN_FILE, slug: 'jcore-dummy', version: PluginHelper::getVersion(JCORE_DUMMY_PLUGIN_FILE), apiBaseUrl: 'https://update.jcore.fi/v1');
    (new PluginUpdateHooks($config))->register();
}
