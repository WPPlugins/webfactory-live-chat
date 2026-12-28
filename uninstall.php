<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( ! is_multisite() ) {
	delete_option( 'webfactory_live_chat_widget_id' );
	return;
}

$webfactory_live_chat_batch_size = 100;
$webfactory_live_chat_offset = 0;
do {
	$webfactory_live_chat_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => $webfactory_live_chat_batch_size,
			'offset' => $webfactory_live_chat_offset,
		)
	);
	foreach ( $webfactory_live_chat_site_ids as $webfactory_live_chat_site_id ) {
		delete_blog_option( $webfactory_live_chat_site_id, 'webfactory_live_chat_widget_id' );
	}
	$webfactory_live_chat_offset += $webfactory_live_chat_batch_size;
} while ( count( $webfactory_live_chat_site_ids ) === $webfactory_live_chat_batch_size );
