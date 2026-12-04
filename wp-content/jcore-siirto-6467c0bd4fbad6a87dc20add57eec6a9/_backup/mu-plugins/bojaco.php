<?php
/**
 * Plugin Name: Bojaco MU Plugin
 * Plugin URI:  https://github.com/JCO-Digital/bojaco-mu-plugin
 * Description: A custom MU plugin
 * Version:     1.3.0
 * Author:      J&Co Digital
 * Author URI:  https://jco.fi
 * License:     GPL2
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		$disabled_modules = apply_filters( 'bojaco_mu_plugin_disabled_modules', array() );

		if ( ! in_array( 'user-rest-api', $disabled_modules, true ) ) {
			
/* --- Start of modules/user-rest-api.php --- */

add_filter(
	'rest_authentication_errors',
	function ( $result ) {
		// Skip if a previous authentication check was applied.
		if ( ! empty( $result ) ) {
			return $result;
		}
		// Allow OPTIONS requests for CORS preflight on the users endpoint.
		if (
		$_SERVER['REQUEST_METHOD'] === 'OPTIONS' &&
		strpos( $_SERVER['REQUEST_URI'], '/wp-json/wp/v2/users' ) !== false
		) {
			return $result;
		}

		// Block user enumeration for /wp-json/wp/v2/users endpoint.
		if (
		strpos( $_SERVER['REQUEST_URI'], '/wp-json/wp/v2/users' ) === 0 &&
		! is_user_logged_in()
		) {
			return new \WP_Error(
				'rest_login_required',
				'REST API restricted to authenticated users.',
				array( 'status' => 401 ),
			);
		}

		return $result;
	}
);
/* --- End of modules/user-rest-api.php --- */

		}

		if ( ! in_array( 'staging-force-login', $disabled_modules, true ) ) {
			
/* --- Start of modules/staging-force-login.php --- */
/**
 * Staging Force Login.
 *
 * Redirects to the login screen always if the user is not logged in and the environment is staging.
 *
 * @package BojacoMUPlugin
 */

add_action(
	'template_redirect',
	function () {
		if ( function_exists( 'wp_get_environment_type' ) && 'staging' === wp_get_environment_type() ) {
			$bypass = false;

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- This is a simple URL parameter for bypassing staging redirect.
			if ( isset( $_GET['bojaco_staging_bypass'] ) ) {
				$bypass        = true;
				$cookie_path   = defined( 'COOKIEPATH' ) ? COOKIEPATH : '/';
				$cookie_domain = defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '';

				setcookie(
					'wordpress_bojaco_staging_bypass',
					'1',
					time() + 86400,
					$cookie_path,
					$cookie_domain,
					is_ssl()
				);
			} elseif ( isset( $_COOKIE['wordpress_bojaco_staging_bypass'] ) ) {
				$bypass = true;
			}

			if ( $bypass ) {
				return;
			}

			if ( ! is_user_logged_in() ) {
				$login_url   = wp_login_url();
				$current_url = home_url( wp_unslash( $_SERVER['REQUEST_URI'] ) );

				// Clean up URLs to prevent minor differences from causing redirect loops.
				$login_path   = wp_parse_url( $login_url, PHP_URL_PATH );
				$current_path = wp_parse_url( $current_url, PHP_URL_PATH );

				if ( $login_path !== $current_path ) {
					nocache_headers();
					wp_safe_redirect( wp_login_url( $current_url ) );
					exit;
				}
			}
		}
	}
);
/* --- End of modules/staging-force-login.php --- */

		}

		if ( ! in_array( 'jco-file-mods', $disabled_modules, true ) ) {
			
/* --- Start of modules/jco-file-mods.php --- */
/**
 * J&Co File Mods.
 *
 * Allows file modifications (plugin/theme/core installs and updates) for administrators
 * with an @jco.fi email address, even when DISALLOW_FILE_MODS is set.
 *
 * @package BojacoMUPlugin
 */

add_filter(
	'file_mod_allowed',
	function ( $allowed ) {
		if ( $allowed || ! is_user_logged_in() ) {
			return $allowed;
		}

		$user = wp_get_current_user();

		$is_admin = in_array( 'administrator', (array) $user->roles, true ) || ( is_multisite() && is_super_admin( $user->ID ) );
		if ( ! $is_admin ) {
			return $allowed;
		}

		$domain = '@jco.fi';
		$email  = strtolower( $user->user_email );

		return substr( $email, -strlen( $domain ) ) === $domain;
	}
);
/* --- End of modules/jco-file-mods.php --- */

		}
	}
);
