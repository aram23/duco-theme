<?php
/**
 * Get-in-touch form, powered by Contact Form 7.
 *
 * The contact pattern contains the shortcode [duco_enquiry_form]. When
 * Contact Form 7 is active, the theme creates one form called
 * "Get in touch" (once) with the design's fields and renders it here.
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
 * Field markup for the CF7 form: name, email, message, as in the design.
 *
 * @return string
 */
function duco_enquiry_form_template() {
	return <<<'CF7'
<div class="duco-form">
<div class="duco-field">
<label for="f-name">Name</label>
[text* your-name id:f-name autocomplete:name placeholder "Your name"]
</div>
<div class="duco-field">
<label for="f-email">Email</label>
[email* your-email id:f-email autocomplete:email placeholder "you@example.com"]
</div>
<div class="duco-field duco-field--full">
<label for="f-msg">Message</label>
[textarea* your-message id:f-msg minlength:10 placeholder "Tell me what you’re planning…"]
</div>
<div class="duco-form__foot">
<span class="duco-submit-wrap">[submit class:duco-submit "Send message"]</span>
</div>
</div>
CF7;
}

/**
 * Mail body that goes with the current form template.
 *
 * @return string
 */
function duco_enquiry_mail_body() {
	return "From: [your-name] <[your-email]>\n\n[your-message]\n\n-- \nSent from the get in touch form on [_site_title] ([_site_url])";
}

/**
 * Field markup of the first release (date, place, flexible-date checkbox).
 * Kept only to recognise untouched forms so they can be upgraded.
 *
 * @return string
 */
function duco_enquiry_form_template_v1() {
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
 * Bring a form the theme created with the first release up to the current
 * fields, but only if nobody has edited it since. Edited forms are left alone.
 *
 * @param int $id CF7 form ID.
 */
function duco_upgrade_enquiry_form( $id ) {
	$form = wpcf7_contact_form( $id );
	if ( ! $form ) {
		return;
	}
	$props = $form->get_properties();
	$norm = function ( $text ) {
		return trim( str_replace( "\r\n", "\n", (string) $text ) );
	};
	if ( $norm( $props['form'] ) !== $norm( duco_enquiry_form_template_v1() ) ) {
		return;
	}
	$props['form'] = duco_enquiry_form_template();
	if ( isset( $props['mail']['body'] ) && false !== strpos( $props['mail']['body'], '[wedding-date]' ) ) {
		$props['mail']['body'] = duco_enquiry_mail_body();
	}
	$form->set_properties( $props );
	$form->save();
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
		array( 'title' => __( 'Get in touch', 'duco' ) )
	);

	$props         = $form->get_properties();
	$props['form'] = duco_enquiry_form_template();
	$props['mail'] = array_merge(
		(array) $props['mail'],
		array(
			'subject'            => 'Wedding enquiry from [your-name]',
			'recipient'          => '[_site_admin_email]',
			'body'               => duco_enquiry_mail_body(),
			'additional_headers' => 'Reply-To: [your-email]',
		)
	);
	$props['mail_2']['active'] = false;
	$props['messages']         = array_merge(
		(array) $props['messages'],
		array(
			'mail_sent_ok'     => 'Thank you. I read every message myself and will reply within a few days.',
			'validation_error' => 'A few details are missing. Please check the fields marked below.',
			'invalid_required' => 'This one is needed so I can reply.',
			'invalid_email'    => 'I need an email address to reply to.',
			'invalid_too_short' => 'A line or two about the day, please.',
		)
	);
	$form->set_properties( $props );
	$new_id = (int) $form->save();

	if ( $new_id ) {
		update_option( DUCO_FORM_OPTION, $new_id, false );
	}
	return $new_id;
}

// Create the form as soon as an admin is around and CF7 is active.
add_action(
	'admin_init',
	function () {
		if ( current_user_can( 'manage_options' ) ) {
			$id = duco_enquiry_form_id( true );
			if ( $id && get_option( DUCO_FORM_OPTION . '_rev' ) !== '2' ) {
				duco_upgrade_enquiry_form( $id );
				update_option( DUCO_FORM_OPTION . '_rev', '2', false );
			}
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

// The form layout needs CF7's markup without auto-inserted <p> and <br>.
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
