<?php
/**
 * Plugin: Bootstrap + Abhängigkeitsprüfung (oikode-forms erforderlich).
 *
 * @package Oikode\FormsElementor
 */

namespace Oikode\FormsElementor;

defined( 'ABSPATH' ) || exit;

final class Plugin {

	private static ?Plugin $instance = null;

	private function __construct() {}

	public static function instance(): Plugin {
		return self::$instance ?? ( self::$instance = new self() );
	}

	public function run(): void {
		add_action( 'plugins_loaded', [ $this, 'load_textdomain' ] );
		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'admin_notices', [ $this, 'maybe_dependency_notice' ] );
	}

	public function load_textdomain(): void {
		load_plugin_textdomain( 'oikode-forms-elementor', false, dirname( plugin_basename( OKFE_FILE ) ) . '/languages' );
	}

	/**
	 * Gemeinsame Widget-Kategorie „oikode" (mit oikode-ct-elementor etc.).
	 * add_category() ist per Slug gekeyed — mehrfache Registrierung harmlos.
	 */
	public function register_category( $elements_manager ): void {
		$elements_manager->add_category( 'oikode', [
			'title' => 'oikode',
			'icon'  => 'fa fa-plug',
		] );
		$this->move_category_up( $elements_manager );
	}

	/**
	 * Kategorie im Widget-Panel möglichst weit oben einordnen (nach „Basic").
	 * Elements_Manager::$categories ist privat — kleiner Reflection-Eingriff
	 * mit stillem Fallback.
	 */
	private function move_category_up( $elements_manager ): void {
		try {
			$prop = new \ReflectionProperty( $elements_manager, 'categories' );
			$prop->setAccessible( true );
			$cats = $prop->getValue( $elements_manager );
			if ( ! is_array( $cats ) || ! isset( $cats['oikode'] ) ) {
				return;
			}
			$ours = [ 'oikode' => $cats['oikode'] ];
			unset( $cats['oikode'] );
			$cats = array_slice( $cats, 0, 1, true ) + $ours + array_slice( $cats, 1, null, true );
			$prop->setValue( $elements_manager, $cats );
		} catch ( \Throwable $e ) {
			// Reihenfolge bleibt wie sie ist – unkritisch.
		}
	}

	/** Widgets registrieren — nur wenn oikode-forms aktiv ist. */
	public function register_widgets( $widgets_manager ): void {
		if ( ! self::forms_active() ) {
			return;
		}
		foreach ( [
			Widgets\FormWidget::class,
			Widgets\FeedbackWidget::class,
		] as $cls ) {
			$widgets_manager->register( new $cls() );
		}
	}

	/** oikode-forms erkannt? Über die öffentliche Schnittstelle (Konstante). */
	public static function forms_active(): bool {
		return defined( 'OKF_VERSION' ) && shortcode_exists( 'okf_form' );
	}

	public function maybe_dependency_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) || self::forms_active() ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
			esc_html__( 'Oikode Forms – Elementor:', 'oikode-forms-elementor' ),
			esc_html__( 'This plugin requires the “Oikode Forms” plugin (oikode-forms).', 'oikode-forms-elementor' )
		);
	}
}
