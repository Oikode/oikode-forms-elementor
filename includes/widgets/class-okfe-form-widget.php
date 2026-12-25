<?php
/**
 * Elementor-Widget "Oikode Form" — Formular-Auswahl, rendert das Formular.
 *
 * @package Oikode\FormsElementor
 */

namespace Oikode\FormsElementor\Widgets;

use Oikode\Forms\Storage\FormRepository;
use Oikode\Forms\Integrations\Shortcode;

defined( 'ABSPATH' ) || exit;

final class FormWidget extends \Elementor\Widget_Base {

	public function get_name(): string {
		return 'oikode_form';
	}

	public function get_title(): string {
		return esc_html__( 'Oikode Form', 'oikode-forms-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-form-horizontal';
	}

	public function get_categories(): array {
		return [ 'oikode' ];
	}

	public function get_keywords(): array {
		return [ 'form', 'formular', 'oikode', 'kontakt', 'contact' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', [
			'label' => esc_html__( 'Form', 'oikode-forms-elementor' ),
		] );

		$options = [ 0 => esc_html__( '— select —', 'oikode-forms-elementor' ) ];
		foreach ( FormRepository::all() as $f ) {
			$options[ $f['id'] ] = $f['title'] . ' (#' . $f['id'] . ')';
		}

		$this->add_control( 'form_id', [
			'label'   => esc_html__( 'Form', 'oikode-forms-elementor' ),
			'type'    => \Elementor\Controls_Manager::SELECT,
			'options' => $options,
			'default' => 0,
		] );

		$this->end_controls_section();
	}

	protected function render(): void {
		$id = absint( $this->get_settings_for_display( 'form_id' ) ?? 0 );
		if ( ! $id ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="okf-notice">' . esc_html__( 'oikode-forms: select a form in the widget settings.', 'oikode-forms-elementor' ) . '</div>';
			}
			return;
		}
		echo Shortcode::render( [ 'id' => $id ] ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
