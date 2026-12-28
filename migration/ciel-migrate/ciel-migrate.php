<?php
/**
 * Plugin Name: Ciel 移行チェック(一時用)
 * Description: 既存サイトの画像を取得できない理由を表示します。移行が終わったら削除してください。
 * Version: 0.2
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! defined( 'IMPORT_DEBUG' ) ) { define( 'IMPORT_DEBUG', true ); }
// サーバーのcurl(NSS)が既存サイトの証明書を扱えないため、このホストだけOpenSSL側の通信を使う。証明書の検証は有効のまま。
add_action( 'requests-requests.before_request', function ( &$url, &$headers, &$data, &$type, &$options ) {
	if ( 'salonciel-chiba.com' === wp_parse_url( $url, PHP_URL_HOST ) ) {
		$options['transport'] = '\\WpOrg\\Requests\\Transport\\Fsockopen';
	}
}, 10, 5 );
add_action( 'admin_menu', function () {
	add_management_page( 'Ciel 移行チェック', 'Ciel 移行チェック', 'manage_options', 'ciel-migrate', function () {
		$u = 'https://salonciel-chiba.com/wp-content/uploads/2026/09/554.jpg';
		$r = wp_safe_remote_get( $u, array( 'timeout' => 20 ) );
		echo '<div class="wrap"><h1>Ciel 移行チェック</h1><pre>';
		if ( is_wp_error( $r ) ) {
			echo esc_html( $r->get_error_code() . ': ' . $r->get_error_message() );
		} else {
			echo 'HTTP ' . (int) wp_remote_retrieve_response_code( $r ) . ' / ' . strlen( wp_remote_retrieve_body( $r ) ) . " bytes\n";
			foreach ( wp_remote_retrieve_headers( $r ) as $k => $v ) { echo esc_html( $k . ': ' . ( is_array( $v ) ? implode( ',', $v ) : $v ) ) . "\n"; }
		}
		$d = wp_upload_dir( '2026/09' );
		echo "\nuploads: " . esc_html( wp_json_encode( array( $d['path'], $d['error'], wp_is_writable( $d['path'] ), wp_is_writable( get_temp_dir() ) ), JSON_UNESCAPED_SLASHES ) );
		echo "\nupload_max: " . esc_html( ini_get( 'upload_max_filesize' ) . ' post_max: ' . ini_get( 'post_max_size' ) . ' time: ' . ini_get( 'max_execution_time' ) );
		echo "\ncurl: " . esc_html( function_exists( 'curl_version' ) ? wp_json_encode( curl_version()['version'] . ' ' . curl_version()['ssl_version'] ) : 'none' );
		echo '</pre></div>';
	} );
} );
