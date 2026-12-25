<?php
/**
 * Elementor-Widget "Oikode Form Feedback" — Eingaben-Zusammenfassung
 * auf der Danke-/Feedback-Seite (liest ?okf_fb=<token>).
 *
 * @package Oikode\FormsElementor
 */

namespace Oikode\FormsElementor\Widgets;

use Oikode\Forms\Storage\FormRepository;
use Oikode\Forms\Integrations\Shortcode;

defined( 'ABSPATH' ) || exit;

final class FeedbackWidget extends \Elementor\Widget_Base {

	public function get_name(): string {
		return 'oikode_form_feedback';
	}

	public function get_title(): string {
		return esc_html__( 'Oikode Form Feedback', 'oikode-forms-elementor' );
	}

	public function get_icon(): string {
		return 'eicon-check-circle-o';
	}

	public function get_categories(): array {
		return [ 'oikode' ];
	}

	public function get_keywords(): array {
		return [ 'form', 'feedback', 'danke', 'thank', 'oikode', 'summary' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', [
			'label' => esc_html__( 'Feedback', 'oikode-forms-elementor' ),
		] );

		$options = [ 0 => esc_html__( 'Any form (via token)', 'oikode-forms-elementor' ) ];
		foreach ( FormRepository::all() as $f ) {
			$options[ $f['id'] ] = $f['title'] . ' (#' . $f['id'] . ')';
		}

		$this->add_control( 'form_id', [
			'label'   => esc_html__( 'Restrict to form (optional)', 'oikode-forms-elementor' ),
			'type'    => \Elementor\Controls_Manager::SELECT,
			'options' => $options,
			'default' => 0,
		] );

		$this->add_control( 'heading', [
			'label'       => esc_html__( 'Heading (optional)', 'oikode-forms-elementor' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'placeholder' => esc_html__( 'Your submission', 'oikode-forms-elementor' ),
		] );

		$this->end_controls_section();
	}

	protected function render(): void {
		$edit_mode = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$summary   = Shortcode::feedback( [ 'form' => absint( $this->get_settings_for_display( 'form_id' ) ?? 0 ) ] );

		if ( '' === $summary ) {
			if ( $edit_mode ) {
				echo '<div class="okf-notice">' . esc_html__( 'oikode-forms feedback: shows the submitter’s entries after a submission.', 'oikode-forms-elementor' ) . '</div>';
			}
			return;
		}

		$heading = trim( (string) $this->get_settings_for_display( 'heading' ) );
		if ( '' !== $heading ) {
			echo '<h3 class="okf-feedback-heading">' . esc_html( $heading ) . '</h3>';
		}
		echo $summary; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
