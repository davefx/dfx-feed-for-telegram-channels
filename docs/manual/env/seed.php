<?php
/**
 * Builds the manual's demo site: a community garden's Telegram channel, in English (the
 * Greenway Community Garden) or Spanish (Huerto Vecinal La Vega), plus the pages that show it.
 *
 *   npx @wordpress/env run cli wp eval-file wp-content/plugins/dfx-feed-for-telegram-channels/docs/manual/env/seed.php en
 *
 * Idempotent: it deletes the stored messages and rebuilds everything. The channel's posts are
 * served by the mu-plugin dfx-manual-telegram.php as if they came from Telegram, and stored by the
 * plugin's own refresh code. Prints the ids capture.js needs, as JSON, on its last line.
 *
 * @package DFX_Feed_For_Telegram_Channels
 */

// phpcs:disable WordPress.WP.GlobalVariablesOverride.Prohibited -- wp eval-file runs this in global scope.
$lang = isset( $args[0] ) && 'es' === $args[0] ? 'es' : 'en';

$t = array(
	'en' => array(
		'channel'       => '@greenway_garden',
		'channel_title' => 'Greenway Community Garden',
		'bot_name'      => 'Greenway website',
		'bot_username'  => 'greenway_site_bot',
		'date_format'   => 'F j, Y',
		'time_format'   => 'g:i a',
		'team'          => 'Garden team',
		'pages'         => array(
			'feed'      => array( 'garden-news', 'Garden news' ),
			'browser'   => array( 'channel-archive', 'Channel archive' ),
			'block'     => array( 'news-block', 'News (block)' ),
			'elementor' => array( 'news-elementor', 'News (Elementor)' ),
		),
		'messages'      => array(
			101 => array(
				'text'     => 'Welcome to the Greenway Community Garden channel! Here we post work days, harvest news and anything the plots need. Questions? Write to the garden team at greenway.example/contact.',
				'entities' => array( array( 'bold', 'Greenway Community Garden' ), array( 'url', 'greenway.example/contact' ) ),
				'sign'     => 'team',
			),
			102 => array(
				'photo'    => 'garden-beds.jpg',
				'text'     => 'The new raised beds are ready. Bed 4 still needs a gardener: tell us at the next work day if you want it.',
				'entities' => array( array( 'bold', 'Bed 4' ) ),
				'sign'     => 'Marta',
			),
			103 => array(
				'sticker' => 'sun.webp',
				'emoji'   => '☀️',
			),
			104 => array(
				'text'     => "Work day this Saturday from 10:00 to 13:00.\nBring gloves; we have the tools. Coffee is on us.",
				'entities' => array( array( 'bold', 'Saturday from 10:00 to 13:00' ) ),
				'sign'     => 'team',
				'edited'   => true,
			),
			105 => array(
				'sticker'  => 'sprout.tgs',
				'emoji'    => '🌱',
				'animated' => true,
			),
			106 => array(
				'photo'    => 'harvest.jpg',
				'text'     => 'First harvest of the season: tomatoes, a pumpkin and two aubergines. We share it out at the gate on Sunday morning.',
				'entities' => array( array( 'italic', 'Sunday morning' ) ),
				'sign'     => 'Marta',
			),
			107 => array(
				'video'    => 'workshop-thumb.jpg',
				'text'     => "Recording of Tuesday's compost workshop. Thanks to everybody who came!",
				'sign'     => 'Luis',
			),
			108 => array(
				'text'   => 'Test message, please ignore.',
				'sign'   => 'Luis',
				'hidden' => true,
			),
			109 => array(
				'text'     => 'Reminder: the gate code changes on the 1st. Ask any member of the garden team for the new one.',
				'entities' => array( array( 'bold', 'the gate code changes on the 1st' ) ),
				'sign'     => 'team',
			),
		),
	),
	'es' => array(
		'channel'       => '@huerto_lavega',
		'channel_title' => 'Huerto Vecinal La Vega',
		'bot_name'      => 'Web del huerto',
		'bot_username'  => 'huerto_lavega_web_bot',
		'date_format'   => 'j \d\e F \d\e Y',
		'time_format'   => 'H:i',
		'team'          => 'Equipo del huerto',
		'pages'         => array(
			'feed'      => array( 'noticias-del-huerto', 'Noticias del huerto' ),
			'browser'   => array( 'archivo-del-canal', 'Archivo del canal' ),
			'block'     => array( 'noticias-bloque', 'Noticias (bloque)' ),
			'elementor' => array( 'noticias-elementor', 'Noticias (Elementor)' ),
		),
		'messages'      => array(
			101 => array(
				'text'     => '¡Bienvenidos al canal del Huerto Vecinal La Vega! Aquí avisamos de las jornadas de trabajo, las cosechas y todo lo que necesiten las parcelas. ¿Dudas? Escribid al equipo del huerto en lavega.example/contacto.',
				'entities' => array( array( 'bold', 'Huerto Vecinal La Vega' ), array( 'url', 'lavega.example/contacto' ) ),
				'sign'     => 'team',
			),
			102 => array(
				'photo'    => 'garden-beds.jpg',
				'text'     => 'Ya están listos los bancales nuevos. El bancal 4 aún no tiene quien lo cuide: si lo queréis, decídnoslo en la próxima jornada.',
				'entities' => array( array( 'bold', 'El bancal 4' ) ),
				'sign'     => 'Marta',
			),
			103 => array(
				'sticker' => 'sun.webp',
				'emoji'   => '☀️',
			),
			104 => array(
				'text'     => "Jornada de trabajo este sábado de 10:00 a 13:00.\nTraed guantes; las herramientas las ponemos nosotros. El café, también.",
				'entities' => array( array( 'bold', 'sábado de 10:00 a 13:00' ) ),
				'sign'     => 'team',
				'edited'   => true,
			),
			105 => array(
				'sticker'  => 'sprout.tgs',
				'emoji'    => '🌱',
				'animated' => true,
			),
			106 => array(
				'photo'    => 'harvest.jpg',
				'text'     => 'Primera cosecha de la temporada: tomates, una calabaza y dos berenjenas. La repartimos en la puerta el domingo por la mañana.',
				'entities' => array( array( 'italic', 'el domingo por la mañana' ) ),
				'sign'     => 'Marta',
			),
			107 => array(
				'video'    => 'workshop-thumb.jpg',
				'text'     => 'Grabación del taller de compostaje del martes. ¡Gracias a todos los que vinisteis!',
				'sign'     => 'Luis',
			),
			108 => array(
				'text'   => 'Mensaje de prueba, no hagáis caso.',
				'sign'   => 'Luis',
				'hidden' => true,
			),
			109 => array(
				'text'     => 'Recordatorio: el código de la puerta cambia el día 1. Pedid el nuevo a cualquiera del equipo del huerto.',
				'entities' => array( array( 'bold', 'el código de la puerta cambia el día 1' ) ),
				'sign'     => 'team',
			),
		),
	),
)[ $lang ];

