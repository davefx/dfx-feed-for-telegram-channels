<?php
/**
 * Plugin Name: DFX manual: Telegram stand-in
 * Description: Answers the plugin's Telegram Bot API calls from the demo channel that seed.php stores, so the manual's demo site works with no bot and no network. Never install this on a real site.
 *
 * Every request to api.telegram.org is answered here: getMe, getChat and getChatMember describe a
 * bot that is an administrator of the demo channel; getUpdates returns the demo posts; getFile and
 * the file downloads serve the drawings in docs/manual/env/media/. The plugin's own code does the
 * rest (storing messages, the media and sticker proxies), exactly as on a real site.
 *
 * @package DFX_Feed_For_Telegram_Channels
 */

add_filter(
	'pre_http_request',
	function ( $pre, $args, $url ) {
		if ( 0 !== strpos( $url, 'https://api.telegram.org/' ) ) {
			return $pre;
		}

		$demo  = (array) get_option( 'dfx_manual_telegram', array() );
		$path  = (string) wp_parse_url( $url, PHP_URL_PATH );
		$query = array();
		parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );

		// File downloads: https://api.telegram.org/file/bot<token>/<file_path>.
		if ( preg_match( '#^/file/bot[^/]+/(.+)$#', $path, $m ) ) {
			$file = WP_PLUGIN_DIR . '/dfx-feed-for-telegram-channels/docs/manual/env/media/' . basename( $m[1] );
			if ( ! is_file( $file ) ) {
				return dfx_manual_telegram_response( 404, 'Not Found', 'text/plain' );
			}
			$types = array(
				'jpg'  => 'image/jpeg',
				'webp' => 'image/webp',
				'tgs'  => 'application/x-tgsticker',
			);
			return dfx_manual_telegram_response( 200, (string) file_get_contents( $file ), $types[ pathinfo( $file, PATHINFO_EXTENSION ) ] ?? 'application/octet-stream' );
		}

		$bot     = array(
			'id'         => 7000000001,
			'is_bot'     => true,
			'first_name' => $demo['bot_name'] ?? 'Demo bot',
			'username'   => $demo['bot_username'] ?? 'demo_bot',
		);
		$channel = ltrim( (string) ( $demo['channel'] ?? '' ), '@' );

		switch ( basename( $path ) ) {
			case 'getMe':
				$result = $bot;
				break;
			case 'getChat':
				if ( strtolower( ltrim( (string) ( $query['chat_id'] ?? '' ), '@' ) ) !== strtolower( $channel ) ) {
					return dfx_manual_telegram_error( 'Bad Request: chat not found' );
				}
				$result = array(
					'id'       => -1001000000001,
					'title'    => $demo['channel_title'] ?? $channel,
					'type'     => 'channel',
					'username' => $channel,
				);
				break;
			case 'getChatMember':
				$result = array(
					'status' => 'administrator',
					'user'   => $bot,
				);
				break;
			case 'getUpdates':
				$result = $demo['updates'] ?? array();
				break;
			case 'getFile':
				$file_id = (string) ( $query['file_id'] ?? '' );
				if ( empty( $demo['files'][ $file_id ] ) ) {
					return dfx_manual_telegram_error( 'Bad Request: invalid file_id' );
				}
				$result = array(
					'file_id'   => $file_id,
					'file_path' => $demo['files'][ $file_id ],
				);
				break;
			default:
				return dfx_manual_telegram_error( 'Not Found' );
		}

		return dfx_manual_telegram_response( 200, wp_json_encode( array( 'ok' => true, 'result' => $result ) ), 'application/json' );
	},
	10,
	3
);

/**
 * A Telegram error, as the Bot API returns it.
 *
 * @param string $description Error text.
 * @return array
 */
function dfx_manual_telegram_error( $description ) {
	return dfx_manual_telegram_response( 400, wp_json_encode( array( 'ok' => false, 'description' => $description ) ), 'application/json' );
}

/**
 * A response in the shape WP_Http returns.
 *
 * @param int    $code         HTTP status.
 * @param string $body         Body.
 * @param string $content_type Content type.
 * @return array
 */
function dfx_manual_telegram_response( $code, $body, $content_type ) {
	return array(
		'headers'  => array( 'content-type' => $content_type ),
		'body'     => $body,
		'response' => array(
			'code'    => $code,
			'message' => 200 === $code ? 'OK' : 'Error',
		),
		'cookies'  => array(),
		'filename' => null,
	);
}
