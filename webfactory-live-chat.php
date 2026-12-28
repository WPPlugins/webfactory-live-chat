<?php
/**
 * Plugin Name: Webfactory Live Chat
 * Plugin URI: https://www.webfactory.co.uk/livechat
 * Description: Add your Webfactory Live Chat widget to your WordPress website.
 * Version: 1.0.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Author: Webfactory Limited
 * Author URI: https://www.webfactory.co.uk/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: webfactory-live-chat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function webfactory_live_chat_register_settings() {
	register_setting(
		'webfactory_live_chat',
		'webfactory_live_chat_widget_id',
		array(
			'type'              => 'string',
			'default'           => '',
			'sanitize_callback' => 'webfactory_live_chat_sanitize_widget_id',
		)
	);
}
add_action( 'admin_init', 'webfactory_live_chat_register_settings' );

function webfactory_live_chat_sanitize_widget_id( $value ) {
	if ( is_string( $value ) ) {
		$value = strtolower( trim( $value ) );
		if ( '' === $value || wp_is_uuid( $value ) ) {
			return $value;
		}
	}

	add_settings_error(
		'webfactory_live_chat_widget_id',
		'invalid_widget_id',
		__( 'Enter the widget ID from Webfactory Live Chat under Settings → Install widget.', 'webfactory-live-chat' )
	);

	return get_option( 'webfactory_live_chat_widget_id', '' );
}

function webfactory_live_chat_add_settings_page() {
	add_options_page(
		__( 'Webfactory Live Chat', 'webfactory-live-chat' ),
		__( 'Webfactory Live Chat', 'webfactory-live-chat' ),
		'manage_options',
		'webfactory-live-chat',
		'webfactory_live_chat_render_settings'
	);
}
add_action( 'admin_menu', 'webfactory_live_chat_add_settings_page' );

function webfactory_live_chat_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Webfactory Live Chat', 'webfactory-live-chat' ); ?></h1>
		<p><?php esc_html_e( 'In Webfactory Live Chat, go to Settings → Install widget and copy your widget ID. If you see a manual install snippet, use the value next to key.', 'webfactory-live-chat' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'webfactory_live_chat' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="webfactory_live_chat_widget_id"><?php esc_html_e( 'Widget ID', 'webfactory-live-chat' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" name="webfactory_live_chat_widget_id" id="webfactory_live_chat_widget_id" value="<?php echo esc_attr( get_option( 'webfactory_live_chat_widget_id', '' ) ); ?>" aria-describedby="webfactory-live-chat-help" spellcheck="false" autocapitalize="none" autocomplete="off">
						<p class="description" id="webfactory-live-chat-help"><?php esc_html_e( 'Saving a widget ID loads Live Chat from Webfactory on your public site. Clear the ID and save to switch it off.', 'webfactory-live-chat' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

function webfactory_live_chat_plugin_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=webfactory-live-chat' ) ) . '">' . esc_html__( 'Settings', 'webfactory-live-chat' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'webfactory_live_chat_plugin_links' );

function webfactory_live_chat_enqueue_widget() {
	$widget_id = get_option( 'webfactory_live_chat_widget_id', '' );
	if ( ! wp_is_uuid( $widget_id ) || is_preview() || is_customize_preview() || is_embed() ) {
		return;
	}

	wp_enqueue_script(
		'webfactory-live-chat',
		plugins_url( 'widget.js', __FILE__ ),
		array(),
		'1.0.0',
		array( 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'webfactory_live_chat_enqueue_widget' );

function webfactory_live_chat_print_widget_id() {
	if ( wp_script_is( 'webfactory-live-chat', 'enqueued' ) ) {
		printf( '<meta name="webfactory-live-chat-widget-id" content="%s">' . "\n", esc_attr( get_option( 'webfactory_live_chat_widget_id', '' ) ) );
	}
}
add_action( 'wp_head', 'webfactory_live_chat_print_widget_id', 2 );
