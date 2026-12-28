<?php
/**
 * Plugin Name:       Oikode Forms – Elementor
 * Description:       Elementor-Widgets für oikode-forms – Formulare und Einsendungs-Feedback direkt in Elementor.
 * Version:           0.1.2
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Requires Plugins:  elementor, oikode-forms
 * Author:            Kai Naumann / Oikode
 * License:           GPL v3 or later
 * Text Domain:       oikode-forms-elementor
 * Domain Path:       /languages
 * Update URI:        https://github.com/Oikode/oikode-forms-elementor
 *
 * Hinweis: Der Code dieses Plugins wurde mit Hilfe von Künstlicher
 * Intelligenz (KI) erstellt und wird vor dem Produktiveinsatz geprüft.
 *
 * @package Oikode\FormsElementor
 */

defined( 'ABSPATH' ) || exit;

define( 'OKFE_VERSION', '0.1.2' );
define( 'OKFE_FILE', __FILE__ );
define( 'OKFE_DIR', plugin_dir_path( __FILE__ ) );
define( 'OKFE_URL', plugin_dir_url( __FILE__ ) );
define( 'OKFE_BASENAME', plugin_basename( __FILE__ ) );

require_once OKFE_DIR . 'includes/autoload.php';

Oikode\FormsElementor\Plugin::instance()->run();
