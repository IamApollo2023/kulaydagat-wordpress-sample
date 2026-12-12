<?php
/**
 * Plugin Name: Kulaydagat Site
 * Description: Site-specific code for the Kulaydagat sample site: security hardening, JSON-LD structured data and the contact form's spam checks. Kept out of the theme so it survives a theme change.
 * Version:     1.0.0
 * Author:      Paolo Espero
 * License:     GPL-2.0-or-later
 * Text Domain: kulaydagat-site
 *
 * @package KulaydagatSite
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/schema.php';
require_once __DIR__ . '/includes/contact.php';