// Site settings: dates in the manual's language and a European time zone.
update_option( 'timezone_string', 'Europe/Madrid' );
update_option( 'date_format', $t['date_format'] );
update_option( 'time_format', $t['time_format'] );
update_option( 'blogname', $t['channel_title'] );
update_option( 'permalink_structure', '/%postname%/' );

// The plugin's settings. The token is a placeholder: the stand-in mu-plugin answers every call.
update_option( 'dfxfftc_bot_token', '7000000001:AAFakeTokenForTheManualDemoSite' );
update_option( 'dfxfftc_channel', $t['channel'] );
update_option( 'dfxfftc_default_count', 10 );

// Start clean: no stored messages, no cached media, no channel left from the other language.
foreach ( get_posts( array( 'post_type' => 'dfxfftc_message', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
	wp_delete_post( $id, true );
}
foreach ( get_posts( array( 'post_type' => 'dfxfftc_message', 'post_status' => 'trash', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
	wp_delete_post( $id, true );
}
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_%dfxfftc\\_%' OR option_name LIKE '\\_transient\\_timeout\\_%dfxfftc\\_%'" );
$cache = trailingslashit( wp_upload_dir()['basedir'] ) . 'dfxfftc-cache';
foreach ( (array) glob( $cache . '/*' ) as $file ) {
	if ( is_file( $file ) && 'index.html' !== basename( $file ) ) {
		unlink( $file );
	}
}

/**
 * A Telegram entity: its offset and length count UTF-16 code units, as Telegram's do.
 *
 * @param string $text   Message text.
 * @param string $type   Entity type.
 * @param string $needle The entity's text.
 * @return array
 */
$entity = function ( $text, $type, $needle ) {
	$utf16 = function ( $s ) {
		return (int) ( strlen( mb_convert_encoding( $s, 'UTF-16LE', 'UTF-8' ) ) / 2 );
	};
	$pos   = mb_strpos( $text, $needle );
	return array(
		'type'   => $type,
		'offset' => $utf16( mb_substr( $text, 0, $pos ) ),
		'length' => $utf16( $needle ),
	);
};

// The channel's posts, as getUpdates would return them. One a day, the last one yesterday morning.
$chat    = array(
	'id'       => -1001000000001,
	'title'    => $t['channel_title'],
	'type'     => 'channel',
	'username' => ltrim( $t['channel'], '@' ),
);
$updates = array();
$files   = array();
$count   = count( $t['messages'] );
$day     = strtotime( 'yesterday 09:30', time() );
$i       = 0;
foreach ( $t['messages'] as $id => $m ) {
	$date = $day - ( $count - 1 - $i ) * DAY_IN_SECONDS + $i * 37 * MINUTE_IN_SECONDS;
	++$i;

	$post = array(
		'message_id' => $id,
		'chat'       => $chat,
		'date'       => $date,
	);
	if ( ! empty( $m['sign'] ) ) {
		$post['author_signature'] = 'team' === $m['sign'] ? $t['team'] : $m['sign'];
	}
	if ( ! empty( $m['edited'] ) ) {
		$post['edit_date'] = $date + 2 * HOUR_IN_SECONDS;
	}

	$has_media = ! empty( $m['photo'] ) || ! empty( $m['video'] );
	if ( isset( $m['text'] ) ) {
		$entities                                   = array_map(
			function ( $e ) use ( $entity, $m ) {
				$out = $entity( $m['text'], $e[0], $e[1] );
				return $out;
			},
			$m['entities'] ?? array()
		);
		$post[ $has_media ? 'caption' : 'text' ]    = $m['text'];
		if ( $entities ) {
			$post[ $has_media ? 'caption_entities' : 'entities' ] = $entities;
		}
	}

	if ( ! empty( $m['photo'] ) ) {
		$fid           = 'demo-photo-' . $id;
		$files[ $fid ] = 'photos/' . $m['photo'];
		$post['photo'] = array(
			array( 'file_id' => $fid . '-small', 'width' => 320, 'height' => 213 ),
			array( 'file_id' => $fid, 'width' => 1280, 'height' => 853 ),
		);
	} elseif ( ! empty( $m['video'] ) ) {
		$fid           = 'demo-thumb-' . $id;
		$files[ $fid ] = 'thumbnails/' . $m['video'];
		$post['video'] = array(
			'file_id'   => 'demo-video-' . $id,
			'duration'  => 754,
			'thumbnail' => array( 'file_id' => $fid, 'width' => 1280, 'height' => 720 ),
		);
	} elseif ( ! empty( $m['sticker'] ) ) {
		$fid             = 'demo-sticker-' . $id;
		$files[ $fid ]   = 'stickers/' . $m['sticker'];
		$post['sticker'] = array(
			'file_id'     => $fid,
			'emoji'       => $m['emoji'],
			'is_animated' => ! empty( $m['animated'] ),
			'is_video'    => false,
			'width'       => 512,
			'height'      => 512,
		);
	}

	$updates[] = array(
		'update_id'    => 900000 + $id,
		'channel_post' => $post,
	);
}

update_option(
	'dfx_manual_telegram',
	array(
		'channel'       => $t['channel'],
		'channel_title' => $t['channel_title'],
		'bot_name'      => $t['bot_name'],
		'bot_username'  => $t['bot_username'],
		'updates'       => $updates,
		'files'         => $files,
	),
	false
);

// Store them through the plugin's own refresh, as the background task would.
\DFXFFTC\API::instance()->fetch_channel_messages( $t['channel'], 100 );

$ids = array();
foreach ( get_posts( array( 'post_type' => 'dfxfftc_message', 'numberposts' => -1 ) ) as $p ) {
	$ids[ (int) get_post_meta( $p->ID, '_dfxfftc_message_id', true ) ] = $p->ID;
}
foreach ( $t['messages'] as $id => $m ) {
	if ( ! empty( $m['hidden'] ) && isset( $ids[ $id ] ) ) {
		update_post_meta( $ids[ $id ], '_dfxfftc_hidden', '1' );
	}
}

// Freshly synced: the pages don't need to ask Telegram again for a while.
set_transient( 'dfxfftc_last_sync_' . sanitize_key( $t['channel'] ), time(), HOUR_IN_SECONDS );

/**
 * Creates or updates a page by slug, and returns its id.
 *
 * @param string $slug    Slug.
 * @param string $title   Title.
 * @param string $content Content.
 * @return int
 */
$page = function ( $slug, $title, $content ) {
	$existing = get_page_by_path( $slug );
	$data     = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
	);
	if ( $existing ) {
		$data['ID'] = $existing->ID;
		return (int) wp_update_post( wp_slash( $data ) );
	}
	return (int) wp_insert_post( wp_slash( $data ) );
};

// Pages of the other language are left alone: each language has its own slugs.
$block_attrs = array(
	'channel'             => $t['channel'],
	'count'               => 3,
	'blockBackground'     => '#f3f7ef',
	'blockBorderRadius'   => '16px',
	'blockPadding'        => array( 'top' => '24px', 'right' => '24px', 'bottom' => '24px', 'left' => '24px' ),
	'messageBackground'   => '#ffffff',
	'messageBorderWidth'  => '1px',
	'messageBorderStyle'  => 'solid',
	'messageBorderColor'  => '#cfe0c3',
	'messageBorderRadius' => '12px',
	'messageBoxShadow'    => '0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24)',
	'dateColor'           => '#4f7a3a',
	'authorColor'         => '#2f5d2a',
	'authorFontSize'      => '15px',
);

$out = array(
	'channel'   => $t['channel'],
	'feed'      => $page( $t['pages']['feed'][0], $t['pages']['feed'][1], '[dfxfftc_channel_feed channel="' . $t['channel'] . '" count="5"]' ),
	'browser'   => $page( $t['pages']['browser'][0], $t['pages']['browser'][1], '[dfxfftc_channel_browser channel="' . $t['channel'] . '"]' ),
	'block'     => $page( $t['pages']['block'][0], $t['pages']['block'][1], '<!-- wp:dfxfftc/channel-feed ' . wp_json_encode( $block_attrs ) . ' /-->' ),
	'elementor' => $page( $t['pages']['elementor'][0], $t['pages']['elementor'][1], '' ),
	'messages'  => $ids,
);

// The Elementor page: one container with the feed widget.
update_post_meta( $out['elementor'], '_elementor_edit_mode', 'builder' );
update_post_meta( $out['elementor'], '_elementor_template_type', 'wp-page' );
update_post_meta(
	$out['elementor'],
	'_elementor_data',
	wp_slash(
		wp_json_encode(
			array(
				array(
					'id'       => 'a1b2c3d',
					'elType'   => 'container',
					'settings' => array(),
					'elements' => array(
						array(
							'id'         => 'e4f5a6b',
							'elType'     => 'widget',
							'widgetType' => 'dfxfftc_channel_feed',
							'settings'   => array(
								'channel' => $t['channel'],
								'count'   => 3,
							),
							'elements'   => array(),
						),
					),
				),
			)
		)
	)
);

echo wp_json_encode( $out ) . "\n";
