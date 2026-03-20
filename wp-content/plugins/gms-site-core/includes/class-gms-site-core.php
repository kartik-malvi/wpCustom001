<?php
/**
 * Core runtime plugin.
 *
 * @package GrowMySecurity
 */

namespace GMS\Site_Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Plugin {
	public static function boot(): void {
		add_action( 'init', [ __CLASS__, 'register_post_types' ] );
		add_action( 'admin_post_nopriv_gms_contact_form', [ __CLASS__, 'handle_contact_form' ] );
		add_action( 'admin_post_gms_contact_form', [ __CLASS__, 'handle_contact_form' ] );
	}

	public static function register_post_types(): void {
		register_post_type(
			'service',
			self::build_post_type_args(
				__( 'Service', 'gms-site-core' ),
				__( 'Services', 'gms-site-core' ),
				[
					'has_archive'  => false,
					'menu_icon'    => 'dashicons-admin-tools',
					'rewrite'      => [ 'slug' => 'service-library' ],
					'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail' ],
				]
			)
		);

		register_post_type(
			'press_item',
			self::build_post_type_args(
				__( 'Press Item', 'gms-site-core' ),
				__( 'Press Items', 'gms-site-core' ),
				[
					'has_archive'  => true,
					'menu_icon'    => 'dashicons-megaphone',
					'rewrite'      => [ 'slug' => 'press-media' ],
					'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail' ],
				]
			)
		);

		register_post_type(
			'podcast_episode',
			self::build_post_type_args(
				__( 'Podcast Episode', 'gms-site-core' ),
				__( 'Podcast Episodes', 'gms-site-core' ),
				[
					'has_archive'  => true,
					'menu_icon'    => 'dashicons-microphone',
					'rewrite'      => [ 'slug' => 'podcast' ],
					'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail' ],
				]
			)
		);
	}

	private static function build_post_type_args( string $singular, string $plural, array $args = [] ): array {
		return array_merge(
			[
				'labels'       => [
					'name'          => $plural,
					'singular_name' => $singular,
				],
				'public'       => true,
				'show_in_rest' => true,
			],
			$args
		);
	}

	public static function handle_contact_form(): void {
		if ( ! isset( $_POST['gms_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gms_contact_nonce'] ) ), 'gms_contact_form' ) ) {
			self::redirect_with_status( 'invalid' );
		}

		$name    = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$service = sanitize_text_field( wp_unslash( $_POST['service_interest'] ?? '' ) );
		$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

		if ( '' === $name || ! is_email( $email ) ) {
			self::redirect_with_status( 'missing' );
		}

		$body = implode(
			"\n\n",
			[
				'Name: ' . $name,
				'Email: ' . $email,
				'Phone: ' . $phone,
				'Service Interest: ' . $service,
				'Message:' . "\n" . $message,
			]
		);

		wp_mail(
			get_option( 'admin_email' ),
			'[Grow My Security] New contact request',
			$body,
			[ 'Reply-To: ' . $name . ' <' . $email . '>' ]
		);

		self::redirect_with_status( 'success' );
	}

	private static function redirect_with_status( string $status ): void {
		$redirect_url = wp_get_referer() ?: home_url( '/' );

		wp_safe_redirect( add_query_arg( 'gms_contact', $status, $redirect_url ) );
		exit;
	}
}
