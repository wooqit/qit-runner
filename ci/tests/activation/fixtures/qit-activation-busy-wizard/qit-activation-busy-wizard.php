<?php
/**
 * Plugin Name: QIT Activation Busy Wizard Fixture
 * Description: Known-answer set plugin that redirects to an onboarding page which never goes network idle after activation, as Elementor's wizard does.
 * Version: 1.0.0
 * Requires Plugins: woocommerce
 */

const QIT_ACTIVATION_BUSY_WIZARD_PAGE = 'qit-activation-busy-wizard';

register_activation_hook( __FILE__, function (): void {
	update_option( 'qit_activation_busy_wizard_redirect', 1 );
} );

// Redirect to the wizard once, on the first admin page load after activation.
add_action( 'admin_init', function (): void {
	if ( wp_doing_ajax() || ! get_option( 'qit_activation_busy_wizard_redirect' ) ) {
		return;
	}

	delete_option( 'qit_activation_busy_wizard_redirect' );
	wp_safe_redirect( admin_url( 'admin.php?page=' . QIT_ACTIVATION_BUSY_WIZARD_PAGE ) );
	exit;
} );

add_action( 'admin_menu', function (): void {
	add_menu_page(
		'QIT Busy Wizard',
		'QIT Busy Wizard',
		'activate_plugins',
		QIT_ACTIVATION_BUSY_WIZARD_PAGE,
		function (): void {
			$ping_url = admin_url( 'admin-ajax.php?action=qit_activation_busy_wizard_ping' );
			?>
			<div class="wrap">
				<h1>You're here! Let's get connected.</h1>
				<p>This page sends a request every 200 milliseconds, so the network is never idle.</p>
			</div>
			<script>
				setInterval( function () {
					fetch( <?php echo wp_json_encode( $ping_url ); ?>, { credentials: 'same-origin' } ).catch( function () {} );
				}, 200 );
			</script>
			<?php
		}
	);
} );

add_action( 'wp_ajax_qit_activation_busy_wizard_ping', function (): void {
	wp_send_json_success();
} );
