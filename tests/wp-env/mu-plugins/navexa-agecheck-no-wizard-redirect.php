<?php
/**
 * Plugin Name: Navexa AgeCheck no setup-wizard redirect (wp-env only)
 * Description: Stops WooCommerce's setup-wizard redirect in the wp-env test site. Never shipped: .wp-env.json maps this directory to wp-content/mu-plugins.
 *
 * WP-CLI 3.0 (wordpress:cli images since 2026-12-17) runs admin_init. After
 * WooCommerce 9.9's first activation, its OnboardingSetupWizard redirects
 * there and exits, so the next wp command ends silently with exit 0. In
 * wp-env's setup chain that command is `wp plugin activate` for this plugin,
 * which then never activates. WooCommerce's own filter turns the redirect off.
 *
 * @package Navexa\AgeCheck\Tests
 */

// phpcs:ignoreFile -- test fixture.

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );
