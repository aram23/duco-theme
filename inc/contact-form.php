<?php
/**
 * Get-in-touch form, powered by Contact Form 7.
 *
 * The contact pattern contains the shortcode [duco_enquiry_form]. When
 * Contact Form 7 is active, the theme creates one form called
 * "Neem contact op" (once) with the prototype's fields, in Dutch, and renders it here.
 * Duco can then edit fields, recipient and messages under Contact → Contact Forms.
 *
 * To use a different CF7 form, replace the shortcode in the pattern with
 * that form's own [contact-form-7 …] shortcode.
 *
 * @package Duco
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const DUCO_FORM_OPTION = 'duco_enquiry_form_id';

/**
 * Field markup for the CF7 form. Mirrors the prototype's form 1:1, in Dutch.
 *
 * @return string
 */
function duco_enquiry_form_template() {
	return <<<'CF7'
<div class="duco-form">
<div class="duco-field">
<label for="f-name">Jullie namen</label>
[text* your-name id:f-name autocomplete:name]
</div>
<div class="duco-field">
<label for="f-email">E-mail</label>
[email* your-email id:f-email autocomplete:email]
</div>
<div class="duco-field">
<label for="f-date">Trouwdatum <span class="duco-opt">(als jullie die al weten)</span></label>
[date wedding-date id:f-date]
</div>
<div class="duco-field">
<label for="f-place">Waar <span class="duco-opt">(optioneel)</span></label>
[text wedding-place id:f-place placeholder "Locatie of plaats"]
</div>
<div class="duco-field duco-field--full">
<label for="f-msg">Jullie bericht</label>
[textarea* your-message id:f-msg minlength:10 placeholder "Wie jullie zijn, hoe de dag eruitziet, alles wat ik moet weten"]
</div>
<div class="duco-field duco-field--full duco-field--check">
[checkbox date-flexible use_label_element "Onze datum ligt nog niet vast"]
</div>
<div class="duco-form__foot">
<small>Jullie gegevens gebruik ik alleen om te antwoorden.</small>
[submit class:duco-submit "Verstuur bericht"]
</div>
</div>
CF7;
}

/**
 * The English field markup the theme shipped with before the Dutch
 * translation. Used once to upgrade a form that nobody has edited yet.
 *
 * @return string
 */
function duco_enquiry_form_template_en() {
	return <<<'CF7'
<div class="duco-form">
<div class="duco-field">
<label for="f-name">Your names</label>
[text* your-name id:f-name autocomplete:name]
</div>
<div class="duco-field">
<label for="f-email">Email</label>
[email* your-email id:f-email autocomplete:email]
</div>
<div class="duco-field">
<label for="f-date">Wedding date <span class="duco-opt">(if you know it)</span></label>
[date wedding-date id:f-date]
</div>
<div class="duco-field">
<label for="f-place">Where <span class="duco-opt">(optional)</span></label>
[text wedding-place id:f-place placeholder "Venue or town"]
</div>
<div class="duco-field duco-field--full">
<label for="f-msg">Your message</label>
[textarea* your-message id:f-msg minlength:10 placeholder "Who you are, what the day looks like, anything you'd like me to know"]
</div>
<div class="duco-field duco-field--full duco-field--check">
[checkbox date-flexible use_label_element "Our date is still flexible"]
</div>
<div class="duco-form__foot">
<small>Your details are only used to reply to you.</small>
[submit class:duco-submit "Send message"]
</div>
</div>
CF7;
}

/**
 * Mail settings for the theme's form (Dutch).
 *
 * @return array
 */
function duco_enquiry_form_mail() {
	return array(
		'subject'            => 'Trouwaanvraag van [your-name]',
		'recipient'          => '[_site_admin_email]',
		'body'               => "Van: [your-name] <[your-email]>\nTrouwdatum: [wedding-date]\nDatum nog flexibel: [date-flexible]\nWaar: [wedding-place]\n\n[your-message]\n\n-- \nVerstuurd via het contactformulier op [_site_title] ([_site_url])",
		'additional_headers' => 'Reply-To: [your-email]',
	);
}

/**
 * Form messages (Dutch). Covers every message the form's fields can trigger.
 *
 * @return array
 */
function duco_enquiry_form_messages() {
	return array(
		'mail_sent_ok'      => 'Dank je wel. Ik lees elk bericht zelf en reageer binnen een paar dagen.',
		'mail_sent_ng'      => 'Er ging iets mis bij het versturen. Probeer het later nog eens, of mail me direct.',
		'validation_error'  => 'Er ontbreekt nog iets. Kijk even naar de gemarkeerde velden.',
		'spam'              => 'Er ging iets mis bij het versturen. Probeer het later nog eens, of mail me direct.',
		'accept_terms'      => 'Vink dit even aan om verder te gaan.',
		'invalid_required'  => 'Dit heb ik nodig om te kunnen antwoorden.',
		'invalid_too_long'  => 'Dit is net iets te lang.',
		'invalid_too_short' => 'Een zin of twee over de dag, graag.',
		'invalid_date'      => 'Dit lijkt geen geldige datum.',
		'date_too_early'    => 'Deze datum ligt te ver in het verleden.',
		'date_too_late'     => 'Deze datum ligt te ver in de toekomst.',
		'invalid_email'     => 'Ik heb een e-mailadres nodig om te kunnen antwoorden.',
		'invalid_url'       => 'Dit lijkt geen geldig webadres.',
		'invalid_tel'       => 'Dit lijkt geen geldig telefoonnummer.',
	);
}

/**
 * Return the ID of the theme's CF7 form, creating it if needed.
 *
 * @param bool $create Create the form when it does not exist.
 * @return int 0 when CF7 is missing or the form can't be made.
 */
function duco_enquiry_form_id( $create = false ) {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return 0;
	}

	$id = (int) get_option( DUCO_FORM_OPTION, 0 );
	if ( $id && 'wpcf7_contact_form' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	if ( ! $create ) {
		return 0;
	}

	$form = WPCF7_ContactForm::get_template(
		array(
			'title'  => __( 'Get in touch', 'duco' ),
			'locale' => 'nl_NL',
		)
	);

	$props                     = $form->get_properties();
	$props['form']             = duco_enquiry_form_template();
	$props['mail']             = array_merge( (array) $props['mail'], duco_enquiry_form_mail() );
	$props['mail_2']['active'] = false;
	$props['messages']         = array_merge( (array) $props['messages'], duco_enquiry_form_messages() );
	$form->set_properties( $props );
	$new_id = (int) $form->save();

	if ( $new_id ) {
		update_option( DUCO_FORM_OPTION, $new_id, false );
		update_option( 'duco_enquiry_form_lang', 'nl', false );
	}
	return $new_id;
}

/**
 * One-time upgrade: a form the theme created in English becomes Dutch,
 * but only if its fields were never edited. Edited forms are left alone.
 */
function duco_enquiry_form_upgrade_to_dutch() {
	if ( 'nl' === get_option( 'duco_enquiry_form_lang' ) || ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}
	$id = (int) get_option( DUCO_FORM_OPTION, 0 );
	if ( ! $id ) {
		return; // No form yet: it will be created in Dutch.
	}
	$form = wpcf7_contact_form( $id );
	if ( ! $form ) {
		return;
	}

	$props = $form->get_properties();
	$norm  = function ( $s ) {
		return trim( str_replace( "\r\n", "\n", (string) $s ) );
	};
	if ( $norm( $props['form'] ) === $norm( duco_enquiry_form_template_en() ) ) {
		$props['form']     = duco_enquiry_form_template();
		$props['mail']     = array_merge( (array) $props['mail'], duco_enquiry_form_mail() );
		$props['messages'] = array_merge( (array) $props['messages'], duco_enquiry_form_messages() );
		$form->set_properties( $props );
		$form->set_title( __( 'Get in touch', 'duco' ) );
		$form->set_locale( 'nl_NL' );
		$form->save();
	}
	update_option( 'duco_enquiry_form_lang', 'nl', false );
}

// Create the form as soon as an admin is around and CF7 is active.
add_action(
	'admin_init',
	function () {
		if ( current_user_can( 'manage_options' ) ) {
			duco_enquiry_form_upgrade_to_dutch();
			duco_enquiry_form_id( true );
		}
	}
);

// Block templates run do_shortcode() before blocks render, so a Shortcode
// block inside a pattern would print its raw text. Expand it at render time.
add_filter(
	'render_block_core/shortcode',
	function ( $html ) {
		return do_shortcode( $html );
	}
);

// The prototype's layout needs CF7's markup without auto-inserted <p> and <br>.
add_filter( 'wpcf7_autop_or_not', '__return_false' );

add_shortcode(
	'duco_enquiry_form',
	function () {
		if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
			if ( current_user_can( 'activate_plugins' ) ) {
				return '<div class="duco-form-missing"><p><strong>' . esc_html__( 'The get-in-touch form needs Contact Form 7.', 'duco' ) . '</strong> '
					. esc_html__( 'Install and activate it under Plugins, then reload this page. Only logged-in admins see this note.', 'duco' ) . '</p></div>';
			}
			return '';
		}

		$id = duco_enquiry_form_id( current_user_can( 'manage_options' ) );
		if ( ! $id ) {
			return '';
		}

		$form = wpcf7_contact_form( $id );
		$key  = ( $form && method_exists( $form, 'hash' ) ) ? substr( $form->hash(), 0, 7 ) : $id;

		return do_shortcode( sprintf( '[contact-form-7 id="%s" html_class="duco-cf7"]', esc_attr( $key ) ) );
	}
);

// Admin nudge when CF7 is missing.
add_action(
	'admin_notices',
	function () {
		if ( class_exists( 'WPCF7_ContactForm' ) || ! current_user_can( 'install_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'The Duco theme uses Contact Form 7 for its get-in-touch form.', 'duco' ),
			esc_url( admin_url( 'plugin-install.php?s=contact+form+7&tab=search&type=term' ) ),
			esc_html__( 'Install Contact Form 7', 'duco' )
		);
	}
);
