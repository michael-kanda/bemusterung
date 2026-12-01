<?php
/**
 * Aufräumen bei der Deinstallation.
 *
 * Standardmäßig bleibt alles erhalten: Zugänge, Einstellungen und die
 * Zuordnung der Bemusterungen zu ihren Zugängen. Sonst funktioniert nach
 * einem Update per Löschen und Neuinstallieren kein einziger Portal-Link
 * mehr, und die Bemusterungen tauchen in keinem Portal mehr auf. Ohne das
 * Plugin gibt es keinen Endpunkt, über den ein Token etwas bewirken könnte.
 *
 * Wer wirklich alles entfernen will, setzt in den Einstellungen das Häkchen
 * „Alle Zugänge und Einstellungen mitlöschen“. Inhalte und hochgeladene
 * Dateien bleiben auch dann bewusst erhalten.
 *
 * @package MXO_Bemusterung
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_transient( 'mxo_bem_upload_pages' );

$mxo_bem_settings = get_option( 'mxo_bem_settings', array() );

if ( ! is_array( $mxo_bem_settings ) || empty( $mxo_bem_settings['delete_on_uninstall'] ) ) {
	return;
}

global $wpdb;

delete_option( 'mxo_bem_settings' );
delete_option( 'mxo_bem_access' );

foreach ( array( 'mxo_bem_access_id' ) as $meta_key ) {
	$wpdb->delete( $wpdb->postmeta, array( 'meta_key' => $meta_key ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
}

wp_cache_flush();
